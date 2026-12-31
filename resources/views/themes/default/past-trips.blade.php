@extends('themes.default.common.master')
@section('title', $data->title)
@section('meta_keyword', $data->meta_key)
@section('meta_description', $data->meta_description)
@section('thumbnail', url('uploads/banners/' . $data->banner))
@section('content')

    <main id="main-content" class="bg-white">
        {{-- Banner --}}
        {{-- Old banner (kept for quick rollback)
        <section class="relative h-[220px] sm:h-[260px] lg:h-[285px] overflow-hidden" aria-labelledby="about-page-title">
            <img src="{{ $data->banner ? asset('uploads/banners/' . $data->banner) : asset('theme-assets/about-banner.jpg') }}"
                alt="{{ $data->title }}" width="1920" height="600" fetchpriority="high" decoding="async"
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
                            {{ $data->title }}
                        </h1>
                        <p class="mt-2 text-white text-xs sm:text-sm md:text-[15px] lg:text-[17px] font-semibold capitalize tracking-wide leading-snug break-words"
                            style="color:white !important;">{{ $data->sub_title }} </p>
                    </div>
                    <!-- Breadcrumb -->
                    <nav aria-label="Breadcrumb"
                        class="flex shrink-0 items-center gap-2 bg-[var(--text-primary)] text-sm md:text-[16px] lg:text-[17px] capitalize font-medium text-white backdrop-blur-sm px-3 sm:px-4 py-2 rounded-md whitespace-nowrap max-w-fit overflow-hidden">
                        <a href="{{ url('/') }}" class="transition-colors hover:text-white/80 shrink-0">
                            Home
                        </a>
                        <span class="shrink-0">/</span>
                        <span class="hover:text-white/80 truncate">
                            {{ $data->title }}
                        </span>
                    </nav>
                </div>
            </div>
        </section>
        --}}
        {{-- New responsive banner (uncropped on mobile, identical overlay on sm+/desktop) --}}
        <section class="relative bg-[#071c2d] sm:bg-transparent sm:h-[260px] lg:h-[285px] overflow-hidden" aria-labelledby="about-page-title">
            <img src="{{ $data->banner ? asset('uploads/banners/' . $data->banner) : asset('theme-assets/about-banner.jpg') }}"
                alt="{{ $data->title }}" width="1920" height="600" fetchpriority="high" decoding="async"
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
                            {{ $data->title }}
                        </h1>
                        <p class="mt-2 text-white text-xs sm:text-sm md:text-[15px] lg:text-[17px] font-semibold capitalize tracking-wide leading-snug break-words"
                            style="color:white !important;">{{ $data->sub_title }} </p>
                    </div>
                    <!-- Breadcrumb -->
                    <nav aria-label="Breadcrumb"
                        class="flex shrink-0 items-center gap-2 bg-[var(--text-primary)] text-sm md:text-[16px] lg:text-[17px] capitalize font-medium text-white backdrop-blur-sm px-3 sm:px-4 py-2 rounded-md whitespace-nowrap max-w-fit overflow-hidden">
                        <a href="{{ url('/') }}" class="transition-colors hover:text-white/80 shrink-0">
                            Home
                        </a>
                        <span class="shrink-0">/</span>
                        <span class="hover:text-white/80 truncate">
                            {{ $data->title }}
                        </span>
                    </nav>
                </div>
            </div>
        </section>

        <!-- EXPEDITION CONTENT -->
        <section class="bg-white py-7 sm:py-9 lg:py-11" aria-label="Himlung Expedition information">
            <div class="mx-auto max-w-8xl px-5 sm:px-8 lg:px-12 xl:px-16">
                <!-- TEAM MEMBERS -->
                @if ($pastImages->has('team'))
                    <section aria-labelledby="team-members-title">
                        <div class="mb-4 flex items-center gap-3 sm:mb-5">
                            <span class="h-8 w-2 shrink-0 bg-[var(--teal-brand)] sm:h-9" aria-hidden="true">
                            </span>
                            <h2 id="team-members-title"
                                class="pt-1 font-bold uppercase leading-none tracking-tight text-[var(--text-primary)] text-3xl sm:text-4xl lg:text-[39px]">
                                TEAM MEMBERS
                            </h2>
                        </div>
                        <div
                            class="grid grid-cols-2 gap-4 sm:grid-cols-3 sm:gap-5 lg:grid-cols-5 gap-8 sm:gap-10 lg:gap-12">
                            @foreach ($pastImages->get('team') as $row)
                                <article class="group">
                                    <a class="block" aria-label="View staff profile">
                                        <div
                                            class="relative w-full h-[240px] overflow-hidden rounded-[8px] bg-[#a9a9a9] border border-slate-200">
                                            <img src="{{ $row->image ? asset('uploads/pastimages/' . $row->image) : asset('theme-assets/about-banner') }}"
                                                alt="{{ $row->name }}" class="w-full h-full object-cover object-center"
                                                loading="lazy" decoding="async" height="275" />
                                        </div>
                                    </a>
                                    <div class="pt-3 text-center">
                                        <h3
                                            class="text-[var(--text-primary)] text-base sm:text-lg md:text-[24px] font-semibold uppercase leading-tight capitalize">
                                            {{ $row->name }}
                                        </h3>
                                        <p
                                            class="text-black text-[16px] sm:text-[17px] font-medium uppercase leading-tight capitalize">
                                            {{ $row->position }}
                                        </p>
                                        <span
                                            class="mt-2 text-normal text-[15px] sm:text-base text-black">{{ $row->country }}</span>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </section>
                @endif

                <!-- TRIP PHOTOS -->
                @if ($pastImages->has('tripimage'))
                    <section class="mt-7 sm:mt-9 lg:mt-10" aria-labelledby="trip-photos-title">
                        <div class="mb-4 flex items-center gap-3 sm:mb-5">
                            <span class="h-8 w-2 shrink-0 bg-[var(--teal-brand)] sm:h-9" aria-hidden="true">
                            </span>
                            <h2 id="trip-photos-title"
                                class="pt-1 font-bold uppercase leading-none tracking-tight text-[var(--text-primary)] text-3xl sm:text-4xl lg:text-[39px]">
                                TRIP PHOTOS
                            </h2>
                        </div>
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 lg:gap-5">
                            @foreach ($pastImages->get('tripimage') as $row)
                                <button type="button"
                                    class="gallery-card group relative cursor-pointer overflow-hidden rounded-[5px] bg-slate-100 shadow-sm ring-1 ring-slate-200"
                                    data-image="{{ $row->image ? asset('uploads/pastimages/' . $row->image) : asset('theme-assets/about-banner') }}"
                                    data-title="{{ $row->name }}" aria-label="View {{ $row->name }} image">
                                    <div class="relative h-[170px] overflow-hidden sm:h-[185px] md:h-[210px] lg:h-[232px]">
                                        <img src="{{ $row->image ? asset('uploads/pastimages/' . $row->image) : asset('theme-assets/about-banner') }}"
                                            alt="{{ $row->name }}" loading="lazy" decoding="async"
                                            class="h-[232px] w-full object-cover transition duration-700 group-hover:scale-105">
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-black/10 to-transparent"
                                            aria-hidden="true">
                                        </div>
                                        <div class="absolute inset-x-0 bottom-0 px-3 pb-4">
                                            <h3
                                                class="text-lg font-semibold uppercase leading-tight tracking-wide text-white sm:text-xl">
                                                {{ $row->name }}
                                            </h3>
                                        </div>
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    </section>
                @endif

                <!-- CERTIFICATES  -->
                @if ($pastImages->has('document'))
                    <section class="mt-7 sm:mt-9 lg:mt-10" aria-labelledby="certificate-title">
                        <div class="mb-4 flex items-center gap-3 sm:mb-5">
                            <span class="h-8 w-2 shrink-0 bg-[var(--teal-brand)] sm:h-9" aria-hidden="true">
                            </span>
                            <h2 id="certificate-title"
                                class="pt-1 font-bold uppercase leading-none tracking-tight text-[var(--text-primary)] text-3xl sm:text-4xl lg:text-[39px]">
                                CERTIFICATE
                            </h2>
                        </div>
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4 gap-8 sm:gap-10">
                            @foreach ($pastImages->get('document') as $row)
                                <article
                                    class="group overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm transition-all duration-300 hover:-translate-y-0.5 hover:shadow-lg">
                                    <button type="button"
                                        class="document-lightbox-trigger block w-full cursor-pointer text-left"
                                        data-index="{{ $loop->iteration }}"
                                        data-image="{{ $row->image ? asset('uploads/pastimages/' . $row->image) : asset('theme-assets/about-banner') }}"
                                        data-title="{{ $row->name }}" data-description="{{ $row->position }}"
                                        aria-label="View {{ $row->name }}">
                                        <div class="relative aspect-[1.25/1] overflow-hidden bg-[#edf2f5]">
                                            <img src="{{ $row->image ? asset('uploads/pastimages/' . $row->image) : asset('theme-assets/about-banner') }}"
                                                alt="{{ $row->name }}" width="700" height="560" loading="lazy"
                                                decoding="async"
                                                class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.025]">
                                            <span
                                                class="absolute right-3 top-3 flex h-8 w-8 items-center justify-center rounded-full bg-white/95 text-[var(--figma-navy)] opacity-0 shadow-sm transition-opacity duration-300 group-hover:opacity-100">
                                                <i class="fa-solid fa-expand text-xs" aria-hidden="true"></i>
                                            </span>
                                        </div>
                                    </button>
                                </article>
                            @endforeach
                        </div>
                    </section>
                @endif

            </div>
        </section>
    </main>
    <!-- Trip photo model -->
    <div id="tripPhotoModal"
        class="fixed inset-0 z-[99999] hidden items-center justify-center overflow-y-auto bg-black/80 px-3 py-6 backdrop-blur-sm sm:px-6 sm:py-8"
        aria-hidden="true">
        <div id="tripPhotoModalContent" class="relative my-auto w-full max-w-[1055px]">
            <!-- CLOSE BUTTON -->
            <button type="button" id="tripPhotoModalClose"
                class="absolute right-1 top-1 z-40 flex h-10 w-10 items-center justify-center rounded-full bg-[var(--figma-navy)] text-white shadow-xl transition-all duration-300 hover:rotate-90 hover:scale-105 hover:bg-[#0d2b49] sm:-right-10 sm:-top-12"
                aria-label="Close trip photo viewer">
                <i class="fa-solid fa-xmark text-xl" aria-hidden="true"></i>
            </button>
            <!-- PREVIOUS BUTTON -->
            <button type="button" id="tripPhotoModalPrev"
                class="absolute left-2 top-1/2 z-40 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-[var(--figma-navy)] text-white shadow-lg transition-all duration-200 hover:scale-105 hover:bg-[#0d2b49] sm:-left-11 sm:h-11 sm:w-11 sm:-translate-x-full"
                aria-label="Previous trip photo">
                <i class="fa-solid fa-chevron-left text-base sm:text-lg" aria-hidden="true"></i>
            </button>
            <!-- NEXT BUTTON -->
            <button type="button" id="tripPhotoModalNext"
                class="absolute right-2 top-1/2 z-40 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-[var(--figma-navy)] text-white shadow-lg transition-all duration-200 hover:scale-105 hover:bg-[#0d2b49] sm:-right-11 sm:h-11 sm:w-11 sm:translate-x-full"
                aria-label="Next trip photo">
                <i class="fa-solid fa-chevron-right text-base sm:text-lg" aria-hidden="true"></i>
            </button>
            <!-- IMAGE -->
            <div class="relative overflow-hidden rounded-lg bg-black shadow-2xl">
                <img id="tripPhotoModalImage" src="" alt=""
                    class="block max-h-[78vh] min-h-[220px] w-full object-contain sm:max-h-[80vh]">
                <!-- CAPTION -->
                <div class="absolute bottom-0 left-0 right-0 bg-black/65 px-4 py-2 sm:px-8 sm:py-3">
                    <h2 id="tripPhotoModalTitle"
                        class="break-words text-base font-semibold uppercase leading-tight text-white sm:text-xl">
                    </h2>
                </div>
            </div>
        </div>
    </div>

    <!-- DOCUMENT LIGHTBOX -->
    <div id="documentLightbox"
        class="fixed inset-0 z-[99999] hidden items-center justify-center overflow-y-auto bg-black/75 px-3 py-6 backdrop-blur-sm sm:px-6 sm:py-8"
        aria-hidden="true">
        <div class="relative my-auto w-full max-w-[1055px]">
            <!-- CLOSE BUTTON -->
            <button type="button" id="documentLightboxClose"
                class="fixed right-5 top-5 z-[100000] flex h-10 w-10 items-center justify-center rounded-full bg-[var(--figma-navy)] text-white shadow-xl transition-all duration-300 hover:rotate-90 hover:scale-105 hover:bg-[#0d2b49] sm:right-7 sm:top-7"
                aria-label="Close document viewer">
                <i class="fa-solid fa-xmark text-xl" aria-hidden="true"></i>
            </button>
            <!-- PREVIOUS BUTTON -->
            <button type="button" id="documentLightboxPrev"
                class="absolute left-2 top-1/2 z-40 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-[var(--figma-navy)] text-white shadow-lg transition-all duration-200 hover:scale-105 hover:bg-[#0d2b49] sm:-left-11 sm:h-11 sm:w-11 sm:-translate-x-full"
                aria-label="Previous document">
                <i class="fa-solid fa-chevron-left text-base sm:text-lg" aria-hidden="true"></i>
            </button>
            <!-- NEXT BUTTON -->
            <button type="button" id="documentLightboxNext"
                class="absolute right-2 top-1/2 z-40 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-[var(--figma-navy)] text-white shadow-lg transition-all duration-200 hover:scale-105 hover:bg-[#0d2b49] sm:-right-11 sm:h-11 sm:w-11 sm:translate-x-full"
                aria-label="Next document">
                <i class="fa-solid fa-chevron-right text-base sm:text-lg" aria-hidden="true"></i>
            </button>
            <!-- IMAGE CONTAINER -->
            <div id="documentLightboxContent" class="relative overflow-hidden rounded-lg bg-black shadow-2xl">
                <!-- IMAGE -->
                <img id="documentLightboxImage" src="" alt=""
                    class="block max-h-[78vh] min-h-[220px] w-full object-contain sm:max-h-[80vh]">
                <!-- BOTTOM CAPTION -->
                <div class="absolute bottom-0 left-0 right-0 z-10 bg-black/65 px-4 py-2 sm:px-12 sm:py-2">
                    <h2 id="documentLightboxTitle"
                        class="break-words text-base font-semibold uppercase leading-tight text-white sm:text-[22px]">
                    </h2>
                    <p id="documentLightboxDescription"
                        class="break-words text-sm leading-snug text-white sm:text-[17px]">
                    </p>
                </div>
            </div>
        </div>
    </div>

@stop
