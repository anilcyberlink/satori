@extends('themes.default.common.master')
@section('title', $data->post_type)
@section('meta_keyword', $data->meta_keyword)
@section('meta_description', $data->meta_description)
@section('thumbnail', !empty($data->banner) ? asset('uploads/original/' . $data->banner) :
    asset('theme-assets/about-banner.jpg'))
@section('content')

    <main id="main-content" class="satori-gallery-page bg-white">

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

        <!-- GALLERY -->
        <section class="bg-white py-7 sm:py-9 lg:py-11" aria-label="Satori Adventures gallery">
            <div class="mx-auto max-w-8xl px-5 sm:px-8 lg:px-12 xl:px-16">
                <!-- MAIN TOOLBAR -->
                <div id="gallery-toolbar"
                    class="flex flex-col gap-5 border-b border-slate-300 pb-5 lg:flex-row lg:items-center lg:justify-between">

                    <!-- MAIN TABS -->
                    <div class="flex w-full items-center gap-2 overflow-x-auto pt-1.5 pb-2 scrollbar-hide lg:w-auto" role="tablist"
                        aria-label="Gallery type">
                        <!-- PHOTOS -->
                        <button type="button"
                            class="gallery-main-tab shrink-0 rounded-full bg-[var(--primary-dark)] px-5 py-2.5 text-sm font-semibold uppercase tracking-wide text-white shadow-sm transition-all duration-300 hover:-translate-y-0.5 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-[var(--teal-brand)]/30 sm:px-6 sm:py-3 sm:text-base"
                            data-gallery-type="photos" role="tab" aria-selected="true">PHOTOS</button>
                        <!-- VIDEOS -->
                        <button type="button"
                            class="gallery-main-tab shrink-0 rounded-full bg-[#e8f0f6] px-5 py-2.5 text-sm font-semibold uppercase tracking-wide text-[var(--primary-dark)] transition-all duration-300 hover:-translate-y-0.5 hover:shadow-sm focus:outline-none focus:ring-2 focus:ring-[var(--teal-brand)]/30 sm:px-6 sm:py-3 sm:text-base"
                            data-gallery-type="videos" role="tab" aria-selected="false">VIDEOS</button>
                    </div>
                </div>

                <!-- CATEGORY FILTERS -->
                <div id="gallery-category-bar"
                    class="mt-5 flex items-center justify-start gap-2 overflow-x-auto pt-1.5 pb-2 md:justify-center" role="tablist"
                    aria-label="Gallery category">
                    <button type="button"
                        class="gallery-category-filter shrink-0 rounded-full bg-[var(--primary-dark)] px-4 py-2 text-sm font-semibold uppercase tracking-wide text-white shadow-sm transition-all duration-300 hover:-translate-y-0.5 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-[var(--teal-brand)]/30 sm:px-5 sm:py-2.5 sm:text-base"
                        data-gallery-category="recent" aria-selected="true">Recent</button>
                    @foreach ($categories as $category)
                        <button type="button"
                            class="gallery-category-filter shrink-0 rounded-full bg-[#e8f0f6] px-4 py-2 text-sm font-semibold uppercase tracking-wide text-[var(--primary-dark)] transition-all duration-300 hover:-translate-y-0.5 hover:shadow-sm focus:outline-none focus:ring-2 focus:ring-[var(--teal-brand)]/30 sm:px-5 sm:py-2.5 sm:text-base"
                            data-gallery-category="{{ $category->uri }}"
                            aria-selected="false">{{ $category->title }}</button>
                    @endforeach
                </div>

                <!-- NORMAL PHOTO / VIDEO GRID -->
                <div id="gallery-grid"
                    class="mt-7 grid grid-cols-1 gap-[10px] sm:grid-cols-2 lg:grid-cols-3 lg:auto-rows-[232px]">
                    <!-- PHOTO 01 -->
                    @foreach ($images as $image)
                        <article data-gallery-item data-gallery-group="past-gallery"
                            class="gallery-item gallery-media-item group relative h-[232px] overflow-hidden rounded-lg bg-slate-100 shadow-sm ring-1 ring-slate-200/70 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl"
                            data-gallery-type="photos" data-gallery-category="{{ $image->category->uri ?? '' }}"
                            data-gallery-title="{{ $image->title }}"
                            data-gallery-image="{{ asset('uploads/images/' . $image->image) }}">
                            <a class="absolute inset-0 h-full w-full cursor-pointer text-left"
                                aria-label="View {{ $image->title }}">
                                <img src="{{ asset('uploads/images/' . $image->image) }}"
                                    alt="{{ $image->image_alt ?: $image->title }}" width="900" height="630"
                                    loading="lazy" decoding="async"
                                    class="h-full w-full object-cover transition duration-700 ease-out group-hover:scale-[1.05]">
                                <span class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/15 to-transparent"
                                    aria-hidden="true"></span>
                                <span
                                    class="absolute bottom-4 left-4 right-4 text-sm font-semibold uppercase leading-tight tracking-wide text-white sm:text-base">{{ $image->title }}</span>
                            </a>
                        </article>
                    @endforeach

                    <!-- VIDEO 01 -->
                    @foreach ($videos as $video)
                        <article data-gallery-item data-gallery-group="past-gallery"
                            class="gallery-item gallery-media-item group relative h-[232px] overflow-hidden rounded-lg bg-slate-100 shadow-sm ring-1 ring-slate-200/70 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl"
                            data-gallery-type="videos" data-gallery-category="{{ $video->category->uri ?? '' }}"
                            data-gallery-title="{{ $video->title }}"
                            data-gallery-image="{{ $video->image ? asset('uploads/images/' . $video->image) : '' }}"
                            data-gallery-video="https://www.youtube.com/embed/{{ $video->video_link }}?autoplay=1&rel=0&playsinline=1&enablejsapi=1">
                            <button type="button"
                                class="gallery-open absolute inset-0 h-full w-full cursor-pointer text-left"
                                aria-label="Watch {{ $video->title }}">
                                <img src="https://img.youtube.com/vi/{{ $video->video_link }}/hqdefault.jpg"
                                    alt="{{ $video->title }}" width="900" height="630" loading="lazy" decoding="async"
                                    class="h-full w-full object-cover transition duration-700 ease-out group-hover:scale-[1.05]">
                                <span class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/20 to-transparent"
                                    aria-hidden="true"></span>
                                <span
                                    class="absolute left-1/2 top-1/2 flex h-14 w-14 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full bg-white text-[var(--primary-dark)] shadow-2xl transition duration-300 group-hover:scale-110 sm:h-16 sm:w-16"
                                    aria-hidden="true">
                                    <i class="fa-solid fa-play ml-1 text-[14px] sm:text-[16px]"></i>
                                </span>
                                <span
                                    class="absolute bottom-4 left-4 right-4 text-sm font-semibold uppercase leading-tight tracking-wide text-white sm:text-base">{{ $video->title }}</span>
                            </button>
                        </article>
                    @endforeach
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

            </div>
        </section>

        <div id="globalGalleryModal" class="fixed inset-0 z-[99999] hidden items-center justify-center bg-[#06111c]/95 backdrop-blur-sm" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="globalGalleryTitle">
            <div id="globalGalleryContent"
                class="relative w-full h-full flex flex-col transform scale-95 opacity-0 transition-all duration-300">
                <!-- HEADER -->
                <div
                    class="flex-shrink-0 h-[74px] bg-[#0b263d] border-b border-white/10 flex items-center justify-between px-4 sm:px-6">
                    <!-- TITLE -->
                    <div class="min-w-0 pr-4">
                        <h2 id="globalGalleryTitle" class="text-white text-base sm:text-lg md:text-xl font-bold truncate">
                            Gallery
                        </h2>
                        <p id="globalGalleryCounter" class="text-white/60 text-xs sm:text-sm mt-0.5">
                            1 / 1
                        </p>
                    </div>
                    <!-- CLOSE -->
                    <button type="button" id="globalGalleryClose"
                        class="flex-shrink-0 w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-white/10 text-white flex items-center justify-center hover:bg-white hover:text-[#0b263d] transition-all duration-300 hover:rotate-90"
                        aria-label="Close gallery">
                        <i class="fa-solid fa-xmark text-base sm:text-lg"></i>
                    </button>
                </div>

                <!-- IMAGE AREA -->
                <div class="relative flex-1 min-h-0 flex items-center justify-center p-4 sm:p-8">
                    <button type="button" id="globalGalleryPrev"
                        class="absolute left-2 sm:left-6 md:left-10 z-20 w-9 h-9 sm:w-12 sm:h-12 rounded-full bg-white/10 hover:bg-white hover:text-[#0b263d] text-white backdrop-blur-md border border-white/20 flex items-center justify-center text-sm sm:text-base transition-all duration-200 disabled:opacity-30 disabled:cursor-not-allowed"
                        aria-label="Previous item">
                        <i class="fa-solid fa-chevron-left"></i>
                    </button>
                    <div class="w-full h-full flex items-center justify-center">
                        <img id="globalGalleryImage" src="" alt=""
                            class="hidden max-w-full max-h-full object-contain rounded-lg shadow-2xl select-none"
                            draggable="false">
                        <iframe id="globalGalleryVideo" class="hidden w-full max-w-5xl aspect-video rounded-lg shadow-2xl"
                            src="" title="YouTube video player" frameborder="0"
                            allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>
                    </div>
                    <button type="button" id="globalGalleryNext"
                        class="absolute right-2 sm:right-6 md:right-10 z-20 w-9 h-9 sm:w-12 sm:h-12 rounded-full bg-white/10 hover:bg-white hover:text-[#0b263d] text-white backdrop-blur-md border border-white/20 flex items-center justify-center text-sm sm:text-base transition-all duration-200 disabled:opacity-30 disabled:cursor-not-allowed"
                        aria-label="Next item">
                        <i class="fa-solid fa-chevron-right"></i>
                    </button>
                </div>

            </div>
        </div>
    </main>

@endsection

@section('schema')
@endsection
