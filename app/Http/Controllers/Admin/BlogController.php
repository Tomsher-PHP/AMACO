<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogTranslation;
use App\Services\SeoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    protected SeoService $seoService;

    public function __construct(SeoService $seoService)
    {
        $this->middleware('auth');
        $this->middleware('permission:manage_blogs', ['only' => ['index', 'create', 'store', 'show', 'edit', 'update', 'destroy']]);
        $this->seoService = $seoService;
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $sort_search = null;
        $blogs = Blog::with('blog_translations')
            ->orderBy('blog_date', 'desc')
            ->orderBy('created_at', 'desc');

        if ($request->filled('search')) {
            $sort_search = $request->search;
            $blogs = $blogs->where(function ($query) use ($sort_search) {
                $query->where('name', 'like', '%' . $sort_search . '%')
                    ->orWhereHas('blog_translations', function ($q) use ($sort_search) {
                        $q->where('name', 'like', '%' . $sort_search . '%');
                    });
            });
        }

        $blogs = $blogs->paginate(15);
        return view('backend.blogs.index', compact('blogs', 'sort_search'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('backend.blogs.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'image' => 'required',
            'description' => 'required|string',
            'blog_date' => 'nullable|date',
            'reading_time' => 'nullable|integer|min:1',
            'status' => 'nullable|boolean',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'og_title' => 'nullable|string|max:255',
            'og_description' => 'nullable|string',
            'twitter_title' => 'nullable|string|max:255',
            'twitter_description' => 'nullable|string',

            // Arabic translation inputs
            'ar_name' => 'nullable|string|max:255',
            'ar_description' => 'nullable|string',
            'ar_meta_title' => 'nullable|string|max:255',
            'ar_meta_description' => 'nullable|string',
            'ar_meta_keywords' => 'nullable|string',
            'ar_og_title' => 'nullable|string|max:255',
            'ar_og_description' => 'nullable|string',
            'ar_twitter_title' => 'nullable|string|max:255',
            'ar_twitter_description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            flash($validator->errors()->first())->error();
            return back()->withErrors($validator)->withInput();
        }

        $slug = $request->filled('slug')
            ? Blog::generateUniqueSlug($request->input('slug'))
            : Blog::generateUniqueSlug($request->input('name'));

        // SEO preparation
        $seoData = $this->seoService->prepareCreate([
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'og_title' => $request->og_title,
            'og_description' => $request->og_description,
            'twitter_title' => $request->twitter_title,
            'twitter_description' => $request->twitter_description,
        ]);

        $blog = Blog::create([
            'name' => $request->name,
            'slug' => $slug,
            'image' => $request->image,
            'description' => $request->description,
            'blog_date' => $request->blog_date ?? date('Y-m-d'),
            'reading_time' => $request->input('reading_time'),
            'status' => $request->boolean('status') ? 1 : 0,
            'meta_title' => $seoData['meta_title'] ?? $request->meta_title,
            'meta_description' => $seoData['meta_description'] ?? $request->meta_description,
            'og_title' => $seoData['og_title'] ?? $request->og_title,
            'og_description' => $seoData['og_description'] ?? $request->og_description,
            'twitter_title' => $seoData['twitter_title'] ?? $request->twitter_title,
            'twitter_description' => $seoData['twitter_description'] ?? $request->twitter_description,
            'keywords' => $request->meta_keywords,
        ]);

        // English translation
        BlogTranslation::updateOrCreate(
            [
                'blog_id' => $blog->id,
                'lang' => 'en',
            ],
            [
                'name' => $request->name,
                'description' => $request->description,
                'meta_title' => $request->meta_title,
                'meta_description' => $request->meta_description,
                'keywords' => $request->meta_keywords,
                'og_title' => $request->og_title,
                'og_description' => $request->og_description,
                'twitter_title' => $request->twitter_title,
                'twitter_description' => $request->twitter_description,
            ]
        );

        // Arabic translation
        if (
            $request->filled('ar_name') ||
            $request->filled('ar_description') ||
            $request->filled('ar_meta_title') ||
            $request->filled('ar_meta_description') ||
            $request->filled('ar_meta_keywords') ||
            $request->filled('ar_og_title') ||
            $request->filled('ar_og_description') ||
            $request->filled('ar_twitter_title') ||
            $request->filled('ar_twitter_description')
        ) {
            BlogTranslation::updateOrCreate(
                [
                    'blog_id' => $blog->id,
                    'lang' => 'ar',
                ],
                [
                    'name' => $request->ar_name,
                    'description' => $request->ar_description,
                    'meta_title' => $request->ar_meta_title,
                    'meta_description' => $request->ar_meta_description,
                    'keywords' => $request->ar_meta_keywords,
                    'og_title' => $request->ar_og_title,
                    'og_description' => $request->ar_og_description,
                    'twitter_title' => $request->ar_twitter_title,
                    'twitter_description' => $request->ar_twitter_description,
                ]
            );
        }

        flash('News & Update created successfully')->success();
        return redirect()->route('blog.index');
    }

    /**
     * Display the specified resource in backend.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $blog = Blog::with('blog_translations')->findOrFail($id);
        return view('backend.blogs.show', compact('blog'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $blog = Blog::with('blog_translations')->findOrFail($id);
        return view('backend.blogs.edit', compact('blog'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $blog = Blog::with('blog_translations')->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'image' => 'required',
            'description' => 'required|string',
            'blog_date' => 'nullable|date',
            'reading_time' => 'nullable|integer|min:1',
            'status' => 'nullable|boolean',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'og_title' => 'nullable|string|max:255',
            'og_description' => 'nullable|string',
            'twitter_title' => 'nullable|string|max:255',
            'twitter_description' => 'nullable|string',

            // Arabic translation inputs
            'ar_name' => 'nullable|string|max:255',
            'ar_description' => 'nullable|string',
            'ar_meta_title' => 'nullable|string|max:255',
            'ar_meta_description' => 'nullable|string',
            'ar_meta_keywords' => 'nullable|string',
            'ar_og_title' => 'nullable|string|max:255',
            'ar_og_description' => 'nullable|string',
            'ar_twitter_title' => 'nullable|string|max:255',
            'ar_twitter_description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            flash($validator->errors()->first())->error();
            return back()->withErrors($validator)->withInput();
        }

        $slug = $request->filled('slug')
            ? Blog::generateUniqueSlug($request->input('slug'), $blog->id)
            : ($blog->slug ?: Blog::generateUniqueSlug($request->input('name'), $blog->id));

        // SEO preparation
        $seoData = $this->seoService->prepareUpdate(
            $blog->meta_title,
            $blog->og_title,
            $request->meta_title,
            $request->og_title,
            $blog->meta_description,
            $blog->og_description,
            $request->meta_description,
            $request->og_description,
            $blog->twitter_title,
            $blog->twitter_description,
            $request->twitter_title,
            $request->twitter_description
        );

        $blog->update([
            'name' => $request->name,
            'slug' => $slug,
            'image' => $request->image,
            'description' => $request->description,
            'blog_date' => $request->blog_date ?? $blog->blog_date ?? date('Y-m-d'),
            'reading_time' => $request->input('reading_time'),
            'status' => $request->boolean('status') ? 1 : 0,
            'meta_title' => $seoData['meta_title'] ?? $request->meta_title,
            'meta_description' => $seoData['meta_description'] ?? $request->meta_description,
            'og_title' => $seoData['og_title'] ?? $request->og_title,
            'og_description' => $seoData['og_description'] ?? $request->og_description,
            'twitter_title' => $seoData['twitter_title'] ?? $request->twitter_title,
            'twitter_description' => $seoData['twitter_description'] ?? $request->twitter_description,
            'keywords' => $request->meta_keywords,
        ]);

        // English translation
        BlogTranslation::updateOrCreate(
            [
                'blog_id' => $blog->id,
                'lang' => 'en',
            ],
            [
                'name' => $request->name,
                'description' => $request->description,
                'meta_title' => $request->meta_title,
                'meta_description' => $request->meta_description,
                'keywords' => $request->meta_keywords,
                'og_title' => $request->og_title,
                'og_description' => $request->og_description,
                'twitter_title' => $request->twitter_title,
                'twitter_description' => $request->twitter_description,
            ]
        );

        // Arabic translation
        if (
            $request->filled('ar_name') ||
            $request->filled('ar_description') ||
            $request->filled('ar_meta_title') ||
            $request->filled('ar_meta_description') ||
            $request->filled('ar_meta_keywords') ||
            $request->filled('ar_og_title') ||
            $request->filled('ar_og_description') ||
            $request->filled('ar_twitter_title') ||
            $request->filled('ar_twitter_description')
        ) {
            BlogTranslation::updateOrCreate(
                [
                    'blog_id' => $blog->id,
                    'lang' => 'ar',
                ],
                [
                    'name' => $request->ar_name,
                    'description' => $request->ar_description,
                    'meta_title' => $request->ar_meta_title,
                    'meta_description' => $request->ar_meta_description,
                    'keywords' => $request->ar_meta_keywords,
                    'og_title' => $request->ar_og_title,
                    'og_description' => $request->ar_og_description,
                    'twitter_title' => $request->ar_twitter_title,
                    'twitter_description' => $request->ar_twitter_description,
                ]
            );
        }

        flash('News & Update updated successfully')->success();
        return redirect()->route('blog.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);
        $blog->delete();

        flash('News & Update deleted successfully')->success();
        return redirect()->route('blog.index');
    }

    /**
     * Update status via AJAX toggle switch.
     */
    public function updateStatus(Request $request)
    {
        $blog = Blog::findOrFail($request->id);
        $blog->status = $request->status;
        $blog->save();

        return 1;
    }
}
