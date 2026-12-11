@extends('themes.default.common.master')
@section('title', 'Gallery | Satori Adventures')
@section('meta_keyword', '')
@section('meta_description', '')
@section('thumbnail', '')
@section('content')

    <main id="main-content" class="satori-gallery-page bg-white">

        <section class="relative h-[220px] sm:h-[260px] lg:h-[285px] overflow-hidden" aria-labelledby="about-page-title">
            <img src="{{ asset('theme-assets/about-banner.jpg') }}" alt="Satori Adventures trekking team in the Himalayas"
                width="1920" height="600" fetchpriority="high" decoding="async"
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
                            Gallery | Satori Adventures </h1>
                        <p class="mt-2 text-white text-xs sm:text-sm md:text-[15px] lg:text-[17px] font-semibold capitalize tracking-wide leading-snug break-words"
                            style="color:white !important;">SATORI ADVENTURES FIRMLY BELIEVES IN PROVIDING THE HIGHEST
                            QUALITY OF SERVICE IN TREKKING</p>
                    </div>
                    <!-- Breadcrumb -->
                    <nav aria-label="Breadcrumb"
                        class="flex shrink-0 items-center gap-2 bg-[var(--text-primary)] text-sm md:text-[16px] lg:text-[17px] capitalize font-medium text-white backdrop-blur-sm px-3 sm:px-4 py-2 rounded-md whitespace-nowrap max-w-fit overflow-hidden">
                        <a href="{{ url('/') }}" class="transition-colors hover:text-white/80 shrink-0">
                            Home
                        </a>
                        <span class="shrink-0">/</span>
                        <span class="hover:text-white/80 truncate">
                            Gallery
                        </span>
                    </nav>
                </div>
            </div>
        </section>

        <!-- GALLERY -->
        <section class="bg-white py-7 sm:py-9 lg:py-11" aria-label="Satori Adventures gallery">
            <div class="mx-auto max-w-8xl px-5 sm:px-8 lg:px-12 xl:px-16">
                <!-- MAIN TOOLBAR -->
                <div id="gallery-toolbar"
                    class="flex flex-col gap-5 border-b border-slate-300 pb-5 lg:flex-row lg:items-center lg:justify-between">

                    <!-- MAIN TABS -->
                    <div class="flex w-full items-center gap-2 overflow-x-auto pb-1 scrollbar-hide lg:w-auto" role="tablist"
                        aria-label="Gallery type">
                        <!-- PHOTOS -->
                        <button type="button"
                            class="gallery-main-tab shrink-0 rounded-full bg-[var(--primary-dark)] px-5 py-2.5 text-sm font-semibold uppercase tracking-wide text-white shadow-sm transition-all duration-300 hover:-translate-y-0.5 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-[var(--teal-brand)]/30 sm:px-6 sm:py-3 sm:text-base"
                            data-gallery-type="photos" role="tab" aria-selected="true">PHOTOS</button>
                        <!-- VIDEOS -->
                        <button type="button"
                            class="gallery-main-tab shrink-0 rounded-full bg-[var(--primary-dark)] px-5 py-2.5 text-sm font-semibold uppercase tracking-wide text-[var(--primary-dark)] transition-all duration-300 hover:-translate-y-0.5 hover:shadow-sm focus:outline-none focus:ring-2 focus:ring-[var(--teal-brand)]/30 sm:px-6 sm:py-3 sm:text-base"
                            data-gallery-type="videos" role="tab" aria-selected="false">VIDEOS</button>
                        <!-- PAST TRIPS -->
                        <button type="button"
                            class="gallery-main-tab shrink-0 rounded-full bg-[var(--primary-dark)] px-5 py-2.5 text-sm font-semibold uppercase tracking-wide text-[var(--primary-dark)] transition-all duration-300 hover:-translate-y-0.5 hover:bg-[#dce9f2] hover:shadow-sm focus:outline-none focus:ring-2 focus:ring-[var(--teal-brand)]/30 sm:px-6 sm:py-3 sm:text-base hidden"
                            data-gallery-type="past-trips" role="tab" aria-selected="false">PAST TRIPS</button>
                    </div>

                    <!-- SEARCH + SORT -->
                    <div id="gallery-tools" class="flex w-full items-center gap-2 sm:w-auto">
                        <!-- SEARCH -->
                        <div class="relative w-full sm:w-[190px] lg:w-[210px]">
                            <label for="gallery-search" class="sr-only">Search gallery</label>
                            <input id="gallery-search" type="search" placeholder="SEARCH HERE" autocomplete="off"
                                class="h-10 w-full rounded-full border border-slate-200 bg-[var(--light-bg)] px-4 pr-10 text-sm font-semibold uppercase tracking-wide text-[var(--primary-dark)] outline-none placeholder:text-[var(--text-primary)] transition focus:border-[#8bb8cb] focus:bg-white focus:ring-2 focus:ring-[var(--teal-brand)]/10 sm:h-11 sm:text-base">
                            <i class="fa-solid fa-magnifying-glass absolute right-4 top-1/2 -translate-y-1/2 text-sm text-[var(--primary-dark)]"
                                aria-hidden="true"></i>
                        </div>
                        <!-- SORT -->
                        <div class="relative shrink-0">
                            <label for="gallery-sort" class="sr-only">Sort gallery</label>
                            <select id="gallery-sort"
                                class="h-10 min-w-[115px] appearance-none rounded-full border border-slate-200 bg-[var(--light-bg)] pl-4 pr-9 text-sm font-semibold uppercase tracking-wide text-[var(--primary-dark)] outline-none transition focus:border-[#8bb8cb] focus:bg-white focus:ring-2 focus:ring-[var(--teal-brand)]/10 sm:h-11 sm:min-w-[125px] sm:text-base">
                                <option value="recent">SORT BY</option>
                                <option value="newest">SEASONS</option>
                                <option value="years">YEARS</option>
                            </select>
                            <i class="fa-solid fa-chevron-down pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-base text-[var(--primary-dark)]"
                                aria-hidden="true"></i>
                        </div>
                    </div>
                </div>

                <!-- CATEGORY FILTERS -->
                <div id="gallery-category-bar"
                    class="mt-5 flex items-center justify-start gap-2 overflow-x-auto pb-1 md:justify-center" role="tablist"
                    aria-label="Gallery category">
                    <button type="button"
                        class="gallery-category-filter shrink-0 rounded-full bg-[var(--primary-dark)] px-4 py-2 text-sm font-semibold uppercase tracking-wide text-white shadow-sm transition-all duration-300 hover:-translate-y-0.5 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-[var(--teal-brand)]/30 sm:px-5 sm:py-2.5 sm:text-base"
                        data-gallery-category="recent" aria-selected="true">RECENT</button>
                    <button type="button"
                        class="gallery-category-filter shrink-0 rounded-full bg-[#e8f0f6] px-4 py-2 text-sm font-semibold uppercase tracking-wide text-[var(--primary-dark)] transition-all duration-300 hover:-translate-y-0.5 hover:shadow-sm focus:outline-none focus:ring-2 focus:ring-[var(--teal-brand)]/30 sm:px-5 sm:py-2.5 sm:text-base"
                        data-gallery-category="expedition" aria-selected="false">EXPEDITION</button>
                    <button type="button"
                        class="gallery-category-filter shrink-0 rounded-full bg-[#e8f0f6] px-4 py-2 text-sm font-semibold uppercase tracking-wide text-[var(--primary-dark)] transition-all duration-300 hover:-translate-y-0.5 hover:shadow-sm focus:outline-none focus:ring-2 focus:ring-[var(--teal-brand)]/30 sm:px-5 sm:py-2.5 sm:text-base"
                        data-gallery-category="peak-climbing" aria-selected="false">PEAK CLIMBING</button>
                    <button type="button"
                        class="gallery-category-filter shrink-0 rounded-full bg-[#e8f0f6] px-4 py-2 text-sm font-semibold uppercase tracking-wide text-[var(--primary-dark)] transition-all duration-300 hover:-translate-y-0.5 hover:shadow-sm focus:outline-none focus:ring-2 focus:ring-[var(--teal-brand)]/30 sm:px-5 sm:py-2.5 sm:text-base"
                        data-gallery-category="trekking" aria-selected="false">TREKKING</button>
                </div>

                <!-- NORMAL PHOTO / VIDEO GRID -->
                <div id="gallery-grid"
                    class="mt-7 grid grid-cols-1 gap-[10px] sm:grid-cols-2 lg:grid-cols-3 lg:auto-rows-[232px]">
                    <!-- PHOTO 01 -->
                    {{-- <article data-gallery-album="everest-2023"
                        class="gallery-item gallery-media-item group relative h-[232px] overflow-hidden rounded-lg bg-slate-100 shadow-sm ring-1 ring-slate-200/70 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl lg:col-start-1 lg:row-start-1"
                        data-gallery-type="photos" data-gallery-category="expedition" data-gallery-date="2026-01-15"
                        data-gallery-title="MT EVEREST EXPEDITION 2023"
                        data-gallery-image="assets/img/gallery/gallery-01.webp" data-gallery-year="2023"> --}}
                    <article data-gallery-album="everest-2023" data-gallery-item data-gallery-group="past-gallery"
                        class="gallery-item gallery-media-item group relative h-[232px] overflow-hidden rounded-lg bg-slate-100 shadow-sm ring-1 ring-slate-200/70 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl lg:col-start-1 lg:row-start-1"
                        data-gallery-type="photos" data-gallery-category="expedition" data-gallery-date="2026-01-15"
                        data-gallery-title="MT EVEREST EXPEDITION 2023"
                        data-gallery-image="assets/img/gallery/gallery-01.webp" data-gallery-year="2023">
                        <a  class="absolute inset-0 h-full w-full cursor-pointer text-left"
                            aria-label="View Mt Everest Expedition 2023">
                            <img src="assets/img/gallery/gallery-01.webp" alt="Mount Everest expedition 2023"
                                width="900" height="630" loading="lazy" decoding="async"
                                class="h-full w-full object-cover transition duration-700 ease-out group-hover:scale-[1.05]">
                            <span class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/15 to-transparent"
                                aria-hidden="true"></span>
                            <span
                                class="absolute bottom-4 left-4 right-4 text-sm font-semibold uppercase leading-tight tracking-wide text-white sm:text-base">MT
                                EVEREST EXPEDITION 2023</span>
                        </a>
                    </article>
                    <!-- PHOTO 02 -->
                    {{-- <article data-gallery-album="annapurna-2023"
                        class="gallery-item gallery-media-item group relative h-[232px] overflow-hidden rounded-[8px] bg-slate-100 shadow-sm ring-1 ring-slate-200/70 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl lg:col-start-2 lg:row-start-1"
                        data-gallery-type="photos" data-gallery-category="expedition" data-gallery-date="2026-01-14"
                        data-gallery-title="MT EVEREST EXPEDITION 2024"
                        data-gallery-image="assets/img/gallery/gallery-01.webp" data-gallery-year="2024"> --}}
                    <article data-gallery-album="annapurna-2023" data-gallery-item data-gallery-group="past-gallery"
                        class="gallery-item gallery-media-item group relative h-[232px] overflow-hidden rounded-[8px] bg-slate-100 shadow-sm ring-1 ring-slate-200/70 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl lg:col-start-2 lg:row-start-1"
                        data-gallery-type="photos" data-gallery-category="expedition" data-gallery-date="2026-01-14"
                        data-gallery-title="MT EVEREST EXPEDITION 2024"
                        data-gallery-image="assets/img/gallery/gallery-01.webp" data-gallery-year="2024">
                        <a  class="absolute inset-0 h-full w-full cursor-pointer text-left"
                            aria-label="View Mt Everest Expedition 2023">
                            <img src="assets/img/gallery/gallery-01.webp" alt="Mount Everest expedition 2024"
                                width="900" height="630" loading="lazy" decoding="async"
                                class="h-full w-full object-cover transition duration-700 ease-out group-hover:scale-[1.05]">
                            <span class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/15 to-transparent"
                                aria-hidden="true"></span>
                            <span
                                class="absolute bottom-4 left-4 right-4 text-sm font-semibold uppercase leading-tight tracking-wide text-white sm:text-base">MT
                                EVEREST EXPEDITION 2024</span>
                        </a>
                    </article>
                    <!-- PHOTO 03 -->
                    {{-- <article data-gallery-album="manaslu-expedition"
                        class="gallery-item gallery-media-item group relative h-[232px] overflow-hidden rounded-[8px] bg-slate-100 shadow-sm ring-1 ring-slate-200/70 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl lg:col-start-3 lg:row-start-1"
                        data-gallery-type="photos" data-gallery-category="expedition" data-gallery-date="2026-01-13"
                        data-gallery-title="MT LANGTANG EXPEDITION 2023"
                        data-gallery-image="assets/img/gallery/gallery-01.webp" data-gallery-year="2023"> --}}
                    <article data-gallery-album="manaslu-expedition" data-gallery-item data-gallery-group="past-gallery"
                        class="gallery-item gallery-media-item group relative h-[232px] overflow-hidden rounded-[8px] bg-slate-100 shadow-sm ring-1 ring-slate-200/70 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl lg:col-start-3 lg:row-start-1"
                        data-gallery-type="photos" data-gallery-category="expedition" data-gallery-date="2026-01-13"
                        data-gallery-title="MT LANGTANG EXPEDITION 2023"
                        data-gallery-image="assets/img/gallery/gallery-01.webp" data-gallery-year="2023">
                        <a  class="absolute inset-0 h-full w-full cursor-pointer text-left"
                            aria-label="View Mt Everest Expedition 2023">
                            <img src="assets/img/gallery/gallery-01.webp" alt="Mount Langtang expedition 2023"
                                width="900" height="630" loading="lazy" decoding="async"
                                class="h-full w-full object-cover transition duration-700 ease-out group-hover:scale-[1.05]">
                            <span class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/15 to-transparent"
                                aria-hidden="true"></span>
                            <span
                                class="absolute bottom-4 left-4 right-4 text-sm font-semibold uppercase leading-tight tracking-wide text-white sm:text-base">MT
                                LANGTANG EXPEDITION 2023</span>
                        </a>
                    </article>
                    <!-- PHOTO 04 - LONG CARD -->
                    {{-- <article data-gallery-album="manaslu-expedition"
                        class="gallery-item gallery-media-item group relative h-[232px] overflow-hidden rounded-[8px] bg-slate-100 shadow-sm ring-1 ring-slate-200/70 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl lg:col-start-1 lg:row-start-2 lg:row-span-2 lg:h-[474px]"
                        data-gallery-type="photos" data-gallery-category="expedition" data-gallery-date="2026-01-12"
                        data-gallery-title="MT MANASLU EXPEDITION 2023"
                        data-gallery-image="assets/img/gallery/gallery-01.webp" data-gallery-year="2023"> --}}
                    <article data-gallery-album="manaslu-expedition" data-gallery-item data-gallery-group="past-gallery"
                        class="gallery-item gallery-media-item group relative h-[232px] overflow-hidden rounded-[8px] bg-slate-100 shadow-sm ring-1 ring-slate-200/70 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl lg:col-start-1 lg:row-start-2 lg:row-span-2 lg:h-[474px]"
                        data-gallery-type="photos" data-gallery-category="expedition" data-gallery-date="2026-01-12"
                        data-gallery-title="MT MANASLU EXPEDITION 2023"
                        data-gallery-image="assets/img/gallery/gallery-01.webp" data-gallery-year="2023">
                        <a  class="absolute inset-0 h-full w-full cursor-pointer text-left"
                            aria-label="View Mt Everest Expedition 2023">
                            <img src="assets/img/gallery/gallery-01.webp" alt="Mount Manaslu expedition 2023"
                                width="900" height="630" loading="lazy" decoding="async"
                                class="h-full w-full object-cover transition duration-700 ease-out group-hover:scale-[1.05]">
                            <span class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/15 to-transparent"
                                aria-hidden="true"></span>
                            <span
                                class="absolute bottom-4 left-4 right-4 text-sm font-semibold uppercase leading-tight tracking-wide text-white sm:text-base">MT
                                MANASLU EXPEDITION 2023</span>
                        </a>
                    </article>
                    <!-- PHOTO 05 -->
                    {{-- <article data-gallery-album="annapurna-2023"
                        class="gallery-item gallery-media-item group relative h-[232px] overflow-hidden rounded-[8px] bg-slate-100 shadow-sm ring-1 ring-slate-200/70 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl lg:col-start-2 lg:row-start-2"
                        data-gallery-type="photos" data-gallery-category="expedition" data-gallery-date="2026-01-11"
                        data-gallery-title="MT EVEREST EXPEDITION 2023"
                        data-gallery-image="assets/img/gallery/gallery-01.webp" data-gallery-year="2023"> --}}
                    <article data-gallery-album="annapurna-2023" data-gallery-item data-gallery-group="past-gallery"
                        class="gallery-item gallery-media-item group relative h-[232px] overflow-hidden rounded-[8px] bg-slate-100 shadow-sm ring-1 ring-slate-200/70 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl lg:col-start-2 lg:row-start-2"
                        data-gallery-type="photos" data-gallery-category="expedition" data-gallery-date="2026-01-11"
                        data-gallery-title="MT EVEREST EXPEDITION 2023"
                        data-gallery-image="assets/img/gallery/gallery-01.webp" data-gallery-year="2023">
                        <a  class="absolute inset-0 h-full w-full cursor-pointer text-left"
                            aria-label="View Mt Everest Expedition 2023">
                            <img src="assets/img/gallery/gallery-01.webp" alt="Everest expedition landscape"
                                width="900" height="630" loading="lazy" decoding="async"
                                class="h-full w-full object-cover transition duration-700 ease-out group-hover:scale-[1.05]">
                            <span class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/15 to-transparent"
                                aria-hidden="true"></span>
                            <span
                                class="absolute bottom-4 left-4 right-4 text-sm font-semibold uppercase leading-tight tracking-wide text-white sm:text-base">MT
                                EVEREST EXPEDITION 2023</span>
                        </a>
                    </article>
                    <!-- PHOTO 06 -->
                    {{-- <article data-gallery-album="everest-2023"
                        class="gallery-item gallery-media-item group relative h-[232px] overflow-hidden rounded-[8px] bg-slate-100 shadow-sm ring-1 ring-slate-200/70 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl lg:col-start-3 lg:row-start-2"
                        data-gallery-type="photos" data-gallery-category="expedition" data-gallery-date="2026-01-10"
                        data-gallery-title="MT EVEREST EXPEDITION 2023"
                        data-gallery-image="assets/img/gallery/gallery-01.webp" data-gallery-year="2023"> --}}
                    <article data-gallery-album="everest-2023" data-gallery-item data-gallery-group="past-gallery"
                        class="gallery-item gallery-media-item group relative h-[232px] overflow-hidden rounded-[8px] bg-slate-100 shadow-sm ring-1 ring-slate-200/70 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl lg:col-start-3 lg:row-start-2"
                        data-gallery-type="photos" data-gallery-category="expedition" data-gallery-date="2026-01-10"
                        data-gallery-title="MT EVEREST EXPEDITION 2023"
                        data-gallery-image="assets/img/gallery/gallery-01.webp" data-gallery-year="2023">
                        <a  class="absolute inset-0 h-full w-full cursor-pointer text-left"
                            aria-label="View Mt Everest Expedition 2023">
                            <img src="assets/img/gallery/gallery-01.webp" alt="Everest expedition landscape"
                                width="900" height="630" loading="lazy" decoding="async"
                                class="h-full w-full object-cover transition duration-700 ease-out group-hover:scale-[1.05]">
                            <span class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/15 to-transparent"
                                aria-hidden="true"></span>
                            <span
                                class="absolute bottom-4 left-4 right-4 text-sm font-semibold uppercase leading-tight tracking-wide text-white sm:text-base">MT
                                EVEREST EXPEDITION 2023</span>
                        </a>
                    </article>
                    <!-- PHOTO 07 -->
                    {{-- <article data-gallery-album="everest-2023"
                        class="gallery-item gallery-media-item group relative h-[232px] overflow-hidden rounded-[8px] bg-slate-100 shadow-sm ring-1 ring-slate-200/70 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl lg:col-start-2 lg:row-start-3"
                        data-gallery-type="photos" data-gallery-category="expedition" data-gallery-date="2026-01-09"
                        data-gallery-title="MT MANASLU EXPEDITION 2023"
                        data-gallery-image="assets/img/gallery/gallery-01.webp" data-gallery-year="2023"> --}}
                    <article data-gallery-album="everest-2023" data-gallery-item data-gallery-group="past-gallery"
                        class="gallery-item gallery-media-item group relative h-[232px] overflow-hidden rounded-[8px] bg-slate-100 shadow-sm ring-1 ring-slate-200/70 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl lg:col-start-2 lg:row-start-3"
                        data-gallery-type="photos" data-gallery-category="expedition" data-gallery-date="2026-01-09"
                        data-gallery-title="MT MANASLU EXPEDITION 2023"
                        data-gallery-image="assets/img/gallery/gallery-01.webp" data-gallery-year="2023">
                        <a  class="absolute inset-0 h-full w-full cursor-pointer text-left"
                            aria-label="View Mt Everest Expedition 2023">
                            <img src="assets/img/gallery/gallery-01.webp" alt="Manaslu expedition 2023" width="900"
                                height="630" loading="lazy" decoding="async"
                                class="h-full w-full object-cover transition duration-700 ease-out group-hover:scale-[1.05]">
                            <span class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/15 to-transparent"
                                aria-hidden="true"></span>
                            <span
                                class="absolute bottom-4 left-4 right-4 text-sm font-semibold uppercase leading-tight tracking-wide text-white sm:text-base">MT
                                MANASLU EXPEDITION 2023</span>
                        </a>
                    </article>
                    <!-- PHOTO 08 -->
                    {{-- <article data-gallery-album="everest-2023"
                        class="gallery-item gallery-media-item group relative h-[232px] overflow-hidden rounded-[8px] bg-slate-100 shadow-sm ring-1 ring-slate-200/70 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl lg:col-start-3 lg:row-start-3"
                        data-gallery-type="photos" data-gallery-category="expedition" data-gallery-date="2026-01-08"
                        data-gallery-title="MT MANASLU EXPEDITION 2023"
                        data-gallery-image="assets/img/gallery/gallery-01.webp" data-gallery-year="2023"> --}}
                    <article data-gallery-album="everest-2023" data-gallery-item data-gallery-group="past-gallery"
                        class="gallery-item gallery-media-item group relative h-[232px] overflow-hidden rounded-[8px] bg-slate-100 shadow-sm ring-1 ring-slate-200/70 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl lg:col-start-3 lg:row-start-3"
                        data-gallery-type="photos" data-gallery-category="expedition" data-gallery-date="2026-01-08"
                        data-gallery-title="MT MANASLU EXPEDITION 2023"
                        data-gallery-image="assets/img/gallery/gallery-01.webp" data-gallery-year="2023">
                        <a  class="absolute inset-0 h-full w-full cursor-pointer text-left"
                            aria-label="View Mt Everest Expedition 2023">
                            <img src="assets/img/gallery/gallery-01.webp" alt="Manaslu expedition flags" width="900"
                                height="630" loading="lazy" decoding="async"
                                class="h-full w-full object-cover transition duration-700 ease-out group-hover:scale-[1.05]">
                            <span class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/15 to-transparent"
                                aria-hidden="true"></span>
                            <span
                                class="absolute bottom-4 left-4 right-4 text-sm font-semibold uppercase leading-tight tracking-wide text-white sm:text-base">MT
                                MANASLU EXPEDITION 2023</span>
                        </a>
                    </article>
                    <!-- PHOTO 09 -->
                    {{-- <article data-gallery-album="everest-2023"
                        class="gallery-item gallery-media-item group relative h-[232px] overflow-hidden rounded-[8px] bg-slate-100 shadow-sm ring-1 ring-slate-200/70 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl lg:col-start-1 lg:row-start-4"
                        data-gallery-type="photos" data-gallery-category="trekking" data-gallery-date="2026-01-07"
                        data-gallery-title="TREKKING / CULTURAL TOUR"
                        data-gallery-image="assets/img/gallery/gallery-01.webp" data-gallery-year="2026"> --}}
                    <article data-gallery-album="everest-2023" data-gallery-item data-gallery-group="past-gallery"
                        class="gallery-item gallery-media-item group relative h-[232px] overflow-hidden rounded-[8px] bg-slate-100 shadow-sm ring-1 ring-slate-200/70 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl lg:col-start-1 lg:row-start-4"
                        data-gallery-type="photos" data-gallery-category="trekking" data-gallery-date="2026-01-07"
                        data-gallery-title="TREKKING / CULTURAL TOUR"
                        data-gallery-image="assets/img/gallery/gallery-01.webp" data-gallery-year="2026">
                        <a  class="absolute inset-0 h-full w-full cursor-pointer text-left"
                            aria-label="View Mt Everest Expedition 2023">
                            <img src="assets/img/gallery/gallery-01.webp" alt="Trekking and cultural tour" width="900"
                                height="630" loading="lazy" decoding="async"
                                class="h-full w-full object-cover transition duration-700 ease-out group-hover:scale-[1.05]">
                            <span class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/15 to-transparent"
                                aria-hidden="true"></span>
                            <span
                                class="absolute bottom-4 left-4 right-4 text-sm font-semibold uppercase leading-tight tracking-wide text-white sm:text-base">TREKKING
                                / CULTURAL TOUR</span>
                        </a>
                    </article>
                    <!-- PHOTO 10 -->
                    {{-- <article data-gallery-album="everest-2023"
                        class="gallery-item gallery-media-item group relative h-[232px] overflow-hidden rounded-[8px] bg-slate-100 shadow-sm ring-1 ring-slate-200/70 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl lg:col-start-2 lg:row-start-4"
                        data-gallery-type="photos" data-gallery-category="expedition" data-gallery-date="2026-01-06"
                        data-gallery-title="MT ANNAPURNA EXPEDITION 2023"
                        data-gallery-image="assets/img/gallery/gallery-01.webp" data-gallery-year="2023"> --}}
                    <article data-gallery-album="everest-2023" data-gallery-item data-gallery-group="past-gallery"
                        class="gallery-item gallery-media-item group relative h-[232px] overflow-hidden rounded-[8px] bg-slate-100 shadow-sm ring-1 ring-slate-200/70 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl lg:col-start-2 lg:row-start-4"
                        data-gallery-type="photos" data-gallery-category="expedition" data-gallery-date="2026-01-06"
                        data-gallery-title="MT ANNAPURNA EXPEDITION 2023"
                        data-gallery-image="assets/img/gallery/gallery-01.webp" data-gallery-year="2023">
                        <a  class="absolute inset-0 h-full w-full cursor-pointer text-left"
                            aria-label="View Mt Everest Expedition 2023">
                            <img src="assets/img/gallery/gallery-01.webp" alt="Annapurna expedition" width="900"
                                height="630" loading="lazy" decoding="async"
                                class="h-full w-full object-cover transition duration-700 ease-out group-hover:scale-[1.05]">
                            <span class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/15 to-transparent"
                                aria-hidden="true"></span>
                            <span
                                class="absolute bottom-4 left-4 right-4 text-sm font-semibold uppercase leading-tight tracking-wide text-white sm:text-base">MT
                                ANNAPURNA EXPEDITION 2023</span>
                        </a>
                    </article>
                    <!-- PHOTO 11 -->
                    {{-- <article data-gallery-album="everest-2023"
                        class="gallery-item gallery-media-item group relative h-[232px] overflow-hidden rounded-[8px] bg-slate-100 shadow-sm ring-1 ring-slate-200/70 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl lg:col-start-3 lg:row-start-4"
                        data-gallery-type="photos" data-gallery-category="expedition" data-gallery-date="2026-01-05"
                        data-gallery-title="MT EVEREST EXPEDITION 2024"
                        data-gallery-image="assets/img/gallery/gallery-01.webp" data-gallery-year="2024"> --}}
                    <article data-gallery-album="everest-2023" data-gallery-item data-gallery-group="past-gallery"
                        class="gallery-item gallery-media-item group relative h-[232px] overflow-hidden rounded-[8px] bg-slate-100 shadow-sm ring-1 ring-slate-200/70 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl lg:col-start-3 lg:row-start-4"
                        data-gallery-type="photos" data-gallery-category="expedition" data-gallery-date="2026-01-05"
                        data-gallery-title="MT EVEREST EXPEDITION 2024"
                        data-gallery-image="assets/img/gallery/gallery-01.webp" data-gallery-year="2024">
                        <a  class="absolute inset-0 h-full w-full cursor-pointer text-left"
                            aria-label="View Mt Everest Expedition 2023">
                            <img src="assets/img/gallery/gallery-01.webp" alt="Everest expedition 2024" width="900"
                                height="630" loading="lazy" decoding="async"
                                class="h-full w-full object-cover transition duration-700 ease-out group-hover:scale-[1.05]">
                            <span class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/15 to-transparent"
                                aria-hidden="true"></span>
                            <span
                                class="absolute bottom-4 left-4 right-4 text-sm font-semibold uppercase leading-tight tracking-wide text-white sm:text-base">MT
                                EVEREST EXPEDITION 2024</span>
                        </a>
                    </article>
                    <!-- VIDEO 01 -->
                    <article
                        class="gallery-item gallery-media-item group relative h-[232px] overflow-hidden rounded-[8px] bg-slate-100 shadow-sm ring-1 ring-slate-200/70 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl"
                        data-gallery-type="videos" data-gallery-category="expedition" data-gallery-date="2026-01-03"
                        data-gallery-title="MT EVEREST EXPEDITION 2026"
                        data-gallery-image="assets/img/gallery/gallery-01.webp"
                        data-gallery-video="http://localhost/satori-adventures/assets/vdo/demo.mp4"
                        data-gallery-year="2026">
                        <button type="button"
                            class="gallery-open absolute inset-0 h-full w-full cursor-pointer text-left"
                            aria-label="Watch Mt Everest Expedition 2026">
                            <img src="assets/img/gallery/gallery-01.webp" alt="Mt Everest Expedition 2026 video"
                                width="900" height="630" loading="lazy" decoding="async"
                                class="h-full w-full object-cover transition duration-700 ease-out group-hover:scale-[1.05]">
                            <span class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/20 to-transparent"
                                aria-hidden="true"></span>
                            <span
                                class="absolute left-1/2 top-1/2 flex h-14 w-14 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full bg-white text-[var(--primary-dark)] shadow-2xl transition duration-300 group-hover:scale-110 sm:h-16 sm:w-16"
                                aria-hidden="true">
                                <i class="fa-solid fa-play ml-1 text-[14px] sm:text-[16px]"></i>
                            </span>
                            <span
                                class="absolute bottom-4 left-4 right-4 text-sm font-semibold uppercase leading-tight tracking-wide text-white sm:text-base">MT
                                EVEREST EXPEDITION 2026</span>
                        </button>
                    </article>
                    <!-- VIDEO 02 -->
                    <article
                        class="gallery-item gallery-media-item group relative h-[232px] overflow-hidden rounded-[8px] bg-slate-100 shadow-sm ring-1 ring-slate-200/70 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl"
                        data-gallery-type="videos" data-gallery-category="trekking" data-gallery-date="2026-01-02"
                        data-gallery-title="EVEREST BASE CAMP TREKKING"
                        data-gallery-image="assets/img/gallery/gallery-01.webp" data-gallery-video="./assets/vdo/demo.mp4"
                        data-gallery-year="2026">
                        <button type="button"
                            class="gallery-open absolute inset-0 h-full w-full cursor-pointer text-left"
                            aria-label="Watch Everest Base Camp Trekking">
                            <img src="assets/img/gallery/gallery-01.webp" alt="Everest Base Camp Trekking video"
                                width="900" height="630" loading="lazy" decoding="async"
                                class="h-full w-full object-cover transition duration-700 ease-out group-hover:scale-[1.05]">
                            <span class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/20 to-transparent"
                                aria-hidden="true"></span>
                            <span
                                class="absolute left-1/2 top-1/2 flex h-14 w-14 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full bg-white text-[var(--primary-dark)] shadow-2xl transition duration-300 group-hover:scale-110 sm:h-16 sm:w-16"
                                aria-hidden="true">
                                <i class="fa-solid fa-play ml-1 text-[14px] sm:text-[16px]"></i>
                            </span>
                            <span
                                class="absolute bottom-4 left-4 right-4 text-sm font-semibold uppercase leading-tight tracking-wide text-white sm:text-base">EVEREST
                                BASE CAMP TREKKING</span>
                        </button>
                    </article>
                    <!-- VIDEO 03 -->
                    <article
                        class="gallery-item gallery-media-item group relative h-[232px] overflow-hidden rounded-[8px] bg-slate-100 shadow-sm ring-1 ring-slate-200/70 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl"
                        data-gallery-type="videos" data-gallery-category="trekking" data-gallery-date="2026-01-01"
                        data-gallery-title="LANGTANG EXPEDITION" data-gallery-image="assets/img/gallery/gallery-01.webp"
                        data-gallery-video="./assets/vdo/demo.mp4" data-gallery-year="2026">
                        <button type="button"
                            class="gallery-open absolute inset-0 h-full w-full cursor-pointer text-left"
                            aria-label="Watch Langtang Expedition">
                            <img src="assets/img/gallery/gallery-01.webp" alt="Langtang Expedition video" width="900"
                                height="630" loading="lazy" decoding="async"
                                class="h-full w-full object-cover transition duration-700 ease-out group-hover:scale-[1.05]">
                            <span class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/20 to-transparent"
                                aria-hidden="true"></span>
                            <span
                                class="absolute left-1/2 top-1/2 flex h-14 w-14 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full bg-white text-[var(--primary-dark)] shadow-2xl transition duration-300 group-hover:scale-110 sm:h-16 sm:w-16"
                                aria-hidden="true">
                                <i class="fa-solid fa-play ml-1 text-[14px] sm:text-[16px]"></i>
                            </span>
                            <span
                                class="absolute bottom-4 left-4 right-4 text-sm font-semibold uppercase leading-tight tracking-wide text-white sm:text-base">LANGTANG
                                EXPEDITION</span>
                        </button>
                    </article>
                    <!-- VIDEO 04 -->
                    <article
                        class="gallery-item gallery-media-item group relative h-[232px] overflow-hidden rounded-[8px] bg-slate-100 shadow-sm ring-1 ring-slate-200/70 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl"
                        data-gallery-type="videos" data-gallery-category="peak-climbing" data-gallery-date="2025-12-28"
                        data-gallery-title="PEAK CLIMBING NEPAL" data-gallery-image="assets/img/gallery/gallery-01.webp"
                        data-gallery-video="./assets/vdo/demo.mp4" data-gallery-year="2025">
                        <button type="button"
                            class="gallery-open absolute inset-0 h-full w-full cursor-pointer text-left"
                            aria-label="Watch Peak Climbing Nepal">
                            <img src="assets/img/gallery/gallery-01.webp" alt="Peak climbing Nepal video" width="900"
                                height="630" loading="lazy" decoding="async"
                                class="h-full w-full object-cover transition duration-700 ease-out group-hover:scale-[1.05]">
                            <span class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/20 to-transparent"
                                aria-hidden="true"></span>
                            <span
                                class="absolute left-1/2 top-1/2 flex h-14 w-14 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full bg-white text-[var(--primary-dark)] shadow-2xl transition duration-300 group-hover:scale-110 sm:h-16 sm:w-16"
                                aria-hidden="true">
                                <i class="fa-solid fa-play ml-1 text-[14px] sm:text-[16px]"></i>
                            </span>
                            <span
                                class="absolute bottom-4 left-4 right-4 text-sm font-semibold uppercase leading-tight tracking-wide text-white sm:text-base">PEAK
                                CLIMBING NEPAL</span>
                        </button>
                    </article>
                    <!-- VIDEO 05 -->
                    <article
                        class="gallery-item gallery-media-item group relative h-[232px] overflow-hidden rounded-[8px] bg-slate-100 shadow-sm ring-1 ring-slate-200/70 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl"
                        data-gallery-type="videos" data-gallery-category="expedition" data-gallery-date="2025-12-25"
                        data-gallery-title="MANASLU EXPEDITION" data-gallery-image="assets/img/gallery/gallery-01.webp"
                        data-gallery-video="./assets/vdo/demo.mp4" data-gallery-year="2025">
                        <button type="button"
                            class="gallery-open absolute inset-0 h-full w-full cursor-pointer text-left"
                            aria-label="Watch Manaslu Expedition">
                            <img src="assets/img/gallery/gallery-01.webp" alt="Manaslu expedition video" width="900"
                                height="630" loading="lazy" decoding="async"
                                class="h-full w-full object-cover transition duration-700 ease-out group-hover:scale-[1.05]">
                            <span class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/20 to-transparent"
                                aria-hidden="true"></span>
                            <span
                                class="absolute left-1/2 top-1/2 flex h-14 w-14 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full bg-white text-[var(--primary-dark)] shadow-2xl transition duration-300 group-hover:scale-110 sm:h-16 sm:w-16"
                                aria-hidden="true">
                                <i class="fa-solid fa-play ml-1 text-[14px] sm:text-[16px]"></i>
                            </span>
                            <span
                                class="absolute bottom-4 left-4 right-4 text-sm font-semibold uppercase leading-tight tracking-wide text-white sm:text-base">MANASLU
                                EXPEDITION</span>
                        </button>
                    </article>
                    <!-- VIDEO 06 -->
                    <article
                        class="gallery-item gallery-media-item group relative h-[232px] overflow-hidden rounded-[8px] bg-slate-100 shadow-sm ring-1 ring-slate-200/70 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl"
                        data-gallery-type="videos" data-gallery-category="trekking" data-gallery-date="2025-12-20"
                        data-gallery-title="CULTURAL TOUR NEPAL" data-gallery-image="assets/img/gallery/gallery-01.webp"
                        data-gallery-video="./assets/vdo/demo.mp4" data-gallery-year="2025">
                        <button type="button"
                            class="gallery-open absolute inset-0 h-full w-full cursor-pointer text-left"
                            aria-label="Watch Cultural Tour Nepal">
                            <img src="assets/img/gallery/gallery-01.webp" alt="Cultural tour Nepal video" width="900"
                                height="630" loading="lazy" decoding="async"
                                class="h-full w-full object-cover transition duration-700 ease-out group-hover:scale-[1.05]">
                            <span class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/20 to-transparent"
                                aria-hidden="true"></span>
                            <span
                                class="absolute left-1/2 top-1/2 flex h-14 w-14 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full bg-white text-[var(--primary-dark)] shadow-2xl transition duration-300 group-hover:scale-110 sm:h-16 sm:w-16"
                                aria-hidden="true">
                                <i class="fa-solid fa-play ml-1 text-[14px] sm:text-[16px]"></i>
                            </span>
                            <span
                                class="absolute bottom-4 left-4 right-4 text-sm font-semibold uppercase leading-tight tracking-wide text-white sm:text-base">CULTURAL
                                TOUR NEPAL</span>
                        </button>
                    </article>
                </div>
                <!-- EMPTY STATE -->
                <div id="gallery-empty"
                    class="mt-8 hidden rounded-xl border border-dashed border-slate-300 bg-slate-50 px-6 py-12 text-center">
                    <div
                        class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-white text-[var(--primary-dark)] shadow-sm">
                        <i class="fa-regular fa-image text-xl"></i>
                    </div>
                    <h2 class="mt-4 text-base font-black uppercase text-[var(--primary-dark)] sm:text-lg">No Gallery Items
                        Found</h2>
                    <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-slate-500">Try another category or search
                        term.</p>
                </div>
                <!-- PAST TRIPS -->
                <section id="past-trips-section"
                    class="mt-7 hidden overflow-hidden rounded-xl bg-[var(--primary-dark)] px-5 py-8 shadow-lg sm:px-7 sm:py-10 lg:px-10"
                    aria-labelledby="past-trips-title">
                    <!-- Header -->
                    <div class="mx-auto max-w-2xl text-center">
                        <h2 id="past-trips-title"
                            class="mt-3 text-3xl font-semibold uppercase tracking-tight text-white sm:text-2xl lg:text-[34px]">
                            PAST EXPEDITIONS</h2>
                        <p class="mx-auto mt-2 max-w-xl text-base leading-relaxed text-white sm:text-[17px]">Complete
                            expedition records from our earlier Himalayan journeys, with photographs and expedition
                            memories.</p>
                    </div>
                    <!-- Past Trip Grid -->
                    <div id="past-trips-grid" class="mt-7 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <?php
                    $pastTrips = [
                        ['image' => 'assets/img/gallery/gallery-01.webp', 'title' => 'HIMLUNG EXPEDITION AUTUMN 2022', 'date' => '2022-10-01'],
                        ['image' => 'assets/img/gallery/gallery-01.webp', 'title' => 'HIMLUNG EXPEDITION AUTUMN 2022', 'date' => '2022-09-28'],
                        ['image' => 'assets/img/gallery/gallery-01.webp', 'title' => 'HIMLUNG EXPEDITION AUTUMN 2022', 'date' => '2022-09-25'],
                        ['image' => 'assets/img/gallery/gallery-01.webp', 'title' => 'HIMLUNG EXPEDITION AUTUMN 2022', 'date' => '2022-09-22'],
                        ['image' => 'assets/img/gallery/gallery-01.webp', 'title' => 'HIMLUNG EXPEDITION AUTUMN 2022', 'date' => '2022-09-20'],
                        ['image' => 'assets/img/gallery/gallery-01.webp', 'title' => 'HIMLUNG EXPEDITION AUTUMN 2022', 'date' => '2022-09-18'],
                        ['image' => 'assets/img/gallery/gallery-01.webp', 'title' => 'HIMLUNG EXPEDITION AUTUMN 2022', 'date' => '2022-09-15'],
                        ['image' => 'assets/img/gallery/gallery-01.webp', 'title' => 'HIMLUNG EXPEDITION AUTUMN 2022', 'date' => '2022-09-12'],
                        ['image' => 'assets/img/gallery/gallery-01.webp', 'title' => 'HIMLUNG EXPEDITION AUTUMN 2022', 'date' => '2022-09-10'],
                    ];
                    foreach ($pastTrips as $trip):
                    ?>
                        <article
                            class="gallery-past-trip-item group overflow-hidden rounded-lg bg-white p-2 shadow-lg ring-1 ring-white/10 transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl"
                            data-gallery-type="past-trips" data-gallery-date="<?= htmlspecialchars($trip['date']) ?>"
                            data-gallery-title="<?= htmlspecialchars($trip['title']) ?>"
                            data-gallery-image="<?= htmlspecialchars($trip['image']) ?>">
                            <button type="button" class="gallery-past-trip-open block w-full text-left"
                                data-gallery-image="<?= htmlspecialchars($trip['image']) ?>"
                                data-gallery-title="<?= htmlspecialchars($trip['title']) ?>"
                                aria-label="View <?= htmlspecialchars($trip['title']) ?>">
                                <a href="past-trips.php">
                                    <div class="relative overflow-hidden bg-slate-100">
                                        <img src="<?= htmlspecialchars($trip['image']) ?>"
                                            alt="<?= htmlspecialchars($trip['title']) ?>" width="900" height="620"
                                            loading="lazy" decoding="async"
                                            class="h-[165px] w-full object-cover transition duration-700 group-hover:scale-[1.05]">
                                        <span
                                            class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent opacity-0 transition-opacity duration-300 group-hover:opacity-100"
                                            aria-hidden="true"></span>
                                    </div>
                                    <div class="flex min-h-[52px] items-center gap-2 bg-white px-4 py-3">
                                        <i class="fa-solid fa-arrow-right text-lg font-semibold text-[var(--primary-dark)]"
                                            aria-hidden="true"></i>
                                        <span
                                            class="text-lg font-normal uppercase leading-tight tracking-wide text-black sm:text-xl"><?= htmlspecialchars($trip['title']) ?></span>
                                    </div>
                                </a>
                            </button>
                        </article>
                        <?php endforeach; ?>
                    </div>
                </section>
                <!-- PAGINATION -->

            </div>
        </section>
        <!-- GALLERY video LIGHTBOX -->
        <div id="gallery-lightbox"
            class="fixed inset-0 z-[10000] hidden overflow-hidden bg-[#06111c]/85 opacity-0 backdrop-blur-sm transition-opacity duration-300"
            aria-hidden="true" role="dialog" aria-modal="true" aria-label="Gallery viewer">
            <button type="button" id="gallery-lightbox-close" aria-label="Close gallery viewer"
                class="absolute right-5 top-5 z-[10000] flex h-11 w-11 items-center justify-center rounded-full border border-white/10 bg-[#182630] text-white shadow-lg transition-all duration-300 hover:rotate-90 hover:bg-white hover:text-[#07131d] sm:right-7 sm:top-7 sm:h-12 sm:w-12">
                <i class="fa-solid fa-xmark text-lg" aria-hidden="true"></i>
            </button>
            <div id="gallery-lightbox-counter"
                class="absolute left-5 top-5 z-[10000] rounded-full border border-white/10 bg-[#182630] px-4 py-2 text-[11px] font-semibold uppercase tracking-[0.14em] text-white shadow-lg sm:left-7 sm:top-7 sm:px-5 sm:py-2.5 sm:text-xs">
                1 / 1</div>
            <div
                class="flex h-full w-full items-center justify-center px-3 pb-3 pt-16 sm:px-6 sm:pb-4 sm:pt-16 lg:px-8 lg:pb-5 lg:pt-16">
                <div class="flex h-full w-full max-w-[2400px] flex-col items-center justify-center">
                    <div class="relative flex min-h-0 w-full flex-1 items-center justify-center">
                        <button type="button" id="gallery-lightbox-prev" aria-label="Previous gallery item"
                            class="group absolute left-4 top-1/2 z-[80] flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-white/10 bg-[#182630] text-white shadow-lg transition-all duration-200 hover:bg-white hover:text-[#07131d] disabled:pointer-events-none disabled:opacity-30 sm:left-7 sm:h-12 sm:w-12 lg:left-10 lg:h-14 lg:w-14">
                            <i class="fa-solid fa-chevron-left text-xs sm:text-sm" aria-hidden="true"></i>
                        </button>
                        <div class="flex h-full w-full items-center justify-center px-4 sm:px-8 lg:px-16">
                            <!-- IMAGE -->
                            <img id="gallery-lightbox-image"
                                class="hidden max-h-[calc(100vh-70px)] max-w-[calc(100vw-100px)] object-contain shadow-[0_20px_60px_rgba(0,0,0,0.45)]"
                                src="" alt="">
                            <video id="gallery-lightbox-video"
                                class="hidden max-h-[80vh] max-w-[calc(100vw-10vh)] object-contain shadow-[0_20px_60px_rgba(0,0,0,0.45)]"
                                controls playsinline preload="metadata">
                            </video>
                        </div>
                        <button type="button" id="gallery-lightbox-next" aria-label="Next gallery item"
                            class="group absolute right-4 top-1/2 z-[80] flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-white/10 bg-[#182630] text-white shadow-lg transition-all duration-200 hover:bg-white hover:text-[#07131d] disabled:pointer-events-none disabled:opacity-30 sm:right-7 sm:h-12 sm:w-12 lg:right-10 lg:h-14 lg:w-14">
                            <i class="fa-solid fa-chevron-right text-xs sm:text-sm" aria-hidden="true"></i>
                        </button>
                    </div>
                    <div
                        class="mt-3 flex max-w-[90vw] shrink-0 items-center justify-center rounded-md border border-white/10 bg-[#182630] px-5 py-2.5 shadow-lg sm:mt-4 sm:px-7 sm:py-3">
                        <h2 id="gallery-lightbox-title"
                            class="text-center text-sm font-semibold uppercase tracking-[0.14em] text-white sm:text-base lg:text-[16px]">
                        </h2>
                    </div>
                </div>
            </div>
        </div>
        @include('themes.default.layouts.gallery_image_model')
    </main>


@stop
