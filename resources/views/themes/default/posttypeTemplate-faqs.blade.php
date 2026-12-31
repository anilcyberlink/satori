@extends('themes.default.common.master')
@section('title', $data->post_type)
@section('meta_keyword', $data->meta_keyword)
@section('meta_description', $data->meta_description)
@section('thumbnail', $data->banner)
@section('content')

    <main id="main-content" class="satori-{{ $data->post_type }}-page bg-white">

        {{-- Old banner (kept for quick rollback)
        <section class="relative h-[220px] sm:h-[260px] lg:h-[285px] overflow-hidden"
            aria-labelledby="{{ $data->post_type }}-page-title">
            <img src="{{ $data->banner ? asset('uploads/original/' . $data->banner) : asset('theme-assets/about-banner.jpg') }}"
                alt="{{ $data->post_type }}" width="1920" height="600" fetchpriority="high" decoding="async"
                class="absolute inset-0 w-full h-full object-cover object-center">
            <div class="absolute inset-0 bg-gradient-to-t from-[#071c2d]/95 via-[#071c2d]/45 to-[#071c2d]/10"
                aria-hidden="true"></div>
            <div
                class="relative z-10 h-full max-w-8xl mx-auto px-4 sm:px-6 md:px-8 lg:px-12 xl:px-16 flex items-end pb-6 sm:pb-8 lg:pb-10">
                <div class="w-full flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 sm:gap-6">
                    <!-- Page Title & Description -->
                    <div class="min-w-0 max-w-6xl">
                        <h1 id="about-page-title"
                            class="text-white text-2xl sm:text-3xl md:text-4xl lg:text-[54px] font-bold uppercase tracking-tight leading-none break-words">
                            {{ $data->post_type }}
                        </h1>
                        <p class="mt-2 text-white text-xs sm:text-sm md:text-[15px] lg:text-[17px] font-semibold capitalize tracking-wide leading-snug break-words"
                            style="color:white !important;">
                            {{ $data->associated_title }}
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
                            {{ $data->post_type }}
                        </span>
                    </nav>
                </div>
            </div>
        </section>
        --}}
        {{-- New responsive banner (uncropped on mobile, identical overlay on sm+/desktop) --}}
        <section class="relative bg-[#071c2d] sm:bg-transparent sm:h-[260px] lg:h-[285px] overflow-hidden"
            aria-labelledby="{{ $data->post_type }}-page-title">
            <img src="{{ $data->banner ? asset('uploads/original/' . $data->banner) : asset('theme-assets/about-banner.jpg') }}"
                alt="{{ $data->post_type }}" width="1920" height="600" fetchpriority="high" decoding="async"
                class="block w-full h-auto sm:absolute sm:inset-0 sm:h-full sm:object-cover sm:object-center">
            <div class="hidden sm:block sm:absolute sm:inset-0 bg-gradient-to-t from-[#071c2d]/95 via-[#071c2d]/45 to-[#071c2d]/10"
                aria-hidden="true"></div>
            <div
                class="relative z-10 sm:h-full max-w-8xl mx-auto px-4 py-4 sm:py-0 sm:px-6 md:px-8 lg:px-12 xl:px-16 sm:flex sm:items-end sm:pb-8 lg:pb-10">
                <div class="w-full flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 sm:gap-6">
                    <!-- Page Title & Description -->
                    <div class="min-w-0 max-w-6xl">
                        <h1 id="about-page-title"
                            class="text-white text-2xl sm:text-3xl md:text-4xl lg:text-[54px] font-bold uppercase tracking-tight leading-none break-words">
                            {{ $data->post_type }}
                        </h1>
                        <p class="mt-2 text-white text-xs sm:text-sm md:text-[15px] lg:text-[17px] font-semibold capitalize tracking-wide leading-snug break-words"
                            style="color:white !important;">
                            {{ $data->associated_title }}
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
                            {{ $data->post_type }}
                        </span>
                    </nav>
                </div>
            </div>
        </section>

        <!-- RELATED FAQS -->
        <section id="related-faqs" class="relative overflow-hidden bg-[#d7ebf3] py-8 sm:py-10 lg:py-12"
            aria-labelledby="related-faqs-title">
            <div class="mx-auto max-w-8xl px-5 sm:px-8 lg:px-12 xl:px-16">
                <!-- Header -->
                <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                    <!-- Search / Sort -->
                    <div class="flex w-full items-center gap-2 sm:w-auto sm:gap-3">
                        <!-- Search / Sort -->
                        <form action="{{ url()->current() }}" method="GET" class="flex w-full items-center gap-2 sm:w-auto sm:gap-3">
                            <!-- Search -->
                            <div class="relative min-w-0 flex-1 sm:flex-none">
                                <label for="faq-search" class="sr-only">Search FAQs</label>
                                <input id="faq-search" name="q" type="search" value="{{ request('q') }}" placeholder="Search Here" autocomplete="off" class="h-10 w-full min-w-0 rounded-full border border-transparent bg-[#E2EBF5] px-4 pr-9 text-sm font-semibold capitalize tracking-wide text-black outline-none transition placeholder:text-[var(--text-primary)] focus:border-[#8ab9ca] focus:bg-white sm:w-[200px] sm:px-8 sm:pr-6 sm:text-base">
                                <button type="submit" aria-label="Search FAQs" class="absolute right-3 top-1/2 -translate-y-1/2 text-[var(--text-primary)] transition-colors hover:text-[var(--teal-brand)]">
                                    <i class="fa-solid fa-magnifying-glass text-sm sm:text-base" aria-hidden="true"></i>
                                </button>
                            </div>
                            <!-- Sort -->
                            <label class="relative shrink-0">
                                <span class="sr-only">Sort FAQs</span>
                                <select name="sort" onchange="window.location.href='{{ url()->current() }}?sort='+this.value" class="h-10 w-[125px] appearance-none rounded-full border bg-[#D6DEE8] pl-3 pr-8 text-sm font-semibold capitalize tracking-wide text-[var(--text-primary)] outline-none transition focus:border-[#8ab9ca] focus:bg-white sm:w-[140px] sm:pl-4 sm:pr-4 sm:text-base">
                                    <option value="default" {{ $sort == 'default' ? 'selected' : '' }}>Sort By</option>
                                    <option value="newest" {{ $sort == 'newest' ? 'selected' : '' }}>Newest</option>
                                    <option value="oldest" {{ $sort == 'oldest' ? 'selected' : '' }}>Oldest</option>
                                    <option value="az" {{ $sort == 'az' ? 'selected' : '' }}>A - Z</option>
                                </select>
                                <span class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-[var(--teal-brand)]" aria-hidden="true">
                                    <i class="fa-solid fa-chevron-down text-sm sm:text-base"></i>
                                </span>
                            </label>
                        </form>
                    </div>
                </div>

                <div id="faq-results-container">
                    @include('themes.default.layouts.faq-search-results', ['posts' => $posts, 'data' => $data])
                </div>
            </div>
        </section>
    </main>
@endsection

@section('schema')
@endsection
