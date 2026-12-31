@extends('themes.default.common.master')
@section('title', $data->post_type)
@section('meta_keyword', $data->meta_keyword)
@section('meta_description', $data->meta_description)
@section('thumbnail', $data->banner)
@section('content')

    <main id="main-content" class="satori-legal-page bg-white" aria-label="Satori Adventures {{ $data->post_type }}">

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

        <section class="bg-white py-8 sm:py-10 lg:py-11" aria-labelledby="company-documents-title">
            <div class="max-w-8xl mx-auto px-5 sm:px-8 lg:px-12 xl:px-16">
                <div
                    class="grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_300px] xl:grid-cols-[minmax(0,1fr)_321px] gap-8 lg:gap-10 xl:gap-12">
                    <div class="min-w-0">

                        <!-- DOCUMENT GRID -->
                        <div class="grid grid-cols-2 gap-3 sm:gap-10 xl:grid-cols-3">
                            @foreach ($posts as $row)
                                <article
                                    class="group overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm transition-all duration-300 hover:-translate-y-0.5 hover:shadow-lg">
                                    <button type="button"
                                        class="document-lightbox-trigger block w-full cursor-pointer text-left"
                                        data-index="{{ $row->uri }}"
                                        data-image="{{ $row->page_thumbnail ? asset('uploads/medium/' . $row->page_thumbnail) : asset('theme-assets/document-placeholder.webp') }}"
                                        alt="{{ $row->post_title }}" data-title="{{ $row->post_title }}"
                                        data-description="{{ $row->sub_title }}" aria-label="View {{ $row->post_title }}">
                                        <div class="relative aspect-[1/1] overflow-hidden bg-[#edf2f5] sm:aspect-[1.25/1]">
                                            <img src="{{ $row->page_thumbnail ? asset('uploads/medium/' . $row->page_thumbnail) : asset('theme-assets/document-placeholder.webp') }}"
                                                alt="{{ $row->post_title }}"
                                                alt="Satori Adventures {{ $row->post_title }}" width="700"
                                                height="560" loading="lazy" decoding="async"
                                                class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.025]">

                                            <span
                                                class="absolute right-2 top-2 flex h-7 w-7 items-center justify-center rounded-full bg-white/95 text-[var(--figma-navy)] opacity-0 shadow-sm transition-opacity duration-300 group-hover:opacity-100 sm:right-3 sm:top-3 sm:h-8 sm:w-8">
                                                <i class="fa-solid fa-expand text-[10px] sm:text-xs" aria-hidden="true"></i>
                                            </span>
                                        </div>

                                        <div
                                            class="bg-[#4397B6] px-2 py-2 text-center text-white transition-colors duration-300 group-hover:bg-[var(--teal-dark)] sm:px-3 sm:py-2.5">
                                            <span class="text-base font-medium tracking-wide sm:text-lg">
                                                {{ $row->post_title }}
                                            </span>
                                        </div>
                                    </button>
                                </article>
                            @endforeach
                        </div>
                        <!-- PAGINATION Here-->
                    </div>
                    <!-- RIGHT SIDEBAR -->
                    <aside
                        class="lg:self-start w-full overflow-hidden rounded-[10px] border border-slate-200 bg-[#E2E2E2] rounded-[10px]"
                        aria-labelledby="company-information-title">
                        <!-- Sidebar Heading -->
                        <div class="rounded-t-sm bg-[var(--header)] px-4 py-3">
                            <h2 id="company-information-title"
                                class="text-center text-lg sm:text-xl font-medium capitalize tracking-[0.08em] text-white">
                                COMPANY INFORMATION
                            </h2>
                        </div>
                        <!-- Sidebar Links -->
                        <nav aria-label="Company information" class="bg-[#E2E2E2]">
                            @foreach ($related as $row)
                                <a href="{{route('page.posttype_detail',$row->uri)}}"
                                    class="group flex items-center gap-4 border-b-2 border-slate-200 bg-white px-4 py-3 text-lg font-medium text-[var(--text-primary)] transition-all duration-200 hover:bg-[#f5f9fb] hover:text-[var(--teal-brand)] transition-colors">
                                    <i class="fa-solid fa-caret-right text-base text-[var(--figma-navy)]" aria-hidden="true">
                                    </i>
                                    {{ $row->post_type }}
                                </a>
                            @endforeach
                        </nav>
                    </aside>
                </div>
            </div>
        </section>
    </main>
    <div id="documentLightbox"
        class="fixed inset-0 z-[99999] hidden items-center justify-center bg-black/75 px-4 py-6 sm:px-6" aria-hidden="true">
        <div class="relative w-full max-w-[1055px]">
            <!-- CLOSE BUTTON -->
            <button type="button" id="documentLightboxClose"
                class="absolute right-[-10px] top-[-18px] z-30 flex h-12 w-12 items-center justify-center rounded-full bg-[var(--figma-navy)] text-white shadow-xl transition-all duration-300 hover:rotate-90 hover:scale-105 hover:bg-[#0d2b49] sm:right-[-40px] sm:top-[-48px]"
                aria-label="Close document viewer">
                <i class="fa-solid fa-xmark text-xl" aria-hidden="true"></i>
            </button>
            <!-- PREVIOUS BUTTON -->
            <button type="button" id="documentLightboxPrev"
                class="absolute left-[-18px] top-1/2 z-30 flex h-12 w-12 -translate-x-full -translate-y-1/2 items-center justify-center rounded-full bg-[var(--figma-navy)] text-white shadow-lg transition-all duration-200 hover:scale-105 hover:bg-[#0d2b49] sm:left-[-44px]"
                aria-label="Previous document">
                <i class="fa-solid fa-chevron-left text-lg" aria-hidden="true"></i>
            </button>
            <!-- NEXT BUTTON -->
            <button type="button" id="documentLightboxNext"
                class="absolute right-[-18px] top-1/2 z-30 flex h-12 w-12 translate-x-full -translate-y-1/2 items-center justify-center rounded-full bg-[var(--figma-navy)] text-white shadow-lg transition-all duration-200 hover:scale-105 hover:bg-[#0d2b49] sm:right-[-44px]"
                aria-label="Next document">
                <i class="fa-solid fa-chevron-right text-lg" aria-hidden="true"></i>
            </button>
            <!-- IMAGE CONTAINER -->
            <div id="documentLightboxContent"
                class="relative aspect-[1055/585] w-full overflow-hidden rounded-lg bg-black shadow-2xl">
                <!-- IMAGE -->
                <img id="documentLightboxImage" src="" alt=""
                    class="absolute inset-0 h-full w-full object-cover">
                <!-- BOTTOM CAPTION -->
                <div
                    class="absolute bottom-0 left-0 right-0 z-10 bg-black/65 px-4 py-1 sm:px-8 sm:py-1 md:px-10 md:py-1.5 lg:px-12 lg:py-2">
                    <h2 id="documentLightboxTitle"
                        class="text-[clamp(12px,2.1vw,22px)] font-semibold uppercase leading-tight text-white"></h2>
                    <p id="documentLightboxDescription" class="text-[clamp(10px,1.6vw,17px)] leading-snug text-white"></p>
                </div>
            </div>
        </div>
    </div>
    <script>
        (function() {
            const lightbox = document.getElementById('documentLightbox');
            const lightboxImage = document.getElementById('documentLightboxImage');
            const lightboxTitle = document.getElementById('documentLightboxTitle');
            const lightboxDescription = document.getElementById('documentLightboxDescription');
            const closeButton = document.getElementById('documentLightboxClose');
            const prevButton = document.getElementById('documentLightboxPrev');
            const nextButton = document.getElementById('documentLightboxNext');
            const triggers = Array.from(document.querySelectorAll('.document-lightbox-trigger'));
            let currentIndex = 0;

            if (!lightbox || !lightboxImage || !closeButton) {
                return;
            }

            function openLightbox(index) {
                const trigger = triggers[index];

                if (!trigger) {
                    return;
                }

                currentIndex = index;

                const image = trigger.dataset.image;
                const title = trigger.dataset.title || 'DOCUMENT';
                const description = trigger.dataset.description || '';

                lightboxImage.src = image;
                lightboxImage.alt = title;
                lightboxTitle.textContent = title;
                lightboxDescription.textContent = description;

                lightbox.classList.remove('hidden');
                lightbox.classList.add('flex');
                lightbox.setAttribute('aria-hidden', 'false');
                document.body.classList.add('overflow-hidden');
            }

            function closeLightbox() {
                lightbox.classList.add('hidden');
                lightbox.classList.remove('flex');
                lightbox.setAttribute('aria-hidden', 'true');
                lightboxImage.src = '';
                document.body.classList.remove('overflow-hidden');
            }

            function showPrevious() {
                if (triggers.length === 0) {
                    return;
                }

                currentIndex = (currentIndex - 1 + triggers.length) % triggers.length;
                openLightbox(currentIndex);
            }

            function showNext() {
                if (triggers.length === 0) {
                    return;
                }

                currentIndex = (currentIndex + 1) % triggers.length;
                openLightbox(currentIndex);
            }

            triggers.forEach(function(trigger, index) {
                trigger.addEventListener('click', function(event) {
                    event.preventDefault();
                    openLightbox(index);
                });
            });

            closeButton.addEventListener('click', closeLightbox);
            prevButton.addEventListener('click', showPrevious);
            nextButton.addEventListener('click', showNext);

            lightbox.addEventListener('click', function(event) {
                if (event.target === lightbox) {
                    closeLightbox();
                }
            });

            document.addEventListener('keydown', function(event) {
                if (lightbox.classList.contains('hidden')) {
                    return;
                }

                if (event.key === 'Escape') {
                    closeLightbox();
                } else if (event.key === 'ArrowLeft') {
                    showPrevious();
                } else if (event.key === 'ArrowRight') {
                    showNext();
                }
            });
        })();
    </script>

@endsection

@section('schema')
@endsection
