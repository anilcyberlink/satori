@extends('themes.default.common.master')
@section('title', $data->title)
@section('meta_keyword', $data->meta_key)
@section('meta_description', $data->meta_description)
@section('content')

    <main id="main-content" class="bg-white" aria-label="Nepal Travel and Adventure">
        <!-- 01. NEPAL HERO -->
        <section class="group relative h-[60vh] overflow-hidden sm:h-[70vh] lg:h-[80vh] no-print" aria-labelledby="package-title">
            <div class="swiper hero-image-swiper absolute inset-0 z-10 h-full w-full">
                <div class="swiper-wrapper h-full">
                    @forelse($data->multiBanners as $banner)
                        <div class="swiper-slide !h-full !w-full">
                            <img src="{{ asset('uploads/original/'.$banner->image) }}"
                                alt="{{ $data->title }}" width="1920" height="700" @if($loop->first) fetchpriority="high" @endif decoding="async"
                                class="h-full w-full object-cover object-center">
                        </div>
                    @empty
                        <div class="swiper-slide !h-full !w-full">
                            <img src="{{ asset('uploads/original/'.$data->banner) }}"
                                alt="{{ $data->title }}"
                                width="1920"
                                height="700"
                                fetchpriority="high"
                                decoding="async"
                                class="h-full w-full object-cover object-center">
                        </div>
                    @endforelse
                </div>
            </div>
            <button type="button"
                class="hero-swiper-prev pointer-events-auto absolute left-3 top-1/2 z-50 flex h-9 w-9 -translate-y-1/2 cursor-pointer select-none items-center justify-center rounded-full bg-[#061d30] text-white opacity-100 transition-opacity duration-200 hover:bg-[#061d30]/90 sm:left-5 sm:opacity-0 sm:group-hover:opacity-100 md:left-8 lg:left-16"
                aria-label="Previous image">
                <i class="fa-solid fa-caret-left pointer-events-none text-xl"></i>
            </button>
            <button type="button"
                class="hero-swiper-next pointer-events-auto absolute right-3 top-1/2 z-50 flex h-9 w-9 -translate-y-1/2 cursor-pointer select-none items-center justify-center rounded-full bg-[#061d30] text-white opacity-100 transition-opacity duration-200 hover:bg-[#061d30]/90 sm:right-5 sm:opacity-0 sm:group-hover:opacity-100 md:right-8 lg:right-16"
                aria-label="Next image">
                <i class="fa-solid fa-caret-right pointer-events-none text-xl"></i>
            </button>
            
            <div class="absolute inset-x-0 bottom-0 z-30 px-4 pb-4 sm:px-8 sm:pb-5 lg:px-12 lg:pb-6 xl:px-16">
                <div class="mx-auto max-w-8xl">
                    <div class="mb-3 flex justify-end lg:mb-4">
                        <nav aria-label="Breadcrumb" class="w-fit max-w-full">
                            <ol
                                class="flex w-fit max-w-full shrink-0 items-center gap-2 overflow-hidden rounded-md bg-[var(--text-primary)] px-3 py-2 text-sm font-medium capitalize whitespace-nowrap text-white backdrop-blur-sm md:px-4 md:text-[16px] lg:text-[17px]">
                                <li class="shrink-0">
                                    <a href="{{ url('/') }}" class="transition-colors hover:text-[#39b8e8]">
                                        Home
                                    </a>
                                </li>
                                <li aria-hidden="true" class="shrink-0 text-white/50">
                                    /
                                </li>
                                <li class="min-w-0 truncate">
                                    <a class="transition-colors hover:text-[#39b8e8]">
                                        Destination
                                    </a>
                                </li>
                                <li aria-hidden="true" class="shrink-0 text-white/50">
                                    /
                                </li>
                                <li class="min-w-0 truncate text-white" aria-current="page">
                                    {{ $data->title }} 
                                </li>
                            </ol>
                        </nav>
                    </div>
                    <div class="relative z-20 w-full">
                        <div
                            class="relative w-full overflow-visible border border-white/60 bg-white/[0.84] p-0 md:px-6 md:py-4 shadow-[0_8px_30px_rgba(6,29,48,0.12)] backdrop-blur-[2px]">
                            <div class="flex flex-col items-stretch justify-between gap-0 md:flex-row md:items-center md:gap-6">
                                <div
                                    class="lg:border-l-8 lg:border-[var(--teal-brand)] p-4 sm:p-5 md:p-0 md:px-4 md:pr-[245px]">
                                    <div class="w-full">
                                        <h1 id="package-title"
                                            class="min-w-0 text-[27px] font-semibold uppercase leading-[1.05] tracking-tight text-[#087da9] sm:text-[34px] lg:text-[40px]">
                                            {{ $data->title }}
                                        </h1>
                                    </div>

                                    <div class="mt-1 sm:mt-1.5">
                                        <p class="max-w-5xl text-xs font-medium leading-relaxed text-black sm:text-sm md:text-[17px]">
                                            {{ $data->brief }}
                                        </p>
                                    </div>
                                </div>

                                <a class="hero-explore-btn shrink-0 md:w-auto justify-center md:justify-start md:absolute md:right-[-0px] md:top-1/2 md:-translate-y-1/2"
                                    aria-label="Explore {{ $data->title }}">
                                    <span class="hero-explore-icon" aria-hidden="true">
                                        <i class="fa-solid fa-chevron-right"></i>
                                    </span>
                                    <span>VIEW DETAILS</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <!-- 02. NEPAL OVERVIEW -->
        <section class="relative bg-white overflow-hidden" aria-labelledby="nepal-overview-title">
            <div class="tour-nepal-flags-nepal-page"></div>
            <div class="max-w-8xl mx-auto px-5 sm:px-8 lg:px-12 xl:px-16 py-20 sm:py-24 lg:py-28">
                <div
                    class="grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_320px] xl:grid-cols-[minmax(0,1fr)_350px] gap-10 lg:gap-14 items-start">
                    <!-- LEFT: OVERVIEW -->
                    <article>
                        <!-- Heading -->
                        <div class="flex items-start gap-3 mb-5">
                            <span class="h-10 w-2 shrink-0 bg-[var(--teal-brand)]" aria-hidden="true"></span>
                            <h2 id="nepal-overview-title"
                                class="pt-1 font-bold uppercase leading-none tracking-tight text-[var(--text-primary)] text-3xl sm:text-4xl lg:text-[39px]">
                                {{ $data->title }} OVERVIEW
                            </h2>
                        </div>
                        <div
                            class="max-w-5xl space-y-4 text-justify text-sm leading-5 text-black font-normal sm:text-base sm:leading-7 lg:text-lg">
                            <p>
                                {!! $data->content !!}
                            </p>
                        </div>
                    </article>

                    <!-- RIGHT: OTHER DESTINATIONS  -->
                    <aside class="w-full overflow-hidden rounded-[10px] border border-slate-200 bg-[#E2E2E2]"
                        aria-labelledby="other-destinations-title">
                        <!-- Header -->
                        <div class="rounded-t-sm bg-[var(--header)] px-4 py-3">
                            <h2 id="other-destinations-title"
                                class="text-center text-xl font-medium uppercase tracking-[0.08em] text-white">
                                OTHER DESTINATION
                            </h2>
                        </div>
                        <!-- Destination Links -->
                        <nav aria-label="Other destinations" class="bg-[#E2E2E2]">
                            @foreach ($related as $row)
                                <a href="{{ route('destination-list', $row->uri) }}" aria-current="page"
                                    class="group flex items-center justify-between border-b-2 border-slate-200 bg-white px-4 py-3 text-lg font-medium text-[var(--text-primary)] transition-all duration-200 hover:bg-[#f5f9fb] hover:text-[var(--teal-brand)]">
                                    <span class="flex items-center gap-2">
                                        <span
                                            class="flex h-4 w-4 items-center justify-center text-[var(--text-primary)] transition-all duration-200 group-hover:text-[var(--teal-brand)]">
                                            <i class="fa-solid fa-caret-right text-sm" aria-hidden="true"></i>
                                        </span>
                                        {{ $row->title }}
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
        <!-- 03. NEPAL ADVENTURE CATEGORIES -->
        <section class="relative bg-[#d7ebf3] py-14 sm:py-16 lg:py-20 overflow-hidden"
            aria-labelledby="nepal-adventures-title">
            <!-- Bottom decorative transition -->
            <div class="absolute -top-1 left-0 right-0 z-10 h-[10px] sm:h-[20px] lg:h-[30px] pointer-events-none"
                aria-hidden="true">
                <img src="{{ asset('theme-assets/img/background/decorative-design.webp') }}" alt="Decorative design"
                    class="absolute bottom-0 left-0 h-full w-full object-cover object-bottom">
            </div>
            <div class="max-w-8xl mx-auto px-5 sm:px-8 lg:px-12 xl:px-16 pt-6">
                <h2 id="nepal-adventures-title" class="sr-only">
                    {{ $data->title }} Adventure Activities and Tour Packages
                </h2>
                <!-- 4 COLUMN CARD GRID -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2 lg:gap-4">
                    <!-- CARD 01 — EXPEDITION  -->
                    @foreach ($types as $cat)
                        <a href="{{ route('activity-listpage',$cat->uri) }}" aria-label="Explore {{ $cat->title }} packages"
                            class="group block overflow-hidden rounded-[10px] border-2 border-[#d1d5db] bg-white p-2.5 shadow-sm transition-all duration-300 hover:shadow-lg">
                            <!-- Image -->
                            <div class="relative h-[300px] overflow-hidden rounded-[4px] sm:h-[310px] md:h-[320px]">
                                <img src="{{ $cat->thumbnail ? asset('uploads/thumbnails/'.$cat->thumbnail ) : asset('theme-assets/default.jpg') }}"
                                    alt="{{ $cat->title }}" width="900" height="560" loading="lazy"
                                    decoding="async"
                                    class="h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-105">
                                <!-- Popular Badge -->
                                <span
                                    class="absolute left-5 top-5 rounded-[7px] bg-white px-4 py-2 text-[13px] font-normal uppercase tracking-wide text-[var(--text-primary)] shadow-md">
                                    POPULAR
                                </span>
                            </div>
                            <!-- Card Content -->
                            <div class="px-1.5 pb-2.5 pt-3">
                                <!-- Title with Lines -->
                                <div class="flex items-center gap-2">
                                    <span class="w-[20px] shrink-0 h-px bg-[var(--primary)]"></span>
                                    <h3
                                        class="shrink-0 text-[22px] font-semibold uppercase leading-none tracking-tight text-[var(--primary)] sm:text-[23px]">
                                        {{ $cat->title }}
                                    </h3>
                                    <span class="h-px flex-1 bg-[var(--primary)]"></span>
                                </div>
                                <!-- Package Count -->
                                <div
                                    class="mt-2 flex items-center gap-2 text-[18px] font-semibold uppercase text-[var(--primary)] sm:text-[19px]">
                                    <span class="flex h-[20px] w-[20px] shrink-0 items-center justify-center">
                                        <i class="fa-solid fa-list translate-y-[-1px] text-[17px] leading-none"
                                            aria-hidden="true"></i>
                                    </span>
                                    <span class="leading-none">{{ $cat->trips_count }} PACKAGES</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
                {!! $types->links('themes.default.common.pagination') !!}
            </div>
        </section>
    </main>

@stop
@section('schema')
    <script type="application/ld+json">
        {
        "@@context": "https://schema.org",
        "@type": "TouristTrip",
        "name": "{{ $data->title }}",
        "description": "{{ strip_tags($data->content) }}",
        "url": "{{ url()->current() }}",
        "provider": {
            "@type": "TravelAgency",
            "name": "Satori"
        }
        }
    </script>
@endsection
