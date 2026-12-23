@extends('themes.default.common.master')
@section('title', 'MEET OUR TEAM')
@section('meta_keyword', 'Meet Our Team | Satori Adventures')
@section('meta_description', '')
@section('content')

    <main id="main-content" class="bg-white" aria-label="Blog article">
        <!-- 01. BREADCRUMB -->
        <div class="bg-blog-blue border-t border-white/10">
            <div class="mx-auto w-full max-w-8xl px-4 sm:px-8 lg:px-12 xl:px-16">
                <nav aria-label="Breadcrumb"
                    class="flex min-h-[48px] w-full items-center gap-1.5 overflow-hidden capitalize whitespace-nowrap text-sm font-medium text-white sm:min-h-[54px] sm:gap-2 sm:text-base md:min-h-[60px] md:text-lg lg:text-xl">
                    <a href="{{ url('/') }}" class="shrink-0 transition-colors hover:text-white/80">
                        Home
                    </a>
                    <span aria-hidden="true" class="shrink-0">/</span>
                    <a href="{{ route('page.blogs') }}" class="shrink-0 transition-colors hover:text-white/80">
                        News & Blogs
                    </a>
                    <span aria-hidden="true" class="shrink-0 text-sm">/</span>
                    <span class="min-w-0 flex-1 truncate transition-colors hover:text-white/80"
                        title="{{ $data->title }}">
                        {{ $data->title }}
                    </span>
                </nav>
            </div>
        </div>

        <!-- 02. ARTICLE SECTION -->
        <section class="bg-white py-7 sm:py-8 lg:py-10" aria-labelledby="article-title">
            <div class="max-w-8xl mx-auto px-5 sm:px-8 lg:px-12 xl:px-16">
                <!-- ARTICLE + RELATED PACKAGES -->
                <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,2fr)_minmax(270px,1fr)] gap-6 sm:gap-7 items-start">
                    <!-- ARTICLE -->
                    <article class="min-w-0">
                        <!-- ARTICLE HEADER -->
                        <header class="mb-3">
                            <h1 id="article-title"
                                class="text-[var(--text-primary)] text-2xl sm:text-3xl lg:text-4xl xl:text-[39px] font-bold capitalize tracking-tight leading-[1.15]">
                                {{ $data->title }}
                            </h1>
                            <!-- Optional Subline Text -->
                            <p class="mt-1 max-w-4xl text-base font-medium sm:text-lg text-black/80 leading-relaxed">
                                {{ $data->sub_title }}
                            </p>
                            <!-- Article Meta -->
                            <div class="flex flex-wrap items-center gap-x-5 gap-y-3 mt-1">
                                <!-- Date -->
                                <time datetime="2027-03-18"
                                    class="flex items-center gap-2 text-base sm:text-[17px] text-black font-normal">
                                    <i class="fa-regular fa-calendar text-[var(--teal-brand)]" aria-hidden="true"></i>
                                    {{ $data->blog_date }}
                                </time>
                                <!-- <span class="w-1.5 h-1.5 rounded-full bg-slate-300" aria-hidden="true"></span> -->
                                <!-- Author -->
                                <span class="flex items-center gap-2 text-base sm:text-[17px] text-black font-normal">
                                    <i class="fa-regular fa-user text-[var(--teal-brand)] text-base" aria-hidden="true"></i>
                                    {{ $data->blog_writer }}
                                </span>
                            </div>
                        </header>

                        <!-- FEATURE IMAGE -->
                        <figure class="group relative rounded-lg shadow-md overflow-hidden">
                            <img src="{{ $data->banner ? asset('uploads/blogs/' . $data->banner) : asset('theme-assets/about-banner.jpg') }}"
                                alt="{{ $data->title }}" width="1400"
                                height="800" fetchpriority="high" decoding="async"
                                class="w-full h-[300px] sm:h-[430px] lg:h-[430px] object-cover transition-transform duration-700 group-hover:scale-[1.015]">
                            @if($data->blog_type)
                                <span
                                    class="absolute top-3 left-3 bg-[var(--text-primary)] text-white px-2.5 py-1 rounded-md text-[13px] font-semibold capitalize shadow-sm">
                                    {{ $data->blogType->title }}
                                </span>
                            @endif
                        </figure>

                        <!-- ARTICLE CONTENT -->
                        <div class="mt-7 sm:mt-8">
                            <!-- Paragraph 01 -->
                            <p class="text-sm sm:text-base lg:text-[17px] text-black leading-[1.9] text-justify">
                                {{ $data->associated_title }}
                            </p>
                            <p class="text-sm sm:text-base lg:text-[17px] text-black leading-[1.9] text-justify">
                                {{ $data->brief }}
                            </p>
                            <!-- Paragraph 02 -->
                            <p class="mt-5 text-sm sm:text-base lg:text-[17px] text-black leading-[1.9] text-justify">
                                {!! $data->description !!}
                            </p>
                        </div>

                        <!-- SHARE -->
                        <div class="mt-9 pt-6 border-t border-slate-200">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                <div>
                                    <p class="text-black text-lg sm:text-[19px] font-semibold capitalize tracking-wide">
                                        SHARE WITH FRIENDS
                                    </p>
                                    <!-- <p class="mt-1 text-xs sm:text-sm text-slate-500">
                                        Share this article with your travel community.
                                    </p> -->
                                    <!-- Social Buttons -->
                                    <div class="flex items-center gap-2.5 mt-4">
                                        <!-- Facebook -->
                                        <a  aria-label="Share on Facebook"
                                            class="w-[40px] h-[41px] sm:w-[42px] sm:h-[43px] rounded-full bg-[var(--primary)] text-white flex items-center justify-center shadow-sm hover:-translate-y-1 hover:shadow-md transition-all duration-200">
                                            <i class="fa-brands fa-facebook-f text-xl" aria-hidden="true"></i>
                                        </a>
                                        <!-- Instagram -->
                                        <a  aria-label="Share on Instagram"
                                            class="w-[40px] h-[41px] sm:w-[42px] sm:h-[43px] rounded-full bg-[var(--primary)] text-white flex items-center justify-center shadow-sm hover:-translate-y-1 hover:shadow-md transition-all duration-200">
                                            <i class="fa-brands fa-instagram text-xl" aria-hidden="true">
                                            </i>
                                        </a>
                                        <!-- WhatsApp -->
                                        <a  aria-label="Share on WhatsApp"
                                            class="w-[40px] h-[41px] sm:w-[42px] sm:h-[43px] rounded-full bg-[var(--primary)] text-white flex items-center justify-center shadow-sm hover:-translate-y-1 hover:shadow-md transition-all duration-200">
                                            <i class="fa-brands fa-whatsapp text-xl" aria-hidden="true">
                                            </i>
                                        </a>
                                        <!-- X -->
                                        <a  aria-label="Share on X"
                                            class="w-[40px] h-[41px] sm:w-[42px] sm:h-[43px] rounded-full bg-[var(--primary)] text-white flex items-center justify-center shadow-sm hover:-translate-y-1 hover:shadow-md transition-all duration-200">
                                            <i class="fa-brands fa-x-twitter text-xl" aria-hidden="true"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </article>

                    <!-- RELATED PACKAGES -->
                    <aside class="lg:sticky lg:top-24" aria-labelledby="related-packages-title">
                        <div class="overflow-hidden">
                            <!-- Sidebar Header -->
                            <div class="pb-4 flex items-center gap-3 bg-white">
                                <span class="h-8 w-2 bg-[var(--teal-brand)] flex-shrink-0"></span>
                                <h2 id="related-packages-title"
                                    class="text-[var(--primary-dark)] text-3xl sm:text-[33px] font-bold capitalize tracking-tight leading-none">
                                    Related Blogs
                                </h2>
                            </div>
                            <!-- Package List -->
                            <div class="space-y-4">
                                @foreach($related as $row)
                                    <article class="group">
                                        <a href="{{ route('page.blogdetail', $row->uri) }}" class="flex gap-3.5">
                                            <div
                                                class="relative w-[184px] h-[103px] shrink-0 rounded-md overflow-hidden bg-slate-200">
                                                <img src="{{ $row->thumbnail ? asset('uploads/blogs/' . $row->thumbnail) : asset('theme-assets/default.jpg') }}"
                                                    alt="{{ $row->title }}" width="500" height="300"
                                                    loading="lazy" decoding="async"
                                                    class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                                            </div>
                                            <div class="min-w-0">
                                                <time datetime="{{ $row->blog_date }}" class="text-[17px] text-black font-normal">
                                                    <i class="fa-regular fa-calendar text-[var(--teal-brand)]"
                                                        aria-hidden="true"></i>
                                                    {{ $row->blog_date }}
                                                </time>
                                                <h3
                                                    class="mt-1 text-lg sm:text-xl font-semibold text-[var(--text-primary)] leading-[1.45] line-clamp-3 group-hover:text-[var(--teal-brand)] transition-colors">
                                                    {{ $row->title }}
                                                </h3>
                                            </div>
                                        </a>
                                    </article>
                                @endforeach
                            </div>
                        </div>
                    </aside>

                </div>
            </div>
        </section>
    </main>

@stop
