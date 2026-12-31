@extends('themes.default.common.master')
@section('title', $data->post_type)
@section('meta_keyword', $data->meta_keyword)
@section('meta_description', $data->meta_description)
@section('thumbnail', $data->banner)
@section('content')

    <main id="main-content" class="satori-why-page bg-white" aria-label="Why choose Satori Adventures">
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
        <!-- EQUIPMENT OVERVIEW SECTION -->
        <section class="relative bg-white py-12 overflow-visible" aria-labelledby="nepal-overview-title">

            <div class="absolute inset-x-0 top-0 bottom-0 scale-x-[-1] bg-[url('./assets/img/background/8000-mountain-bg.webp')] bg-cover bg-no-repeat bg-[position:center_-100px]"
                aria-hidden="true"></div>

            <div class="relative max-w-8xl items-end px-5 pb-7 sm:px-8 sm:pb-10 lg:px-12 xl:px-16">

                <div
                    class="grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_320px] xl:grid-cols-[minmax(0,1fr)_350px] gap-10 lg:gap-14 items-start">

                    <!-- LEFT: OVERVIEW -->
                    <article class="relative overflow-visible">

                        <div class="relative z-10">

                            <div class="flex items-start gap-3 mb-5">
                                <span class="h-10 w-2 shrink-0 bg-[var(--teal-brand)]" aria-hidden="true"></span>

                                <h2 id="nepal-overview-title"
                                    class="pt-1 font-bold uppercase leading-none tracking-tight text-[var(--text-primary)] text-3xl sm:text-4xl lg:text-[39px]">
                                    {{ $data->post_type }}
                                </h2>
                            </div>

                            <div
                                class="rich-text max-w-5xl text-justify text-sm leading-5 text-black font-normal sm:text-base sm:leading-7 lg:text-lg">

                                {!! $data->content !!}

                            </div>

                        </div>
                    </article>

                    <!-- RIGHT: EQUIPMENT GUIDE -->
                    <aside class="w-full overflow-hidden rounded-[10px] border border-slate-200 z-10 bg-[#E2E2E2]"
                        aria-labelledby="other-destinations-title">

                        <div class="rounded-t-sm bg-[var(--header)] px-4 py-3">
                            <h2 id="other-destinations-title"
                                class="text-center text-xl font-medium uppercase tracking-[0.08em] text-white">
                                Related Posts
                            </h2>
                        </div>

                        <nav aria-label="Equipment guide" class="bg-[#E2E2E2]">
                            @foreach ($related_posttype as $value)
                                <a href="{{ route('page.posttype_detail', $value->uri) }}" aria-current="page"
                                    class="group flex items-center justify-between border-b-2 border-slate-200 bg-white px-4 py-3 text-lg font-medium text-[var(--text-primary)] transition-all duration-200 hover:bg-[#f5f9fb] hover:text-[var(--teal-brand)]">
                                    <span class="flex items-center gap-2">
                                        <span
                                            class="flex h-4 w-4 items-center justify-center text-[var(--text-primary)] transition-all duration-200 group-hover:text-[var(--teal-brand)]">
                                            <i class="fa-solid fa-caret-right text-sm" aria-hidden="true"></i>
                                        </span>
                                        {{ $value->post_type }}
                                    </span>
                                    <i class="fa-solid fa-chevron-right text-sm text-slate-300 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:text-[var(--teal-brand)]"
                                        aria-hidden="true"></i>
                                </a>
                            @endforeach

                        </nav>
                    </aside>

                </div>
            </div>
        </section>

        <!-- EQUIPMENT SECTION -->
        <section class="pb-8 sm:pb-10 lg:pb-12 overflow-visible">

            <div class="mx-auto max-w-8xl px-5 sm:px-8 lg:px-12 xl:px-16">

                <!-- SECTION HEADER -->
                <div class="mb-7 flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">

                    {{-- <div class="border-l-[8px] border-[var(--teal-brand)] pl-4 sm:pl-5">

                        <h2
                            class="text-xl font-bold uppercase leading-none tracking-tight text-2xl sm:text-3xl lg:text-[33px]">
                            Equipment
                        </h2>

                        <p class="text-base font-medium text-black sm:text-lg">
                            Perfect for climbers seeking group adventure, shared costs & guided support
                        </p>

                    </div> --}}

                    {{-- <!-- SEARCH + SORT -->
                    <div class="flex items-center gap-2">

                        <div class="relative w-full sm:w-[190px] lg:w-[210px]">

                            <label for="relatedFaqSearch" class="sr-only">
                                Search related information
                            </label>

                            <input id="relatedFaqSearch" type="search" placeholder="SEARCH HERE" autocomplete="off"
                                class="h-10 w-full rounded-full border border-slate-200 bg-[var(--light-bg)] px-4 pr-10 text-sm font-semibold uppercase tracking-wide text-[var(--primary-dark)] outline-none placeholder:text-[var(--text-primary)] transition focus:border-[#8bb8cb] focus:bg-white focus:ring-2 focus:ring-[var(--teal-brand)]/10 sm:h-11 sm:text-base">

                            <i class="fa-solid fa-magnifying-glass absolute right-4 top-1/2 -translate-y-1/2 text-sm text-[var(--primary-dark)]"
                                aria-hidden="true"></i>

                        </div>

                        <!-- SORT -->
                        <div class="relative shrink-0">

                            <label for="relatedFaqSort" class="sr-only">
                                Sort gallery
                            </label>

                            <select id="relatedFaqSort"
                                class="h-10 min-w-[115px] appearance-none rounded-full border border-slate-200 bg-[var(--light-bg)] pl-4 pr-9 text-sm font-semibold uppercase tracking-wide text-[var(--primary-dark)] outline-none transition focus:border-[#8bb8cb] focus:bg-white focus:ring-2 focus:ring-[var(--teal-brand)]/10 sm:h-11 sm:min-w-[125px] sm:text-base">

                                <option value="recent">SORT BY</option>
                                <option value="newest">NEWEST</option>
                                <option value="oldest">OLDEST</option>
                                <option value="az">A - Z</option>

                            </select>

                            <i class="fa-solid fa-chevron-down pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-base text-[var(--primary-dark)]"
                                aria-hidden="true"></i>

                        </div>

                    </div> --}}
                </div>

                <!-- RESULTS INFORMATION -->
                <div class="mb-4 flex items-center justify-between">
                    <p id="relatedFaqResults" class="text-base sm:text-lg font-semibold text-[var(--text-primary)]"
                        aria-live="polite">
                        Showing {{ $posts->count() }} of {{ $posts->count() }} results
                    </p>
                </div>

                <!-- CARDS GRID -->
                <div id="relatedFaqGrid" class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">

                    <!-- CARD 1 -->
                    @foreach ($posts as $row)
                        <article
                            class="related-faq-card group flex h-full flex-col overflow-hidden rounded-[10px] border border-[#c8dce4] bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl"
                            data-search="{{ $row->post_title }}" data-title="{{ $row->post_title }}"
                            data-date="2025-10-21" data-index="0">

                            <!-- IMAGE -->
                            <a href="{{ route('page.pagedetail', ['parentUri' => $data->uri, 'uri' => $row->uri]) }}"
                                class="relative block aspect-[16/9] overflow-hidden bg-slate-100"
                                aria-label="Read {{ $row->post_title }}">

                                <img src="{{ $row->page_thumbnail ? asset('uploads/medium/' . $row->page_thumbnail) : asset('theme-assets/document-placeholder.webp') }}"
                                    alt="{{ $row->post_title }}"
                                    class="h-full w-full object-cover transition duration-500 ease-out group-hover:scale-105"
                                    loading="lazy" decoding="async">

                                <div
                                    class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#06243a]/30 via-transparent to-transparent opacity-0 transition duration-300 group-hover:opacity-100">
                                </div>

                                @if ($row->post_excerpt)
                                    <div class="absolute left-4 top-4">
                                        <span
                                            class="inline-flex items-center rounded-lg bg-[var(--text-primary)] px-2.5 py-1 text-[13px] font-normal uppercase tracking-wide text-white shadow-md">
                                            {{ $row->post_excerpt }}
                                        </span>
                                    </div>
                                @endif

                            </a>

                            <!-- CONTENT -->
                            <div class="flex flex-1 flex-col p-5 sm:p-6">

                                <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-sm font-semibold text-black">

                                    <span class="inline-flex items-center gap-1.5">
                                        <i class="fa-regular fa-calendar text-xs"></i>
                                        {{ date('M d, Y', strtotime($row->created_at)) }}
                                    </span>

                                    <span class="text-black/90">•</span>

                                    <span class="inline-flex items-center gap-1.5">
                                        <i class="fa-regular fa-user text-xs"></i>
                                        Rishi Bhandari
                                    </span>

                                </div>

                                <h3
                                    class="mt-2 text-xl font-semibold leading-snug text-[var(--teal-brand)] transition-colors duration-300 group-hover:text-[var(--region-heading)] sm:text-2xl">
                                    <a href="{{ route('page.pagedetail', ['parentUri' => $data->uri, 'uri' => $row->uri]) }}"
                                        class="outline-none focus:text-[var(--region-heading)]">
                                        {{ $row->post_title }}
                                    </a>
                                </h3>

                                <div class="mt-auto pt-3">
                                    <a href="{{ route('page.pagedetail', ['parentUri' => $data->uri, 'uri' => $row->uri]) }}"
                                        class="inline-flex items-center gap-2 text-base font-semibold uppercase tracking-wide text-[var(--text-primary)] transition-all duration-300 hover:text-[var(--teal-brand)] focus:outline-none focus:ring-2 focus:ring-[var(--region-heading)]/30">
                                        READ MORE
                                        <i
                                            class="fa-solid fa-arrow-right text-[9px] transition-transform duration-300 group-hover:translate-x-1"></i>
                                    </a>
                                </div>

                            </div>
                        </article>
                    @endforeach


                </div>

                <!-- VIEW MORE -->
                @if($posts->count()>3)
                    <div id="relatedFaqViewMoreWrapper" class="mt-9 flex justify-center">
                        <button type="button" id="relatedFaqViewMore"
                            class="group inline-flex items-center justify-center gap-2 rounded-full border-2 border-[var(--region-heading)] bg-transparent px-7 py-3 text-xs font-black uppercase tracking-[0.08em] text-[var(--region-heading)] transition-all duration-300 hover:bg-[var(--region-heading)] hover:text-white hover:shadow-md focus:outline-none focus:ring-2 focus:ring-[var(--region-heading)]/30">
                            <span>VIEW MORE</span>
                            <i class="fa-solid fa-chevron-down text-[10px] transition-transform duration-300 group-hover:translate-y-0.5"></i>
                        </button>
                    </div>
                @endif

            </div>
        </section>

    </main>

@stop
