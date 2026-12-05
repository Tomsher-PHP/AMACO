<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobVacancy;
use App\Models\JobVacancyTranslation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class JobVacancyController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:manage_job_vacancies']);
    }

    public function index(Request $request)
    {
        $query = JobVacancy::withCount('applications')
            ->with('job_vacancy_translations')
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('company_name', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhereHas('job_vacancy_translations', function ($t) use ($search) {
                        $t->where('title', 'like', "%{$search}%")
                            ->orWhere('company_name', 'like', "%{$search}%")
                            ->orWhere('location', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $vacancies = $query->paginate(15)->withQueryString();

        return view('backend.job_vacancies.index', compact('vacancies'));
    }

    public function create()
    {
        $vacancy = new JobVacancy();

        return view('backend.job_vacancies.create', compact('vacancy'));
    }

    public function store(Request $request)
    {
        $data = $this->validateVacancy($request);

        $vacancyData = collect($data)->except([
            'ar_title', 'ar_company_name', 'ar_location',
            'ar_description', 'ar_responsibilities', 'ar_requirements', 'ar_salary_range'
        ])->toArray();

        $vacancyData['created_by'] = Auth::id();
        $vacancyData['slug'] = $this->uniqueSlug($vacancyData['title']);

        if ($vacancyData['status'] === 'published') {
            $vacancyData['published_at'] = now();
        } else {
            $vacancyData['published_at'] = null;
        }

        $vacancy = JobVacancy::create($vacancyData);

        // English translation
        JobVacancyTranslation::create([
            'job_vacancy_id' => $vacancy->id,
            'lang' => 'en',
            'title' => $vacancyData['title'],
            'company_name' => $vacancyData['company_name'] ?? null,
            'location' => $vacancyData['location'] ?? null,
            'description' => $vacancyData['description'],
            'responsibilities' => $vacancyData['responsibilities'] ?? null,
            'requirements' => $vacancyData['requirements'] ?? null,
            'salary_range' => $vacancyData['salary_range'] ?? null,
        ]);

        // Arabic translation (if any Arabic field filled)
        if (
            $request->filled('ar_title') ||
            $request->filled('ar_company_name') ||
            $request->filled('ar_location') ||
            $request->filled('ar_description') ||
            $request->filled('ar_responsibilities') ||
            $request->filled('ar_requirements') ||
            $request->filled('ar_salary_range')
        ) {
            JobVacancyTranslation::create([
                'job_vacancy_id' => $vacancy->id,
                'lang' => 'ar',
                'title' => $request->ar_title,
                'company_name' => $request->ar_company_name,
                'location' => $request->ar_location,
                'description' => $request->ar_description,
                'responsibilities' => $request->ar_responsibilities,
                'requirements' => $request->ar_requirements,
                'salary_range' => $request->ar_salary_range,
            ]);
        }

        return redirect()
            ->route('job-vacancies.index')
            ->with('success', __('Job vacancy created successfully.'));
    }

    public function edit(JobVacancy $jobVacancy)
    {
        $vacancy = $jobVacancy->load('job_vacancy_translations');

        return view('backend.job_vacancies.edit', compact('vacancy'));
    }

    public function update(Request $request, JobVacancy $jobVacancy)
    {
        $data = $this->validateVacancy($request);

        $vacancyData = collect($data)->except([
            'ar_title', 'ar_company_name', 'ar_location',
            'ar_description', 'ar_responsibilities', 'ar_requirements', 'ar_salary_range'
        ])->toArray();

        if ($jobVacancy->title !== $vacancyData['title']) {
            $vacancyData['slug'] = $this->uniqueSlug(
                $vacancyData['title'],
                $jobVacancy->id
            );
        }

        if ($vacancyData['status'] === 'published') {
            $vacancyData['published_at'] ??= $jobVacancy->published_at ?? now();
        } else {
            $vacancyData['published_at'] = null;
        }

        $jobVacancy->update($vacancyData);

        // English translation
        JobVacancyTranslation::updateOrCreate(
            ['job_vacancy_id' => $jobVacancy->id, 'lang' => 'en'],
            [
                'title' => $vacancyData['title'],
                'company_name' => $vacancyData['company_name'] ?? null,
                'location' => $vacancyData['location'] ?? null,
                'description' => $vacancyData['description'],
                'responsibilities' => $vacancyData['responsibilities'] ?? null,
                'requirements' => $vacancyData['requirements'] ?? null,
                'salary_range' => $vacancyData['salary_range'] ?? null,
            ]
        );

        // Arabic translation
        if (
            $request->filled('ar_title') ||
            $request->filled('ar_company_name') ||
            $request->filled('ar_location') ||
            $request->filled('ar_description') ||
            $request->filled('ar_responsibilities') ||
            $request->filled('ar_requirements') ||
            $request->filled('ar_salary_range')
        ) {
            JobVacancyTranslation::updateOrCreate(
                ['job_vacancy_id' => $jobVacancy->id, 'lang' => 'ar'],
                [
                    'title' => $request->ar_title,
                    'company_name' => $request->ar_company_name,
                    'location' => $request->ar_location,
                    'description' => $request->ar_description,
                    'responsibilities' => $request->ar_responsibilities,
                    'requirements' => $request->ar_requirements,
                    'salary_range' => $request->ar_salary_range,
                ]
            );
        } else {
            JobVacancyTranslation::where('job_vacancy_id', $jobVacancy->id)
                ->where('lang', 'ar')
                ->delete();
        }

        return redirect()
            ->route('job-vacancies.index')
            ->with('success', __('Job vacancy updated successfully.'));
    }

    public function destroy(JobVacancy $jobVacancy)
    {
        // Also remove privately stored CVs for this vacancy.
        foreach ($jobVacancy->applications as $application) {
            if ($application->cv_path) {
                \Illuminate\Support\Facades\Storage::disk('local')
                    ->delete($application->cv_path);
            }
        }

        $jobVacancy->delete();

        return redirect()
            ->route('job-vacancies.index')
            ->with('success', __('Job vacancy deleted successfully.'));
    }

    private function validateVacancy(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],

            'employment_type' => [
                'required',
                Rule::in([
                    'full_time',
                    'part_time',
                    'contract',
                    'temporary',
                    'internship',
                ]),
            ],

            'workplace_type' => [
                'required',
                Rule::in(['onsite', 'remote', 'hybrid']),
            ],

            'description' => ['required', 'string'],
            'responsibilities' => ['nullable', 'string'],
            'requirements' => ['nullable', 'string'],
            'salary_range' => ['nullable', 'string', 'max:255'],
            'application_deadline' => ['nullable', 'date'],

            'status' => [
                'required',
                Rule::in(['draft', 'published', 'closed']),
            ],

            // Arabic fields
            'ar_title' => ['nullable', 'string', 'max:255'],
            'ar_company_name' => ['nullable', 'string', 'max:255'],
            'ar_location' => ['nullable', 'string', 'max:255'],
            'ar_description' => ['nullable', 'string'],
            'ar_responsibilities' => ['nullable', 'string'],
            'ar_requirements' => ['nullable', 'string'],
            'ar_salary_range' => ['nullable', 'string', 'max:255'],
        ]);
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'job';
        $slug = $base;
        $counter = 1;

        while (
            JobVacancy::where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter++;
        }

        return $slug;
    }
}
