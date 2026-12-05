<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FaqCategory;
use App\Models\FaqCategoryTranslation;
use App\Models\Faq;
use App\Models\FaqTranslation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FaqCategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:manage_faq']);
    }

    public function index()
    {
        $categories = FaqCategory::with(['faq_category_translations', 'faqs'])
            ->orderBy('sort_order', 'asc')
            ->get();
        return view('backend.faq_categories.index', compact('categories'));
    }

    public function create()
    {
        return view('backend.faq_categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:faq_categories,name',
            'ar_name' => 'nullable|string|max:255',
        ]);

        $slug               = Str::slug($request->name, '-');
        $slug               = Str::lower($slug);
        $same_slug_count    = FaqCategory::where('slug', 'LIKE', $slug . '%')->count();
        $slug_suffix        = $same_slug_count ? '-' . $same_slug_count + 1 : '';
        $slug              .= $slug_suffix;

        $category = FaqCategory::create([
            'name' => $request->name,
            'slug' => $slug,
            'is_active' => $request->status ?? 1,
            'sort_order' => $request->sort_order ?? 0,
        ]);

        FaqCategoryTranslation::create([
            'faq_category_id' => $category->id,
            'lang' => 'en',
            'name' => $request->name,
        ]);

        if ($request->filled('ar_name')) {
            FaqCategoryTranslation::create([
                'faq_category_id' => $category->id,
                'lang' => 'ar',
                'name' => $request->ar_name,
            ]);
        }

        flash('Category added successfully.')->success();
        return redirect()->route('faq_categories.index');
    }

    public function edit(Request $request, $id)
    {
        $faqCategory = FaqCategory::with('faq_category_translations')->findOrFail($id);
        return view('backend.faq_categories.edit', compact('faqCategory'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'ar_name' => 'nullable|string|max:255',
        ]);

        $faq_category = FaqCategory::findOrFail($id);

        $slug               = Str::slug($request->name, '-');
        $slug               = Str::lower($slug);
        $same_slug_count    = FaqCategory::where('slug', 'LIKE', $slug . '%')->where('id', '!=', $id)->count();
        $slug_suffix        = $same_slug_count ? '-' . $same_slug_count + 1 : '';
        $slug              .= $slug_suffix;

        $faq_category->name         = $request->name;
        $faq_category->is_active    = $request->status ?? 1;
        $faq_category->slug         = $slug;
        $faq_category->sort_order   = $request->sort_order ?? 0;
        $faq_category->save();

        FaqCategoryTranslation::updateOrCreate(
            ['faq_category_id' => $faq_category->id, 'lang' => 'en'],
            ['name' => $request->name]
        );

        if ($request->filled('ar_name')) {
            FaqCategoryTranslation::updateOrCreate(
                ['faq_category_id' => $faq_category->id, 'lang' => 'ar'],
                ['name' => $request->ar_name]
            );
        } else {
            FaqCategoryTranslation::where('faq_category_id', $faq_category->id)->where('lang', 'ar')->delete();
        }

        flash('Category updated successfully.')->success();
        return redirect()->route('faq_categories.index');
    }

    public function destroy($id)
    {
        $category = FaqCategory::findOrFail($id);
        $category->delete();

        flash('FAQ Category ' . trans('messages.deleted_msg'))->success();
        return redirect()->route('faq_categories.index');
    }

    public function getAllCategoryFaqs($id)
    {
        $categoryId = base64_decode($id);
        $faqs = Faq::with('faq_translations')
            ->where('faq_category_id', $categoryId)
            ->orderBy('sort_order', 'asc')
            ->get();
        $category = FaqCategory::with('faq_category_translations')->findOrFail($categoryId);
        return view('backend.faq_categories.faqs', compact('faqs', 'id', 'category'));
    }

    public function updateFaq(Request $request)
    {
        $data = $request->input('faqs');
        $categoryId = base64_decode($request->category_id);

        if ($data) {
            Faq::where('faq_category_id', $categoryId)->delete();

            foreach ($data as $faqData) {
                if (!empty($faqData['question']) || !empty($faqData['ar_question'])) {
                    $faq = Faq::create([
                        'faq_category_id' => $categoryId,
                        'question' => !empty($faqData['question']) ? $faqData['question'] : ($faqData['ar_question'] ?? ''),
                        'answer' => !empty($faqData['answer']) ? $faqData['answer'] : ($faqData['ar_answer'] ?? ''),
                        'sort_order' => $faqData['order'] ?? 0,
                        'is_active' => 1,
                    ]);

                    // English translation
                    if (!empty($faqData['question'])) {
                        FaqTranslation::create([
                            'faq_id' => $faq->id,
                            'lang' => 'en',
                            'question' => $faqData['question'],
                            'answer' => $faqData['answer'] ?? '',
                        ]);
                    }

                    // Arabic translation
                    if (!empty($faqData['ar_question']) || !empty($faqData['ar_answer'])) {
                        FaqTranslation::create([
                            'faq_id' => $faq->id,
                            'lang' => 'ar',
                            'question' => $faqData['ar_question'] ?? '',
                            'answer' => $faqData['ar_answer'] ?? '',
                        ]);
                    }
                }
            }
        }

        flash('FAQs updated successfully.')->success();
        return redirect()->route('faq_categories.index');
    }
}
