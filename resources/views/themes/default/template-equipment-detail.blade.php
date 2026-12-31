@extends('themes.default.common.master')
@section('title', $data->post_title)
@section('meta_keyword', $data->meta_keyword)
@section('meta_description', $data->meta_description)
@section('thumbnail', $data->page_thumbnail)
@section('content')
    <main id="main-content" class="satori-equipment-page satori-why-page bg-white" aria-label="Equipment Guide">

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
                        {{-- <p class="mt-2 text-white text-xs sm:text-sm md:text-[15px] lg:text-[17px] font-semibold capitalize tracking-wide leading-snug break-words"
                            style="color:white !important;">
                            {{ $data->associated_title }}
                        </p> --}}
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
                        {{-- <p class="mt-2 text-white text-xs sm:text-sm md:text-[15px] lg:text-[17px] font-semibold capitalize tracking-wide leading-snug break-words"
                            style="color:white !important;">
                            {{ $data->associated_title }}
                        </p> --}}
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

        <section class="py-10 sm:py-14 lg:py-16">
            <div class="max-w-8xl mx-auto px-5 sm:px-8 lg:px-12 xl:px-16">
                <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_320px] gap-8 lg:gap-10">
                    <main class="min-w-0">
                        <div class="overflow-hidden rounded-[10px] border border-slate-200 bg-white shadow-sm">
                            <div class="relative aspect-[16/8] overflow-hidden">
                                <img src="{{ $data->page_thumbnail ? asset('uploads/medium/' . $data->page_thumbnail) : asset('theme-assets/about-banner.jpg') }}"
                                    alt="{{ $data->post_title }}" class="h-full w-full object-cover">
                                <div
                                    class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/60 to-transparent p-5 sm:p-7">
                                    <span
                                        class="inline-flex items-center rounded-lg bg-[var(--text-primary)] px-3 py-1.5 text-[15px] font-normal uppercase tracking-wide text-white shadow-md">
                                        {{ $data->post_excerpt }}
                                    </span>
                                </div>
                            </div>
                            <div class="rich-text p-5 sm:p-7 text-base sm:text-lg text-justify leading-7 text-black">
                                {!! $data->post_content !!}

                            </div>
                        </div>
                        <!-- QUICK FACTS -->

                        <!-- ARTICLE CONTENT -->
                        <article class="mt-8 rounded-[10px] border border-slate-200 bg-white shadow-sm overflow-hidden">
                            <!-- ARTICLE INTRO -->
                            <div class="border-b border-slate-200 p-6 sm:p-8 lg:p-10">
                                @foreach ($associated_posts->take(1) as $index => $section)
                                    <div class="flex items-start gap-4">
                                        <div
                                            class="hidden sm:flex h-14 w-14 shrink-0 items-center justify-center rounded-lg bg-[var(--light-bg-2)] text-[var(--teal-brand)]">
                                            <i class="{{ $section->icon_class }}"></i>
                                        </div>
                                        <div>
                                            <span
                                                class="text-sm font-semibold uppercase tracking-[0.18em] text-[var(--teal-brand)]">
                                                {{ $section->title }}
                                            </span>
                                            <h2
                                                class="mt-1 text-xl sm:text-2xl font-black tracking-tight text-[var(--text-primary)]">
                                                {{ $section->title }}
                                            </h2>
                                            <div class="rich-text mt-2 text-base sm:text-lg text-justify leading-7 text-black/90">
                                                {!! $section->content !!}
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="p-4 sm:p-6 lg:p-8 space-y-8">
                                @foreach ($associated_posts->skip(1) as $index => $section)
                                    <section id="{{ $section->uri }}" class="scroll-mt-24">
                                        <div class="section-heading">
                                            <span class="section-icon">
                                                <i class="{{ $section->icon_class }}"></i>
                                            </span>
                                            <div>
                                                <span class="section-label">
                                                    Section {{ sprintf('%02d', $index + 1) }}
                                                </span>
                                                <h3 class="section-title">
                                                    {{ $section->title }}
                                                </h3>
                                            </div>
                                        </div>
                                        <div class="rich-text mt-5 flex flex-col gap-3">
                                            {!! $section->content !!}
                                        </div>
                                    </section>
                                @endforeach
                            </div>
                        </article>
                    </main>
                    <!-- RIGHT SIDEBAR -->
                    @if ($associated_posts && $associated_posts->count() > 0)
                        <aside class="lg:sticky lg:top-24 lg:self-start space-y-5" aria-label="Equipment navigation">
                            <!-- EQUIPMENT NAVIGATION -->
                            <div class="w-full overflow-hidden rounded-[10px] border border-slate-200 bg-[#E2E2E2]">
                                <!-- Header -->
                                <div class="rounded-t-sm bg-[var(--header)] px-4 py-3">
                                    <h2 class="text-center text-xl font-medium uppercase tracking-[0.08em] text-white">
                                        EQUIPMENT LIST
                                    </h2>
                                </div>
                                <!-- Links -->
                                {{-- <nav aria-label="Equipment navigation" class="bg-[#E2E2E2]">
                                <a href="#clothing"
                                    class="equipment-toc-link group flex items-center justify-between border-b-2 border-slate-200 bg-white px-4 py-3 text-lg font-medium text-[var(--text-primary)] transition-all duration-200 hover:bg-[#f5f9fb] hover:text-[var(--teal-brand)]">
                                    <span class="flex items-center gap-2">
                                        <span
                                            class="flex h-4 w-4 items-center justify-center text-[var(--text-primary)] transition-all duration-200 group-hover:text-[var(--teal-brand)]">
                                            <i class="fa-solid fa-caret-right text-sm" aria-hidden="true"></i>
                                        </span>
                                        Clothing
                                    </span>
                                    <i class="fa-solid fa-chevron-right text-sm text-slate-300 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:text-[var(--teal-brand)]"
                                        aria-hidden="true"></i>
                                </a>
                                <a href="#upper-body"
                                    class="equipment-toc-link group flex items-center justify-between border-b-2 border-slate-200 bg-white px-4 py-3 text-lg font-medium text-[var(--text-primary)] transition-all duration-200 hover:bg-[#f5f9fb] hover:text-[var(--teal-brand)]">
                                    <span class="flex items-center gap-2">
                                        <span
                                            class="flex h-4 w-4 items-center justify-center text-[var(--text-primary)] transition-all duration-200 group-hover:text-[var(--teal-brand)]">
                                            <i class="fa-solid fa-caret-right text-sm" aria-hidden="true"></i>
                                        </span>
                                        Upper Body
                                    </span>
                                    <i class="fa-solid fa-chevron-right text-sm text-slate-300 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:text-[var(--teal-brand)]"
                                        aria-hidden="true"></i>
                                </a>
                                <a href="#hands"
                                    class="equipment-toc-link group flex items-center justify-between border-b-2 border-slate-200 bg-white px-4 py-3 text-lg font-medium text-[var(--text-primary)] transition-all duration-200 hover:bg-[#f5f9fb] hover:text-[var(--teal-brand)]">
                                    <span class="flex items-center gap-2">
                                        <span
                                            class="flex h-4 w-4 items-center justify-center text-[var(--text-primary)] transition-all duration-200 group-hover:text-[var(--teal-brand)]">
                                            <i class="fa-solid fa-caret-right text-sm" aria-hidden="true"></i>
                                        </span>
                                        Hands
                                    </span>
                                    <i class="fa-solid fa-chevron-right text-sm text-slate-300 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:text-[var(--teal-brand)]"
                                        aria-hidden="true"></i>
                                </a>
                                <a href="#heads"
                                    class="equipment-toc-link group flex items-center justify-between border-b-2 border-slate-200 bg-white px-4 py-3 text-lg font-medium text-[var(--text-primary)] transition-all duration-200 hover:bg-[#f5f9fb] hover:text-[var(--teal-brand)]">
                                    <span class="flex items-center gap-2">
                                        <span
                                            class="flex h-4 w-4 items-center justify-center text-[var(--text-primary)] transition-all duration-200 group-hover:text-[var(--teal-brand)]">
                                            <i class="fa-solid fa-caret-right text-sm" aria-hidden="true"></i>
                                        </span>
                                        Heads
                                    </span>
                                    <i class="fa-solid fa-chevron-right text-sm text-slate-300 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:text-[var(--teal-brand)]"
                                        aria-hidden="true"></i>
                                </a>
                                <a href="#lower-body"
                                    class="equipment-toc-link group flex items-center justify-between border-b-2 border-slate-200 bg-white px-4 py-3 text-lg font-medium text-[var(--text-primary)] transition-all duration-200 hover:bg-[#f5f9fb] hover:text-[var(--teal-brand)]">
                                    <span class="flex items-center gap-2">
                                        <span
                                            class="flex h-4 w-4 items-center justify-center text-[var(--text-primary)] transition-all duration-200 group-hover:text-[var(--teal-brand)]">
                                            <i class="fa-solid fa-caret-right text-sm" aria-hidden="true"></i>
                                        </span>
                                        Lower Body
                                    </span>
                                    <i class="fa-solid fa-chevron-right text-sm text-slate-300 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:text-[var(--teal-brand)]"
                                        aria-hidden="true"></i>
                                </a>
                                <a href="#feet"
                                    class="equipment-toc-link group flex items-center justify-between border-b-2 border-slate-200 bg-white px-4 py-3 text-lg font-medium text-[var(--text-primary)] transition-all duration-200 hover:bg-[#f5f9fb] hover:text-[var(--teal-brand)]">
                                    <span class="flex items-center gap-2">
                                        <span
                                            class="flex h-4 w-4 items-center justify-center text-[var(--text-primary)] transition-all duration-200 group-hover:text-[var(--teal-brand)]">
                                            <i class="fa-solid fa-caret-right text-sm" aria-hidden="true"></i>
                                        </span>
                                        Feet
                                    </span>
                                    <i class="fa-solid fa-chevron-right text-sm text-slate-300 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:text-[var(--teal-brand)]"
                                        aria-hidden="true"></i>
                                </a>
                                <a href="#rucksacks"
                                    class="equipment-toc-link group flex items-center justify-between border-b-2 border-slate-200 bg-white px-4 py-3 text-lg font-medium text-[var(--text-primary)] transition-all duration-200 hover:bg-[#f5f9fb] hover:text-[var(--teal-brand)]">
                                    <span class="flex items-center gap-2">
                                        <span
                                            class="flex h-4 w-4 items-center justify-center text-[var(--text-primary)] transition-all duration-200 group-hover:text-[var(--teal-brand)]">
                                            <i class="fa-solid fa-caret-right text-sm" aria-hidden="true"></i>
                                        </span>
                                        Rucksacks and Travel Bags
                                    </span>
                                    <i class="fa-solid fa-chevron-right text-sm text-slate-300 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:text-[var(--teal-brand)]"
                                        aria-hidden="true"></i>
                                </a>
                                <a href="#sleeping"
                                    class="equipment-toc-link group flex items-center justify-between border-b-2 border-slate-200 bg-white px-4 py-3 text-lg font-medium text-[var(--text-primary)] transition-all duration-200 hover:bg-[#f5f9fb] hover:text-[var(--teal-brand)]">
                                    <span class="flex items-center gap-2">
                                        <span
                                            class="flex h-4 w-4 items-center justify-center text-[var(--text-primary)] transition-all duration-200 group-hover:text-[var(--teal-brand)]">
                                            <i class="fa-solid fa-caret-right text-sm" aria-hidden="true"></i>
                                        </span>
                                        Sleeping Gear
                                    </span>
                                    <i class="fa-solid fa-chevron-right text-sm text-slate-300 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:text-[var(--teal-brand)]"
                                        aria-hidden="true"></i>
                                </a>
                            </nav> --}}
                                <nav aria-label="Equipment navigation" class="bg-[#E2E2E2]">
                                    @foreach ($associated_posts as $section)
                                        <a href="#{{ $section->uri }}"
                                            class="equipment-toc-link group flex items-center justify-between border-b-2 border-slate-200 bg-white px-4 py-3 text-lg font-medium text-[var(--text-primary)] transition-all duration-200 hover:bg-[#f5f9fb] hover:text-[var(--teal-brand)]">
                                            <span class="flex items-center gap-2">
                                                <span
                                                    class="flex h-4 w-4 items-center justify-center text-[var(--text-primary)] transition-all duration-200 group-hover:text-[var(--teal-brand)]">
                                                    <i class="fa-solid fa-caret-right text-sm" aria-hidden="true"></i>
                                                </span>
                                                {{ $section->title }}
                                            </span>
                                            <i class="fa-solid fa-chevron-right text-sm text-slate-300 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:text-[var(--teal-brand)]"
                                                aria-hidden="true"></i>
                                        </a>
                                    @endforeach
                                </nav>
                            </div>
                            <!-- NEED HELP CARD -->
                            <section
                                class="relative overflow-hidden rounded-[7px] bg-[var(--figma-blue)] px-8 py-7 text-white shadow-sm">
                                <!-- Background -->
                                <div class="absolute inset-0 bg-[url('assets/img/background/ready-to-start-your-adventure.webp')] bg-cover bg-no-repeat bg-center"
                                    aria-hidden="true">
                                </div>
                                <!-- Blue Overlay -->
                                <!-- <div class="absolute inset-0 bg-[linear-gradient(to_right,rgba(0,111,162,0.98)_0%,rgba(0,111,162,0.90)_22%,rgba(0,111,162,0.65)_38%,rgba(0,111,162,0.25)_55%,rgba(0,111,162,0)_75%)]" aria-hidden="true"></div> -->
                                <div class="absolute inset-0 bg-[#005293]/20" aria-hidden="true"></div>
                                <!-- Content -->
                                <div class="relative">
                                    <!-- Header -->
                                    <div class="flex items-center gap-4">
                                        <span
                                            class="flex h-11 w-11 shrink-0 items-center justify-center rounded-[7px] bg-[#0195CC] text-white">
                                            <i class="fa-solid fa-person-hiking text-xl"></i>
                                        </span>
                                        <h2 class="text-[23px] font-semibold leading-none text-white">
                                            Need help preparing?
                                        </h2>
                                    </div>
                                    <!-- Description -->
                                    <p class="mt-5 text-[19px] font-medium leading-[1.9] text-white">
                                        Talk to our experienced team about the equipment<br>
                                        required for your upcoming Himalayan adventure.
                                    </p>
                                    <!-- Button -->
                                    <a href="{{ route('page.posttype_detail', 'contact-us') }}"
                                        class="mt-4 flex h-10 items-center justify-center rounded-lg bg-white text-[17px] font-medium uppercase text-[var(--teal-brand)] border border-[var(--teal-brand)] transition-colors duration-300 hover:bg-[#edf5f8]">
                                        CONTACT OUR TEAM
                                    </a>
                                </div>
                            </section>
                            <!-- SHAREa -->

                            <!-- SHARE THIS GUIDE -->
                            <div class="rounded-[10px] border border-slate-200 bg-white p-5 shadow-sm">
                                <p class="text-xl font-bold text-[--text-primary]">
                                    Share this guide
                                </p>

                                <div class="mt-4 flex gap-2">
                                    <!-- Copy Link -->
                                    <button type="button" class="share-button" title="Copy link"
                                        onclick="copyBlogLink(this)">
                                        <i class="fa-solid fa-link"></i>
                                    </button>

                                    <!-- Facebook -->
                                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
                                        target="_blank" rel="noopener noreferrer" class="share-button" aria-label="Facebook"
                                        title="Share on Facebook">
                                        <i class="fa-brands fa-facebook-f"></i>
                                    </a>

                                    <!-- X -->
                                    <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($data->post_title ?? '') }}"
                                        target="_blank" rel="noopener noreferrer" class="share-button" aria-label="X"
                                        title="Share on X">
                                        <i class="fa-brands fa-x-twitter"></i>
                                    </a>

                                    <!-- WhatsApp -->
                                    <a href="https://wa.me/?text={{ urlencode(($data->post_title ?? '') . ' ' . url()->current()) }}"
                                        target="_blank" rel="noopener noreferrer" class="share-button"
                                        aria-label="WhatsApp" title="Share on WhatsApp">
                                        <i class="fa-brands fa-whatsapp"></i>
                                    </a>
                                </div>

                                <!-- Download PDF -->
                                @if ($data->pdf_file)
                                    <a href="{{ asset('uploads/pdf/' . $data->pdf_file) }}" download
                                        class="mt-4 flex h-9 w-full items-center justify-center gap-2 rounded-[4px] border border-[var(--primary)] bg-white text-base font-medium uppercase text-[var(--primary)] transition hover:bg-[var(--teal-brand)] hover:text-white hover:border-[var(--teal-brand)]"
                                        aria-label="Download PDF" title="Download PDF">
                                        <i class="fa-solid fa-download text-[17px]"></i>
                                        DOWNLOAD PDF
                                    </a>
                                @endif
                            </div>

                        </aside>
                    @endif
                </div>
            </div>
        </section>
        <!-- RELATED CONTENT -->
        <section class="border-t border-slate-200 bg-white py-14 sm:py-18">
            <div class="max-w-8xl mx-auto px-5 sm:px-8 lg:px-12 xl:px-16">
                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 mb-8">
                    <div class="border-l-[8px] border-[var(--teal-brand)] pl-4 sm:pl-5">
                        <h2 class="text-2xl sm:text-3xl font-black text-[#06243a]">
                            More Climbing Information
                        </h2>
                    </div>
                    {{-- <a href="#" class="btn-join-group hidden sm:inline-flex">
                        <span>
                            VIEW ALL
                        </span>
                        <span
                            class="w-5 h-5 rounded-full border border-white/40 flex items-center justify-center text-[16px]">
                            <i class="fa-solid fa-arrow-right"></i>
                        </span>
                    </a> --}}
                </div>
                <div id="relatedFaqGrid" class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
                    <!-- STATIC RELATED CARD 1 -->
                    @foreach ($related as $row)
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
            </div>
        </section>
        <!-- Remove this with proper PHP/laravel code for copy link -->

        <!-- COPY LINK SCRIPT -->
        <script>
            function copyBlogLink(button) {
                const url = window.location.href;
                const originalIcon = button.innerHTML;

                function showSuccess() {
                    button.innerHTML = '<i class="fa-solid fa-check"></i>';
                    button.title = 'Link copied';

                    setTimeout(function() {
                        button.innerHTML = originalIcon;
                        button.title = 'Copy link';
                    }, 1800);
                }

                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(url)
                        .then(showSuccess)
                        .catch(function() {
                            fallbackCopy(url, showSuccess);
                        });
                } else {
                    fallbackCopy(url, showSuccess);
                }
            }

            function fallbackCopy(text, callback) {
                const textarea = document.createElement('textarea');
                textarea.value = text;
                textarea.style.position = 'fixed';
                textarea.style.left = '-9999px';
                textarea.style.top = '0';

                document.body.appendChild(textarea);
                textarea.focus();
                textarea.select();

                try {
                    const successful = document.execCommand('copy');

                    if (successful && callback) {
                        callback();
                    } else {
                        console.log('Unable to copy link.');
                    }
                } catch (error) {
                    console.log('Unable to copy link.', error);
                }

                document.body.removeChild(textarea);
            }
        </script>
    </main>
@stop
