@extends('themes.default.common.master')
@section('title', $data->post_type)
@section('meta_keyword', $data->meta_keyword)
@section('meta_description', $data->meta_description)
@section('thumbnail', $data->banner)
@section('content')

    <main id="main-content" class="satori-terms-page bg-white" aria-label="Satori Adventures {{ $data->post_type }}">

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

        <section class="bg-white py-8 sm:py-10 lg:py-14">
            <div class="max-w-8xl mx-auto px-5 sm:px-8 lg:px-12 xl:px-16">
                <div class="grid grid-cols-1 lg:grid-cols-[350px_minmax(0,1fr)] gap-8 lg:gap-12 items-start">
                    <aside class="lg:sticky lg:top-24 order-1" aria-label="Terms and conditions navigation">
                        <div class="w-full overflow-hidden rounded-[10px] border border-slate-200 bg-[#E2E2E2]">
                            <!-- Header -->
                            <div class="rounded-t-sm bg-[var(--figma-navy)] px-4 py-3">
                                <h2 class="text-center text-lg sm:text-xl font-medium uppercase tracking-[0.08em] text-white"
                                    style="color:white !important;font-size: 20px !important;">
                                    QUICK NAVIGATION
                                </h2>
                            </div>
                            <!-- Links -->
                            <nav aria-label="Terms and conditions navigation" class="bg-[#E2E2E2]">
                                @foreach ($posts as $index => $row)
                                    <a href="#section-{{$loop->iteration}}"
                                        class="terms-toc-link group flex items-center justify-between border-b-2 border-slate-200 bg-white px-4 py-3 text-lg font-medium text-[var(--text-primary)] transition-all duration-200 hover:bg-[#f5f9fb] hover:text-[var(--teal-brand)]">
                                        <span class="flex items-center gap-2">
                                            <span
                                                class="flex h-4 w-4 items-center justify-center text-[var(--text-primary)] transition-all duration-200 group-hover:text-[var(--teal-brand)]">
                                                <i class="fa-solid fa-caret-right text-sm" aria-hidden="true"></i>
                                            </span>
                                            {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}. {{ $row->post_title}}
                                        </span>
                                        <i class="fa-solid fa-chevron-right text-sm text-slate-300 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:text-[var(--teal-brand)]"
                                            aria-hidden="true"></i>
                                    </a>
                                @endforeach
                            </nav>
                        </div>
                    </aside>

                    <article class="order-2 min-w-0">
                        <div class="rich-text">{!! $data->brief !!}</div>
                        <div class="terms-callout-title">Online payment option:</div>
                        <div class="rich-text">
                            {!! $data->content !!}
                        </div>
                        
                        @foreach ($posts as $index => $row)
                            <section id="section-{{$loop->iteration}}" class="terms-section scroll-mt-24" aria-labelledby="section-{{$loop->iteration}}-title">
                                <div class="terms-section-head">
                                    <span
                                        class="shrink-0 bg-[var(--primary)] px-1 py-1 text-2xl font-extrabold leading-none text-[var(--white)] sm:text-[28px]">
                                        {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                    <div>
                                        <h2 id="section-{{$loop->iteration}}-title">
                                            {{ $row->post_title}}
                                        </h2>
                                        <p>
                                            {{ $row->post_excerpt }}
                                        </p>
                                        <div class="rich-text">
                                            {!! $row->post_content !!}
                                        </div>
                                    </div>
                                </div>
                            </section>
                        @endforeach
                    </article>
                </div>
            </div>
        </section>
    </main>

@endsection

@section('schema')
@endsection
