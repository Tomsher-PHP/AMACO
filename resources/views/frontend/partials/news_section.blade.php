@if (isset($blogs) && $blogs->isNotEmpty())
<section id="news" class="w-full py-[50px] lg:py-[100px] bg-white text-black">
    <div
        class="mx-auto w-full max-w-full px-6 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl 2xl:max-w-[1600px] flex flex-col justify-center gap-[50px] lg:gap-[80px]">

        @if (!empty($newsTitle))
            <div class="mb-0">
                <h2
                    class="text-3xl sm:text-4xl md:text-5xl lg:text-[56px] font-medium tracking-tight text-black leading-[1.12]">
                    {{ $newsTitle }}
                </h2>
            </div>
        @endif

        @php
            $featuredBlog = $blogs->first();
            $otherBlogs = $blogs->slice(1);
        @endphp

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-[100px]">

            @if ($featuredBlog)
                @php
                    $fBlogTitle = $featuredBlog->getTranslation('name', $locale) ?: $featuredBlog->name;
                    $fBlogImg = $resolveAsset($featuredBlog->image);
                    $fBlogDate = $featuredBlog->blog_date ? \Carbon\Carbon::parse($featuredBlog->blog_date)->format('d M Y') : ($featuredBlog->created_at ? $featuredBlog->created_at->format('d M Y') : '');
                    $fBlogUrl = \Illuminate\Support\Facades\Route::has('blogs.details') ? route('blogs.details', $featuredBlog->slug) : url('/blogs/' . $featuredBlog->slug);
                @endphp
                <article class="lg:col-span-6 group cursor-pointer">
                    <a href="{{ $fBlogUrl }}" class="block">
                        @if ($fBlogImg)
                            <div class="relative w-full aspect-[16/10] overflow-hidden bg-zinc-100 shadow-sm mb-6">
                                <img src="{{ $fBlogImg }}" alt="{{ $fBlogTitle }}"
                                    class="w-full h-full object-cover object-center transition-transform duration-700 ease-out group-hover:scale-105" />
                            </div>
                        @endif

                        <div class="flex items-center justify-between text-[18px] text-secondary font-normal mb-3">
                            <span>{{ $fBlogDate }}</span>
                            <span>{{ $featuredBlog->reading_time }}</span>
                        </div>

                        <h3
                            class="text-[20px] lg:text-[25px] font-medium text-black leading-tight transition-colors duration-300 group-hover:text-primary hover:underline">
                            {{ $fBlogTitle }}
                        </h3>
                    </a>
                </article>
            @endif

            @if ($otherBlogs->isNotEmpty())
                <div class="lg:col-span-6 flex flex-col divide-y divide-zinc-200">
                    @foreach ($otherBlogs as $blog)
                        @php
                            $bTitle = $blog->getTranslation('name', $locale) ?: $blog->name;
                            $bImg = $resolveAsset($blog->image);
                            $bDate = $blog->blog_date ? \Carbon\Carbon::parse($blog->blog_date)->format('d M Y') : ($blog->created_at ? $blog->created_at->format('d M Y') : '');
                            $bUrl = \Illuminate\Support\Facades\Route::has('blogs.details') ? route('blogs.details', $blog->slug) : url('/blogs/' . $blog->slug);
                        @endphp
                        <article class="group cursor-pointer {{ $loop->first ? 'pb-8 pt-0' : ($loop->last ? 'pt-8' : 'pb-8 pt-8') }}">
                            <a href="{{ $bUrl }}" class="flex items-start gap-6 sm:gap-8">
                                @if ($bImg)
                                    <div class="flex-shrink-0 w-28 h-24 sm:w-36 sm:h-28 overflow-hidden bg-zinc-100 shadow-sm">
                                        <img src="{{ $bImg }}" alt="{{ $bTitle }}"
                                            class="w-full h-full object-cover object-center transition-transform duration-700 ease-out group-hover:scale-105" />
                                    </div>
                                @endif
                                <div class="flex-1 flex flex-col justify-between h-full">
                                    <div class="flex items-center justify-between text-[18px] text-secondary font-normal mb-2.5">
                                        <span>{{ $bDate }}</span>
                                        <span>{{ $blog->reading_time }}</span>
                                    </div>
                                    <h4
                                        class="text-[20px] lg:text-[25px] font-medium text-black leading-tight transition-colors duration-300 group-hover:text-primary group-hover:underline max-w-[90%]">
                                        {{ $bTitle }}
                                    </h4>
                                </div>
                            </a>
                        </article>
                    @endforeach
                </div>
            @endif

        </div>

    </div>
</section>
@endif
