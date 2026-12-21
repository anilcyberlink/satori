@extends('themes.default.common.master')
@section('title', 'BLOGS')
@section('meta_keyword', '')
@section('meta_description', '')
@section('thumbnail', '')
@section('content')

    <main id="main-content" class="bg-white" aria-label="Satori Adventures BLOG LIST">

        <section class="relative h-[220px] sm:h-[260px] lg:h-[285px] overflow-hidden" aria-labelledby="BLOG LIST-page-title">
            <img src="{{ asset('theme-assets/about-banner.jpg') }}" alt="BLOG LIST " width="1920" height="600"
                fetchpriority="high" decoding="async" class="absolute inset-0 w-full h-full object-cover object-center">
            <div class="absolute inset-0 bg-gradient-to-t from-[#071c2d]/95 via-[#071c2d]/45 to-[#071c2d]/10"
                aria-hidden="true"></div>
            <div
                class="relative z-10 h-full max-w-8xl mx-auto px-4 sm:px-6 md:px-8 lg:px-12 xl:px-16 flex items-end pb-6 sm:pb-8 lg:pb-10">
                <div class="w-full flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 sm:gap-6">
                    <!-- Page Title & Description -->
                    <div class="min-w-0 max-w-6xl">
                        <h1 id="about-page-title"
                            class="text-white text-2xl sm:text-3xl md:text-4xl lg:text-[54px] font-bold capitalize tracking-tight leading-none break-words">
                            News & Blogs
                        </h1>
                        <p class="mt-2 text-white text-xs sm:text-sm md:text-[15px] lg:text-[17px] font-semibold capitalize tracking-wide leading-snug break-words"
                            style="color:white !important;">
                            Read the latest news, trekking guides, expedition updates and Himalayan adventure stories from
                            Satori Adventures
                        </p>
                    </div>
                    <!-- Breadcrumb -->
                    <nav aria-label="Breadcrumb"
                        class="flex shrink-0 items-center gap-2 bg-[var(--text-primary)] text-sm md:text-[16px] lg:text-[17px] capitalize font-medium text-white backdrop-blur-sm px-3 sm:px-4 py-2 rounded-md whitespace-nowrap max-w-fit overflow-hidden">
                        <a href="{{ url('/') }}" class="transition-colors hover:text-white/80 shrink-0">
                            Home
                        </a>
                        <span class="shrink-0">/</span>
                        <span class="hover:text-white/80 truncate">
                            News & Blogs
                        </span>
                    </nav>
                </div>
            </div>
        </section>

        <!-- 02. NEWS & BLOGS CONTENT -->
        <section class="bg-white py-10 sm:py-12 lg:py-14" aria-labelledby="recent-news-title">
            <div class="max-w-8xl mx-auto px-5 sm:px-8 lg:px-12 xl:px-16">
                <!-- FEATURED + RECENT-->
                <div
                    class="grid grid-cols-1 lg:grid-cols-[minmax(0,2fr)_minmax(270px,1fr)] gap-6 lg:gap-7 lg:items-stretch">
                    <!-- FEATURED BLOG -->
                    @if ($featured)
                        <article
                            class="group relative flex h-full min-h-0 flex-col overflow-hidden rounded-[10px] border border-slate-200 bg-[var(--primary)] shadow-md max-sm:aspect-[1.5]">
                            <a href="{{ route('page.blogdetail', $featured->uri) }}"
                                class="flex h-full min-h-0 w-full flex-col" aria-label="Read {{ $featured->title }}">
                                <div class="relative min-h-0 flex-1 overflow-hidden">
                                    <img src="{{ $featured->thumbnail ? asset('uploads/blogs/' . $featured->thumbnail) : asset('theme-assets/default.jpg') }}"
                                        alt="{{ $featured->title }}" width="1200" height="700" loading="eager"
                                        decoding="async"
                                        class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-105">
                                    @if ($featured->blog_type)
                                        <span
                                            class="absolute top-4 left-4 bg-white text-[var(--text-primary)] px-3 py-1.5 rounded-md text-[13px] font-normal capitalize tracking-wide shadow-md">
                                            {{ $featured->blog_type }}
                                        </span>
                                    @endif
                                </div>
                                <div class="shrink-0 bg-[var(--primary)] px-5 py-4 sm:px-6 sm:py-4 max-sm:px-4 max-sm:py-3">
                                    <div
                                        class="flex items-center gap-2 text-[15px] font-normal leading-none text-white sm:text-[16px]">
                                        <i class="fa-regular fa-calendar text-[18px]" aria-hidden="true"></i>
                                        <time
                                            datetime="{{ $featured->blog_date }}">
                                            {{ $featured->blog_date }}
                                        </time>
                                    </div>
                                    <h3
                                        class="mt-2 line-clamp-2 text-[20px] font-semibold capitalize leading-[1.15] text-white sm:text-[21px] lg:text-[22px]">
                                        {{ $featured->title }}
                                    </h3>
                                </div>
                            </a>
                        </article>
                    @else
                        <div
                            class="flex min-h-[300px] items-center justify-center rounded-[10px] border border-slate-200 bg-slate-50 p-6 text-center">
                            <p class="text-lg font-medium text-slate-500">No featured blog available.</p>
                        </div>
                    @endif
                    
                    <!-- RECENT NEWS -->
                    <div class="space-y-4" data-related-blogs-container>
                        <form action="{{ route('page.blogs') }}" method="GET"
                            class="flex w-full items-center gap-2 sm:gap-3">
                            <!-- Search -->
                            <div class="relative min-w-0 flex-1">
                                <label for="blog-search" class="sr-only">Search blogs</label>
                                <input id="blog-search" name="q" type="search" value="{{ request('q') }}"
                                    placeholder="Search Here" autocomplete="off"
                                    class="h-10 w-full min-w-0 rounded-full border border-transparent bg-[#E2EBF5] px-4 pr-9 text-sm font-semibold capitalize tracking-wide text-black outline-none transition placeholder:text-[var(--text-primary)] focus:border-[#8ab9ca] focus:bg-white sm:w-[200px] sm:px-8 sm:pr-6 sm:text-base">
                                <button type="submit" aria-label="Search blogs"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-[var(--text-primary)] transition-colors hover:text-[var(--teal-brand)]">
                                    <i class="fa-solid fa-magnifying-glass text-sm sm:text-base" aria-hidden="true"></i>
                                </button>
                            </div>
                            <!-- Sort -->
                            <label class="relative shrink-0">
                                <span class="sr-only">Sort blogs</span>
                                <select name="sort" id="related-blogs" onchange="this.form.submit()"
                                    class="h-10 w-[125px] appearance-none rounded-full border bg-[#D6DEE8] pl-3 pr-8 text-sm font-semibold capitalize tracking-wide text-[var(--text-primary)] outline-none transition focus:border-[#8ab9ca] focus:bg-white sm:w-[140px] sm:pl-4 sm:pr-4 sm:text-base">
                                    <option value="default" {{ $sort == 'default' ? 'selected' : '' }}>Sort By</option>
                                    <option value="newest" {{ $sort == 'newest' ? 'selected' : '' }}>Newest</option>
                                    <option value="oldest" {{ $sort == 'oldest' ? 'selected' : '' }}>Oldest</option>
                                    <option value="az" {{ $sort == 'az' ? 'selected' : '' }}>A - Z</option>
                                </select>
                                <span
                                    class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-[var(--teal-brand)]"
                                    aria-hidden="true">
                                    <i class="fa-solid fa-chevron-down text-sm sm:text-base"></i>
                                </span>
                            </label>
                        </form>
                        <!-- Recent News -->
                        @forelse ($recent as $row)
                            <article class="group">
                                <a href="{{ route('page.blogdetail', $row->uri) }}" class="flex gap-3.5">
                                    <div
                                        class="relative h-[103px] w-[184px] shrink-0 overflow-hidden rounded-md bg-slate-200">
                                        <img src="{{ $row->thumbnail ? asset('uploads/blogs/' . $row->thumbnail) : asset('theme-assets/default.jpg') }}"
                                            alt="{{ $row->title }}" width="500" height="300" loading="lazy"
                                            decoding="async"
                                            class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                                    </div>
                                    <div class="min-w-0">
                                        <time
                                            datetime="{{ $row->blog_date }}"
                                            class="text-[17px] font-normal text-black">
                                            <i class="fa-regular fa-calendar text-[var(--teal-brand)]"
                                                aria-hidden="true"></i>
                                            {{ $row->blog_date }}
                                        </time>
                                        <h3
                                            class="mt-1 line-clamp-2 text-lg font-semibold leading-[1.45] text-[var(--text-primary)] transition-colors group-hover:text-[var(--teal-brand)] sm:text-xl">
                                            {{ $row->title }}
                                        </h3>
                                    </div>
                                </a>
                            </article>
                        @empty
                            <p class="py-6 text-center text-sm text-slate-500">No recent blogs found.</p>
                        @endforelse
                    </div>
                </div>
                <!-- LOWER CONTENT -->
                <div
                    class="grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_320px] xl:grid-cols-[minmax(0,1fr)_350px] gap-8 lg:gap-10 mt-10">
                    <!-- BLOG GRID -->
                    <div>
                        @if ($blogs->count())
                            <div class="grid grid-cols-1 gap-x-5 gap-y-8 sm:grid-cols-2 xl:grid-cols-3">
                                @foreach ($blogs as $row)
                                    <article class="group">
                                        <a href="{{ route('page.blogdetail', $row->uri) }}" class="block">
                                            <div class="relative h-[180px] overflow-hidden rounded-lg border border-slate-200 bg-slate-100 sm:h-[200px] lg:h-[203px]">
                                                    <img src="{{ $row->thumbnail ? asset('uploads/blogs/' . $row->thumbnail) : asset('theme-assets/default.jpg') }}"
                                                        alt="{{ $row->title }}" width="800" height="500"
                                                        loading="lazy" decoding="async"
                                                        class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                                                @if ($row->blog_type)
                                                    <span
                                                        class="absolute top-3 left-3 rounded-md bg-[var(--text-primary)] px-2.5 py-1 text-[13px] font-semibold capitalize text-white shadow-sm">
                                                        {{ $row->blog_type }}
                                                    </span>
                                                @endif
                                            </div>
                                        </a>
                                        <div class="mt-3">
                                            <time
                                                datetime="{{ $row->blog_date }}"
                                                class="flex items-center gap-1 text-[17px] font-normal text-black">
                                                <i class="fa-regular fa-calendar text-[var(--teal-brand)]"
                                                    aria-hidden="true"></i>
                                                {{ $row->blog_date }}
                                            </time>
                                            <h3
                                                class="mt-1 line-clamp-2 min-h-[3em] text-lg font-semibold leading-[1.5] text-[var(--text-primary)] sm:text-xl">
                                                <a href="{{ route('page.blogdetail', $row->uri) }}"
                                                    class="transition-colors hover:text-[var(--teal-brand)]">
                                                    {{ $row->title }}
                                                </a>
                                            </h3>
                                            @if ($row->brief)
                                                <p class="mt-2 line-clamp-2 text-sm leading-6 text-slate-600">
                                                    {{ strip_tags($row->brief) }}
                                                </p>
                                            @endif
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                            <!-- PAGINATION -->
                            <div class="mt-10">
                                {{ $blogs->links('themes.default.common.pagination') }}
                            </div>
                        @endif
                    </div>

                    <!-- OTHER SIDEBAR -->
                    <aside class="w-full overflow-hidden rounded-[10px] border border-slate-200 bg-[#E2E2E2] self-start"
                        aria-labelledby="blog-categories-title">
                        <!-- Header -->
                        <div class="rounded-t-sm bg-[var(--header)] px-4 py-3">
                            <h2 id="blog-categories-title"
                                class="text-center text-lg sm:text-xl font-medium capitalize tracking-[0.08em] text-white">
                                Company Informations
                            </h2>
                        </div>
                        <!-- Links -->
                        <nav aria-label="Blog categories" class="bg-[#E2E2E2]">
                            @foreach ($related as $row)
                                <a href="{{ route('page.posttype_detail', $row->uri) }}" aria-current="page"
                                    class="group flex items-center justify-between border-b-2 border-slate-200 bg-white px-4 py-3 text-lg font-medium text-[var(--text-primary)] transition-all duration-200 hover:bg-[#f5f9fb] hover:text-[var(--teal-brand)]">
                                    <span class="flex items-center gap-2">
                                        <span
                                            class="flex h-4 w-4 items-center justify-center text-[var(--text-primary)] transition-all duration-200 group-hover:text-[var(--teal-brand)]">
                                            <i class="fa-solid fa-caret-right text-sm" aria-hidden="true"></i>
                                        </span>
                                        {{ $row->post_type }}
                                    </span>
                                </a>
                            @endforeach
                        </nav>
                    </aside>
                </div>
            </div>
        </section>
    </main>

@endsection

@section('schema')
@endsection
