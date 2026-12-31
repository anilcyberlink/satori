@extends('themes.default.common.master')
@section('title', $data->post_title)
@section('meta_keyword', $data->meta_keyword)
@section('meta_description', $data->meta_description)
@section('thumbnail', $data->page_thumbnail)
@section('content')

    <main id="main-content" class="satori-faq-page bg-white">

        {{-- Old banner (kept for quick rollback)
        <section class="relative h-[220px] sm:h-[260px] lg:h-[285px] overflow-hidden"
            aria-labelledby="{{ $data->post_title }}-page-title">
            <img src="{{ $data->page_banner ? asset('uploads/banners/' . $data->page_banner) : asset('theme-assets/about-banner.jpg') }}"
                alt="{{ $data->post_title }}" width="1920" height="600" fetchpriority="high" decoding="async"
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
                            {{ $data->post_title }}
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
                            {{ $post_type->post_type }}
                        </span>
                    </nav>
                </div>
            </div>
        </section>
        --}}
        {{-- New responsive banner (uncropped on mobile, identical overlay on sm+/desktop) --}}
        <section class="relative bg-[#071c2d] sm:bg-transparent sm:h-[260px] lg:h-[285px] overflow-hidden"
            aria-labelledby="{{ $data->post_title }}-page-title">
            <img src="{{ $data->page_banner ? asset('uploads/banners/' . $data->page_banner) : asset('theme-assets/about-banner.jpg') }}"
                alt="{{ $data->post_title }}" width="1920" height="600" fetchpriority="high" decoding="async"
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
                            {{ $data->post_title }}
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
                            {{ $post_type->post_type }}
                        </span>
                    </nav>
                </div>
            </div>
        </section>

        @if ($associated_posts->isNotEmpty())
            <section class="relative bg-white py-8 sm:py-10 lg:py-12" aria-labelledby="faq-content-title">
                <div class="mx-auto max-w-8xl px-5 sm:px-8 lg:px-12 xl:px-16">
                    <div
                        class="grid grid-cols-1 items-start gap-7 lg:grid-cols-[minmax(0,1fr)_320px] xl:grid-cols-[minmax(0,1fr)_350px] lg:gap-9">
                        <div class="min-w-0">
                            <!-- Section title -->
                            <div class="mb-6 flex items-center justify-between gap-3">
                                <h2 id="faq-content-title"
                                    class="text-[28px] font-semibold capitalize leading-none tracking-tight text-[var(--text-primary)] sm:text-3xl lg:text-[32px]">
                                    Trekking Related Question
                                </h2>
                                <button type="button" id="faq-toggle-all"
                                    class="inline-flex shrink-0 items-center gap-2 rounded-lg border border-[#c5e0eb] bg-[#f2f8fa] px-3 py-2 text-sm font-medium capitalize tracking-wide text-[var(--text-primary)] transition-all duration-200 hover:bg-[#d7ebf3] focus:outline-none focus:ring-2 focus:ring-[var(--teal-brand)]/30"
                                    aria-expanded="false" aria-controls="faq-accordion">
                                    <i class="fa-solid fa-angles-down text-xs" aria-hidden="true"></i>
                                    <span>Open All</span>
                                </button>
                            </div>
                            <div id="faq-accordion" class="mt-3 space-y-2">
                                @forelse($associated_posts as $index => $row)
                                    <article id="faq-{{ $loop->iteration }}-{{ $row->uri }}"
                                        class="faq-item overflow-hidden rounded-[7px] bg-[#d7ebf3] shadow-sm" data-faq-item>

                                        <button type="button"
                                            class="faq-question flex min-h-[50px] w-full items-center gap-3 px-4 py-3.5 text-left transition hover:bg-[#cde5ef] sm:px-5"
                                            aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                                            aria-controls="faq-answer-{{ $loop->iteration }}-{{ $row->uri }}">

                                            <span class="shrink-0 text-lg font-semibold">
                                                {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                            </span>

                                            <span
                                                class="min-w-0 flex-1 text-base font-medium capitalize sm:text-lg lg:text-xl">
                                                {{ $row->title }}
                                            </span>

                                            <span
                                                class="faq-icon flex h-7 w-7 shrink-0 items-center justify-center transition-transform duration-300 {{ $loop->first ? 'rotate-180' : '' }}">
                                                <i class="fa-solid fa-chevron-down text-xl"></i>
                                            </span>
                                        </button>

                                        <div id="faq-answer-{{ $loop->iteration }}-{{ $row->uri }}"
                                            class="faq-answer {{ $loop->first ? '' : 'hidden' }}">

                                            <div class="border-t border-white/70 px-4 pb-6 pt-4 sm:px-5">
                                                <div
                                                    class="rich-text text-justify text-sm leading-[1.8] text-black sm:text-base lg:text-[17px]">
                                                    {!! $row->content !!}
                                                </div>
                                            </div>

                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </div>
                        <!--RIGHT — ON THIS PAGE-->


                        <!-- LEFT: FAQ ON THIS PAGE -->
                        <aside
                            class="sticky top-6 hidden w-full overflow-hidden rounded-[10px] border border-slate-200 bg-[#E2E2E2] lg:mt-[64px] lg:block">
                            <!-- Header -->
                            <div class="flex items-center gap-3 rounded-t-sm bg-[var(--header)] px-5 py-3.5">
                                <div
                                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-[7px] bg-white/15 text-white">
                                    <i class="fa-solid fa-person-hiking text-lg" aria-hidden="true"></i>
                                </div>
                                <h2 id="faq-toc-title"
                                    class="text-lg sm:text-xl font-medium capitalize tracking-[0.08em] text-white">
                                    ON THIS PAGE
                                </h2>
                            </div>
                            <!-- Links -->
                            <nav aria-label="FAQ questions" class="bg-[#E2E2E2]">
                                @foreach ($associated_posts as $row)
                                    <a href="#faq-{{ $loop->iteration }}-{{ $row->uri }}"
                                        class="faq-toc-link group flex items-center justify-between border-b-2 border-slate-200 bg-[#F2F8FA] px-4 py-3 text-lg font-medium text-[var(--text-primary)] transition-all duration-200 hover:bg-white hover:text-[var(--teal-brand)]"
                                        data-faq-target="faq-{{ $loop->iteration }}-{{ $row->uri }}">

                                        <span class="flex items-center gap-2">
                                            <span
                                                class="faq-toc-icon flex h-4 w-4 shrink-0 items-center justify-center transition-all duration-200">
                                                <i class="fa-solid fa-caret-right text-sm"></i>
                                            </span>

                                            <span>{{ $row->title }}</span>
                                        </span>
                                    </a>
                                @endforeach
                            </nav>
                        </aside>

                    </div>
                </div>
            </section>
        @else
            <section class="bg-white py-8 sm:py-10 lg:py-12">
                <div class="mx-auto max-w-8xl px-5 sm:px-8 lg:px-12 xl:px-16">
                    <div class="rounded-lg bg-[#d7ebf3] px-5 py-10 text-center">
                        <i class="fa-regular fa-circle-question mb-3 text-3xl text-[var(--teal-brand)]"></i>
                        <h2 class="text-xl font-semibold text-[var(--text-primary)] sm:text-2xl">
                            Not Currently Available
                        </h2>
                        <p class="mt-2 text-sm text-slate-600 sm:text-base">
                            {{$data->post_title}} questions are currently unavailable.
                        </p>
                    </div>
                </div>
            </section>
        @endif

        <!-- RELATED FAQS -->
        <section id="related-faqs" class="relative overflow-hidden bg-[#d7ebf3] py-8 sm:py-10 lg:py-12"
            aria-labelledby="related-faqs-title">
            <div class="absolute -top-1 left-0 right-0 z-10 h-[10px] sm:h-[20px] lg:h-[30px] pointer-events-none"
                aria-hidden="true">
                <img src="{{ asset('theme-assets/img/background/decorative-design.webp') }}" alt="Decorative design"
                    class="absolute bottom-0 left-0 h-full w-full object-cover object-bottom">
            </div>
            <div class="mx-auto max-w-8xl px-5 sm:px-8 lg:px-12 xl:px-16">
                <!-- Header -->
                <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <div class="border-l-8 border-[var(--teal-brand)] pl-3 sm:pl-4">
                            <h2 id="related-faqs-title"
                                class="text-3xl font-bold capitalize leading-none tracking-tight text-[var(--text-primary)] sm:text-4xl lg:text-[39px]">
                                Related FAQS
                            </h2>
                            <p class="text-base font-normal text-black sm:text-[17px]">
                            </p>
                        </div>
                    </div>
                </div>
                <!-- RELATED FAQ CARDS -->
                <div id="related-faq-grid" class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 gap-7 lg:gap-8">
                    @foreach ($related as $row)
                        <article
                            class="related-faq-card group overflow-hidden rounded-lg bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl"
                            data-related-faq data-title="{{ $row->post_title }}" data-category="{{ $row->uri }}"
                            data-date="{{ $row->created_at->format('Y-m-d') }}">
                            <a href="{{ route('page.pagedetail', ['parentUri' => $post_type->uri, 'uri' => $row->uri]) }}"
                                class="block h-full" aria-label="Read {{ $row->post_title }}">
                                <!-- Image -->
                                <div class="relative h-[270px] overflow-hidden bg-slate-100">
                                    <img src="{{ $row->page_thumbnail ? asset('uploads/medium/' . $row->page_thumbnail) : asset('theme-assets/document-placeholder.webp') }}"
                                        alt="{{ $row->post_title }}" loading="lazy" decoding="async"
                                        class="h-full w-full object-cover opacity-90 transition duration-700 group-hover:scale-105">
                                    <div class="absolute inset-0 bg-white/30" aria-hidden="true"></div>
                                    <!-- Category -->
                                    @if ($row->sub_title)
                                        <span
                                            class="absolute left-3 top-3 rounded-full bg-[var(--text-primary)] px-2 py-1 text-[13px] font-semibold capitalize tracking-wide text-white">
                                            {{ $row->sub_title }}
                                        </span>
                                    @endif
                                </div>
                                <!-- Card footer -->
                                <div class="bg-white px-4 py-3.5">
                                    <div class="flex items-center gap-3 text-sm font-normal text-black sm:text-[15px]">
                                        <span class="flex items-center gap-1.5">
                                            <i class="fa-regular fa-calendar text-[var(--teal-brand)]"
                                                aria-hidden="true"></i>
                                            {{ $row->created_at->format('Y-m-d') }}
                                        </span>
                                        <span class="h-1 w-1 rounded-full bg-slate-300" aria-hidden="true"></span>
                                    </div>
                                    <h3
                                        class="mt-2 text-2xl font-semibold capitalize leading-tight tracking-wide text-[var(--teal-brand)] transition group-hover:text-[var(--figma-navy)] sm:text-[25px]">
                                        {{ $row->post_title }}
                                    </h3>
                                </div>
                            </a>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

    </main>

@endsection

@section('schema')

@endsection
