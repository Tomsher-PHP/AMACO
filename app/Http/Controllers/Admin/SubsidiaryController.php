<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FaqCategory;
use App\Models\SubsidiaryCompany;
use App\Models\SubsidiaryEnquiry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SubsidiaryController extends Controller
{
    // ADMIN: LIST
    public function index(Request $request)
    {
        $sort_search = $request->input('search');

        $companies = SubsidiaryCompany::withCount('enquiries')
            ->when($sort_search, function ($query) use ($sort_search) {
                $query->where(function ($q) use ($sort_search) {
                    $q->where('name', 'like', '%' . $sort_search . '%')
                        ->orWhere('slug', 'like', '%' . $sort_search . '%');
                });
            })
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(15)
            ->appends($request->query());

        return view('backend.subsidiaries.index', compact('companies', 'sort_search'));
    }

    // ADMIN: CREATE FORM
    public function create()
    {
        $faqCategories = $this->getActiveFaqCategories();

        return view('backend.subsidiaries.create', [
            'company' => new SubsidiaryCompany(),
            'faqCategories' => $faqCategories,
        ]);
    }

    // ADMIN: SAVE
    public function store(Request $request)
    {
        $validated = $this->validateCompany($request);

        $company = DB::transaction(function () use ($request, $validated) {
            $payload = $this->buildCompanyPayload($request, $validated);
            $payload['slug'] = filled($validated['slug'] ?? null)
                ? SubsidiaryCompany::uniqueSlug($validated['slug'])
                : SubsidiaryCompany::uniqueSlug($validated['name']);
            $payload['created_by'] = Auth::id();
            $payload['website_button_text'] = 'Visit Official Website';
            $payload['documents'] = [];

            return SubsidiaryCompany::create($payload);
        });

        return redirect()
            ->route('subsidiaries.edit', $company)
            ->with('success', 'Subsidiary company created successfully.');
    }

    // ADMIN: EDIT FORM
    public function edit(SubsidiaryCompany $subsidiary)
    {
        $faqCategories = $this->getActiveFaqCategories();

        return view('backend.subsidiaries.edit', [
            'company' => $subsidiary,
            'faqCategories' => $faqCategories,
        ]);
    }

    // ADMIN: UPDATE
    public function update(Request $request, SubsidiaryCompany $subsidiary)
    {
        $validated = $this->validateCompany($request, $subsidiary->id);

        DB::transaction(function () use ($request, $validated, $subsidiary) {
            $payload = $this->buildCompanyPayload($request, $validated, $subsidiary);

            if ($request->boolean('regenerate_slug')) {
                $payload['slug'] = SubsidiaryCompany::uniqueSlug(
                    $validated['name'],
                    $subsidiary->id
                );
            } elseif (filled($validated['slug'] ?? null) && $validated['slug'] !== $subsidiary->slug) {
                $payload['slug'] = SubsidiaryCompany::uniqueSlug(
                    $validated['slug'],
                    $subsidiary->id
                );
            }

            $subsidiary->update($payload);
        });

        return redirect()
            ->route('subsidiaries.edit', $subsidiary)
            ->with('success', 'Subsidiary company updated successfully.');
    }

    // ADMIN: DELETE
    public function destroy(SubsidiaryCompany $subsidiary)
    {
        if ($subsidiary->enquiries()->exists()) {
            return back()->with(
                'error',
                'This company has enquiries. Unpublish it instead of deleting it.'
            );
        }

        DB::transaction(function () use ($subsidiary) {
            if ($subsidiary->banner_image && !is_numeric($subsidiary->banner_image)) {
                Storage::disk('public')->delete($subsidiary->banner_image);
            }

            foreach ($subsidiary->documents ?? [] as $document) {
                if (!empty($document['path'])) {
                    Storage::disk('local')->delete($document['path']);
                }
            }

            $subsidiary->delete();
        });

        return redirect()
            ->route('subsidiaries.index')
            ->with('success', 'Subsidiary deleted successfully.');
    }

    // PUBLIC: LANDING PAGE
    public function show(string $slug)
    {
        $company = SubsidiaryCompany::published()
            ->where('slug', $slug)
            ->firstOrFail();

        return view('subsidiaries.show', compact('company'));
    }

    // PUBLIC: DOCUMENT DOWNLOAD
    public function downloadDocument(string $slug, string $documentId)
    {
        $company = SubsidiaryCompany::published()
            ->where('slug', $slug)
            ->firstOrFail();

        $document = collect($company->documents ?? [])
            ->firstWhere('id', $documentId);

        abort_unless($document && !empty($document['path']), 404);
        abort_unless(Storage::disk('local')->exists($document['path']), 404);

        return Storage::disk('local')->download(
            $document['path'],
            $document['original_name'] ?? 'company-document'
        );
    }

    // PUBLIC: ENQUIRY SUBMISSION
    public function enquire(Request $request, string $slug)
    {
        $company = SubsidiaryCompany::published()
            ->where('slug', $slug)
            ->firstOrFail();

        abort_unless($company->enquiry_enabled, 404);

        $isAr = app()->getLocale() === 'ar';

        // Hidden honeypot field for basic bot detection.
        if ($request->filled('website_confirmation')) {
            $honeypotMessage = $isAr
                ? 'شكراً لك. تم استلام استفسارك بنجاح.'
                : 'Thank you. Your enquiry has been received.';

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $honeypotMessage,
                ]);
            }

            return back()->with('success', $honeypotMessage);
        }

        $key = 'subsidiary-enquiry:' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'email' => $isAr
                    ? 'تم إرسال عدد كبير جداً من الاستفسارات. يرجى المحاولة لاحقاً.'
                    : 'Too many enquiries. Please try again later.',
            ]);
        }

        RateLimiter::hit($key, 600);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        SubsidiaryEnquiry::create([
            ...$data,
            'subsidiary_company_id' => $company->id,
            'status' => 'new',
        ]);

        $successMessage = $isAr
            ? 'شكراً لتواصلك مع ' . $company->name . '. تم استلام استفسارك بنجاح.'
            : 'Thank you for contacting ' . $company->name . '. Your enquiry has been received.';

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $successMessage,
            ]);
        }

        return back()->with('success', $successMessage);
    }

    private function getActiveFaqCategories()
    {
        return FaqCategory::withCount('faqs')
            ->where('is_active', 1)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    private function validateCompany(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:191'],
            'ar_name' => ['nullable', 'string', 'max:191'],
            'slug' => [
                'nullable',
                'string',
                'max:191',
                Rule::unique('subsidiary_companies', 'slug')->ignore($ignoreId),
            ],
            'regenerate_slug' => ['nullable', 'boolean'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'website_url' => ['nullable', 'url:http,https', 'max:2048'],
            'image' => ['nullable', 'string', 'max:191'],
            'enquiry_enabled' => ['nullable', 'boolean'],
            'enquiry_email' => ['nullable', 'email', 'max:191'],

            // 1. Banner & Profile Section
            'banner_heading' => ['nullable', 'string', 'max:255'],
            'ar_banner_heading' => ['nullable', 'string', 'max:255'],
            'banner_image' => ['nullable', 'string', 'max:191'],
            'banner_mobile_image' => ['nullable', 'string', 'max:191'],
            'company_logo' => ['nullable', 'string', 'max:191'],
            'profile_button_text' => ['nullable', 'string', 'max:255'],
            'ar_profile_button_text' => ['nullable', 'string', 'max:255'],
            'profile_document' => ['nullable', 'string', 'max:191'],

            // 2. Overview, ISO Badges & Dynamic Points
            'tagline' => ['nullable', 'string', 'max:255'],
            'ar_tagline' => ['nullable', 'string', 'max:255'],
            'overview_heading' => ['nullable', 'string', 'max:500'],
            'ar_overview_heading' => ['nullable', 'string', 'max:500'],
            'iso_images' => ['nullable', 'string', 'max:1000'],
            'overview' => ['nullable', 'string'],
            'ar_overview' => ['nullable', 'string'],

            'points' => ['nullable', 'array', 'max:50'],
            'points.*.label' => ['nullable', 'string', 'max:255'],
            'points.*.value' => ['nullable', 'string', 'max:500'],
            'points.*.ar_label' => ['nullable', 'string', 'max:255'],
            'points.*.ar_value' => ['nullable', 'string', 'max:500'],
            'points.*.url' => ['nullable', 'string', 'max:2048'],

            // 3. Counters / Statistics Section
            'counters' => ['nullable', 'array', 'max:30'],
            'counters.*.icon' => ['nullable', 'string', 'max:191'],
            'counters.*.count' => ['nullable', 'string', 'max:100'],
            'counters.*.label' => ['nullable', 'string', 'max:255'],
            'counters.*.ar_label' => ['nullable', 'string', 'max:255'],

            // 4. Gallery Section
            'gallery_images' => ['nullable', 'string', 'max:2000'],

            // 5. Scope of Services & Product Offerings Section
            'services_title' => ['nullable', 'string', 'max:500'],
            'ar_services_title' => ['nullable', 'string', 'max:500'],
            'services_description' => ['nullable', 'string'],
            'ar_services_description' => ['nullable', 'string'],

            // 6. Goals / Pillars Slider Section
            'goals_title' => ['nullable', 'string', 'max:500'],
            'ar_goals_title' => ['nullable', 'string', 'max:500'],
            'goals' => ['nullable', 'array', 'max:30'],
            'goals.*.icon' => ['nullable', 'string', 'max:191'],
            'goals.*.title' => ['nullable', 'string', 'max:255'],
            'goals.*.ar_title' => ['nullable', 'string', 'max:255'],
            'goals.*.items' => ['nullable', 'array', 'max:30'],
            'goals.*.items.*.text' => ['nullable', 'string', 'max:1000'],
            'goals.*.items.*.ar_text' => ['nullable', 'string', 'max:1000'],

            // 7. Contact / Enquiry Form Section
            'contact_email_subtitle' => ['nullable', 'string', 'max:255'],
            'ar_contact_email_subtitle' => ['nullable', 'string', 'max:255'],
            'contact_email' => ['nullable', 'string', 'max:255'],
            'contact_phone_subtitle' => ['nullable', 'string', 'max:255'],
            'ar_contact_phone_subtitle' => ['nullable', 'string', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:255'],
            'contact_address_subtitle' => ['nullable', 'string', 'max:255'],
            'ar_contact_address_subtitle' => ['nullable', 'string', 'max:255'],
            'contact_address' => ['nullable', 'string', 'max:1000'],
            'ar_contact_address' => ['nullable', 'string', 'max:1000'],
            'map_url' => ['nullable', 'string', 'max:2048'],
            'form_heading' => ['nullable', 'string', 'max:500'],
            'ar_form_heading' => ['nullable', 'string', 'max:500'],
            'form_button_text' => ['nullable', 'string', 'max:255'],
            'ar_form_button_text' => ['nullable', 'string', 'max:255'],
            'social_heading' => ['nullable', 'string', 'max:255'],
            'ar_social_heading' => ['nullable', 'string', 'max:255'],
            'instagram_url' => ['nullable', 'string', 'max:2048'],
            'linkedin_url' => ['nullable', 'string', 'max:2048'],
            'facebook_url' => ['nullable', 'string', 'max:2048'],
            'twitter_url' => ['nullable', 'string', 'max:2048'],

            // 8. FAQ Section
            'faq_title' => ['nullable', 'string', 'max:255'],
            'ar_faq_title' => ['nullable', 'string', 'max:255'],
            'faq_category_id' => ['nullable', 'exists:faq_categories,id'],

            // 9. SEO
            'meta_title' => ['nullable', 'string', 'max:255'],
            'ar_meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:2000'],
            'ar_meta_description' => ['nullable', 'string', 'max:2000'],
            'keywords' => ['nullable', 'string', 'max:1000'],
            'ar_keywords' => ['nullable', 'string', 'max:1000'],
            'og_title' => ['nullable', 'string', 'max:255'],
            'ar_og_title' => ['nullable', 'string', 'max:255'],
            'og_description' => ['nullable', 'string', 'max:2000'],
            'ar_og_description' => ['nullable', 'string', 'max:2000'],
            'twitter_title' => ['nullable', 'string', 'max:255'],
            'ar_twitter_title' => ['nullable', 'string', 'max:255'],
            'twitter_description' => ['nullable', 'string', 'max:2000'],
            'ar_twitter_description' => ['nullable', 'string', 'max:2000'],
            'meta_image' => ['nullable', 'string', 'max:191'],
        ]);
    }

    private function buildCompanyPayload(
        Request $request,
        array $validated,
        ?SubsidiaryCompany $existing = null
    ): array {
        $points = $this->cleanPoints($validated['points'] ?? []);
        $counters = $this->cleanCounters($validated['counters'] ?? []);
        $goals = $this->cleanGoals($validated['goals'] ?? []);

        $structuredData = [
            'ar_name' => $this->trimOrNull($validated['ar_name'] ?? null),
            'image' => $this->trimOrNull($validated['image'] ?? null),

            // 1. Banner & Profile
            'banner_heading' => $this->trimOrNull($validated['banner_heading'] ?? null),
            'ar_banner_heading' => $this->trimOrNull($validated['ar_banner_heading'] ?? null),
            'banner_image' => $this->trimOrNull($validated['banner_image'] ?? null),
            'banner_mobile_image' => $this->trimOrNull($validated['banner_mobile_image'] ?? null),
            'company_logo' => $this->trimOrNull($validated['company_logo'] ?? null),
            'profile_button_text' => $this->trimOrNull($validated['profile_button_text'] ?? null),
            'ar_profile_button_text' => $this->trimOrNull($validated['ar_profile_button_text'] ?? null),
            'profile_document' => $this->trimOrNull($validated['profile_document'] ?? null),

            // 2. Overview, ISO Badges & Points
            'tagline' => $this->trimOrNull($validated['tagline'] ?? null),
            'ar_tagline' => $this->trimOrNull($validated['ar_tagline'] ?? null),
            'overview_heading' => $this->trimOrNull($validated['overview_heading'] ?? null),
            'ar_overview_heading' => $this->trimOrNull($validated['ar_overview_heading'] ?? null),
            'iso_images' => $this->trimOrNull($validated['iso_images'] ?? null),
            'overview' => $this->trimOrNull($validated['overview'] ?? null),
            'ar_overview' => $this->trimOrNull($validated['ar_overview'] ?? null),
            'points' => $points,

            // 3. Counters
            'counters' => $counters,

            // 4. Gallery
            'gallery_images' => $this->trimOrNull($validated['gallery_images'] ?? null),

            // 5. Scope of Services & Product Offerings
            'services_title' => $this->trimOrNull($validated['services_title'] ?? null),
            'ar_services_title' => $this->trimOrNull($validated['ar_services_title'] ?? null),
            'services_description' => $this->trimOrNull($validated['services_description'] ?? null),
            'ar_services_description' => $this->trimOrNull($validated['ar_services_description'] ?? null),

            // 6. Goals / Pillars Slider
            'goals_title' => $this->trimOrNull($validated['goals_title'] ?? null),
            'ar_goals_title' => $this->trimOrNull($validated['ar_goals_title'] ?? null),
            'goals' => $goals,

            // 7. Contact Form Section
            'contact_email_subtitle' => $this->trimOrNull($validated['contact_email_subtitle'] ?? null),
            'ar_contact_email_subtitle' => $this->trimOrNull($validated['ar_contact_email_subtitle'] ?? null),
            'contact_email' => $this->trimOrNull($validated['contact_email'] ?? null),
            'contact_phone_subtitle' => $this->trimOrNull($validated['contact_phone_subtitle'] ?? null),
            'ar_contact_phone_subtitle' => $this->trimOrNull($validated['ar_contact_phone_subtitle'] ?? null),
            'contact_phone' => $this->trimOrNull($validated['contact_phone'] ?? null),
            'contact_address_subtitle' => $this->trimOrNull($validated['contact_address_subtitle'] ?? null),
            'ar_contact_address_subtitle' => $this->trimOrNull($validated['ar_contact_address_subtitle'] ?? null),
            'contact_address' => $this->trimOrNull($validated['contact_address'] ?? null),
            'ar_contact_address' => $this->trimOrNull($validated['ar_contact_address'] ?? null),
            'map_url' => $this->trimOrNull($validated['map_url'] ?? null),
            'form_heading' => $this->trimOrNull($validated['form_heading'] ?? null),
            'ar_form_heading' => $this->trimOrNull($validated['ar_form_heading'] ?? null),
            'form_button_text' => $this->trimOrNull($validated['form_button_text'] ?? null),
            'ar_form_button_text' => $this->trimOrNull($validated['ar_form_button_text'] ?? null),
            'social_heading' => $this->trimOrNull($validated['social_heading'] ?? null),
            'ar_social_heading' => $this->trimOrNull($validated['ar_social_heading'] ?? null),
            'instagram_url' => $this->trimOrNull($validated['instagram_url'] ?? null),
            'linkedin_url' => $this->trimOrNull($validated['linkedin_url'] ?? null),
            'facebook_url' => $this->trimOrNull($validated['facebook_url'] ?? null),
            'twitter_url' => $this->trimOrNull($validated['twitter_url'] ?? null),

            // 8. FAQ Section
            'faq_title' => $this->trimOrNull($validated['faq_title'] ?? null),
            'ar_faq_title' => $this->trimOrNull($validated['ar_faq_title'] ?? null),
            'faq_category_id' => $validated['faq_category_id'] ?? null,

            // 9. SEO
            'seo' => [
                'meta_title' => $this->trimOrNull($validated['meta_title'] ?? null),
                'ar_meta_title' => $this->trimOrNull($validated['ar_meta_title'] ?? null),
                'meta_description' => $this->trimOrNull($validated['meta_description'] ?? null),
                'ar_meta_description' => $this->trimOrNull($validated['ar_meta_description'] ?? null),
                'keywords' => $this->trimOrNull($validated['keywords'] ?? null),
                'ar_keywords' => $this->trimOrNull($validated['ar_keywords'] ?? null),
                'og_title' => $this->trimOrNull($validated['og_title'] ?? null),
                'ar_og_title' => $this->trimOrNull($validated['ar_og_title'] ?? null),
                'og_description' => $this->trimOrNull($validated['og_description'] ?? null),
                'ar_og_description' => $this->trimOrNull($validated['ar_og_description'] ?? null),
                'twitter_title' => $this->trimOrNull($validated['twitter_title'] ?? null),
                'ar_twitter_title' => $this->trimOrNull($validated['ar_twitter_title'] ?? null),
                'twitter_description' => $this->trimOrNull($validated['twitter_description'] ?? null),
                'ar_twitter_description' => $this->trimOrNull($validated['ar_twitter_description'] ?? null),
                'meta_image' => $this->trimOrNull($validated['meta_image'] ?? null),
            ],
        ];

        return [
            'name' => Str::limit(trim($validated['name']), 191, ''),
            'tagline' => $structuredData['tagline'] ? Str::limit($structuredData['tagline'], 191, '') : null,
            'short_description' => $structuredData['overview_heading'],
            'overview' => $structuredData['overview'],
            'banner_image' => $structuredData['banner_image'] ? Str::limit($structuredData['banner_image'], 191, '') : null,
            'banner_heading' => $structuredData['banner_heading'] ? Str::limit($structuredData['banner_heading'], 191, '') : null,
            'banner_subtitle' => $existing->banner_subtitle ?? null,
            'website_url' => $this->trimOrNull($validated['website_url'] ?? null),
            'highlights' => $counters,
            'services' => $goals,
            'enquiry_email' => $this->trimOrNull($validated['enquiry_email'] ?? null) ?? $structuredData['contact_email'],
            'enquiry_enabled' => $request->has('enquiry_enabled') ? $request->boolean('enquiry_enabled') : true,
            'faq_category_id' => $validated['faq_category_id'] ?? null,
            'meta_title' => $structuredData['seo']['meta_title'] ? Str::limit($structuredData['seo']['meta_title'], 191, '') : null,
            'meta_description' => $structuredData['seo']['meta_description'],
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'status' => $validated['status'],
            'data' => $structuredData,
        ];
    }

    private function cleanPoints(array $points): array
    {
        return collect($points)
            ->map(function ($item) {
                return [
                    'label' => trim((string) ($item['label'] ?? '')),
                    'value' => trim((string) ($item['value'] ?? '')),
                    'ar_label' => trim((string) ($item['ar_label'] ?? '')),
                    'ar_value' => trim((string) ($item['ar_value'] ?? '')),
                    'url' => trim((string) ($item['url'] ?? '')),
                ];
            })
            ->filter(fn ($item) => $item['label'] !== '' || $item['value'] !== '' || $item['ar_label'] !== '' || $item['ar_value'] !== '')
            ->values()
            ->all();
    }

    private function cleanCounters(array $counters): array
    {
        return collect($counters)
            ->map(function ($item) {
                return [
                    'icon' => $this->trimOrNull($item['icon'] ?? null),
                    'count' => trim((string) ($item['count'] ?? '')),
                    'label' => trim((string) ($item['label'] ?? '')),
                    'ar_label' => trim((string) ($item['ar_label'] ?? '')),
                ];
            })
            ->filter(fn ($item) => $item['count'] !== '' || $item['label'] !== '' || $item['ar_label'] !== '')
            ->values()
            ->all();
    }

    private function cleanGoals(array $goals): array
    {
        return collect($goals)
            ->map(function ($goal) {
                $items = collect($goal['items'] ?? [])
                    ->map(function ($point) {
                        return [
                            'text' => trim((string) ($point['text'] ?? '')),
                            'ar_text' => trim((string) ($point['ar_text'] ?? '')),
                        ];
                    })
                    ->filter(fn ($point) => $point['text'] !== '' || $point['ar_text'] !== '')
                    ->values()
                    ->all();

                return [
                    'icon' => $this->trimOrNull($goal['icon'] ?? null),
                    'title' => trim((string) ($goal['title'] ?? '')),
                    'ar_title' => trim((string) ($goal['ar_title'] ?? '')),
                    'items' => $items,
                ];
            })
            ->filter(fn ($goal) => $goal['title'] !== '' || $goal['ar_title'] !== '' || !empty($goal['items']))
            ->values()
            ->all();
    }

    private function trimOrNull(mixed $value): ?string
    {
        if (!is_string($value)) {
            return null;
        }

        $trimmed = trim($value);

        return $trimmed === '' ? null : $trimmed;
    }
}
