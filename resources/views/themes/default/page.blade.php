@extends('themes.default.common.master')
@section('title', $data->post_type)
@section('meta_keyword', $data->meta_keyword)
@section('meta_description', $data->meta_description)
@section('thumbnail', $data->banner)
@section('content')

    <main id="main-content" class="satori-legal-page bg-white" aria-label="Satori Adventures {{ $data->post_type }}">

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

        <section class="relative bg-white overflow-hidden" aria-labelledby="welcome-title">
            <div class="max-w-8xl mx-auto px-5 sm:px-8 lg:px-12 xl:px-16 py-12 sm:py-14 lg:py-16">
                <div
                    class="grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_320px] xl:grid-cols-[minmax(0,1fr)_350px] gap-10 lg:gap-14 items-start">
                    <article>
                        <div class="mb-4">
                            <h2 id="welcome-title"
                                class="mt-1 text-[var(--teal-brand)] text-[32px] sm:text-[36px] lg:text-[42px] font-black uppercase tracking-tight leading-none">
                                {{ $data->associated_title }}
                            </h2>
                        </div>
                        <div
                            class="rich-text text-sm sm:text-[15px] lg:text-[17px] text-black font-normal leading-7 text-justify">
                            {!! $data->brief !!}
                        </div>
                        <div
                            class="rich-text text-sm sm:text-[15px] lg:text-[17px] text-black font-normal leading-7 text-justify">
                            {!! $data->content !!}
                        </div>
                    </article>
                    <!-- RIGHT: OTHER DESTINATION -->
                    <aside class="w-full overflow-hidden rounded-[10px] border border-slate-200 bg-[#E2E2E2]"
                        aria-labelledby="about-navigation-title">
                        <!-- Header -->
                        <div class="rounded-t-sm bg-[var(--header)] px-4 py-3">
                            <h2 id="about-navigation-title"
                                class="text-center text-lg sm:text-xl font-medium capitalize tracking-[0.08em] text-white">
                                COMPANY INFORMATION
                            </h2>
                        </div>
                        <!-- Links -->
                        <nav aria-label="About navigation" class="bg-[#E2E2E2]">
                            @foreach ($related->take(5) as $row)
                                <a href="{{ route('page.posttype_detail', $row->uri) }}"
                                    class="group flex items-center justify-between border-b-2 border-slate-200 bg-white px-4 py-3 text-lg font-medium text-[var(--text-primary)] transition-all duration-200 hover:bg-[#f5f9fb] hover:text-[var(--teal-brand)]">
                                    <span class="flex items-center gap-2">
                                        <span
                                            class="flex h-4 w-4 items-center justify-center text-[var(--text-primary)] transition-all duration-200 group-hover:text-[var(--teal-brand)]">
                                            <i class="fa-solid fa-caret-right text-sm" aria-hidden="true"></i>
                                        </span>
                                        {{ $row->post_type }}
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

        <section class="bg-white py-8 sm:py-10 lg:py-11" aria-labelledby="company-documents-title">
            <div class="max-w-8xl mx-auto px-5 sm:px-8 lg:px-12 xl:px-16">
                <div
                    class="grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_300px] xl:grid-cols-[minmax(0,1fr)_321px] gap-8 lg:gap-10 xl:gap-12">

                    <div class="min-w-0">

                        <div class="mb-7 border-l-8 border-[var(--teal-brand)] pl-4">
                            <h2 id="company-posts-title"
                                class="text-2xl sm:text-3xl font-black uppercase tracking-tight text-[var(--teal-brand)]">
                                {{ $data->post_type }}
                            </h2>
                            <p class="mt-1 text-sm sm:text-base text-slate-600">
                                Explore our {{ strtolower($data->post_type) }} and learn more.
                            </p>
                        </div>
                        <!-- DOCUMENT GRID -->
                        <div class="grid grid-cols-2 gap-3 sm:gap-10 xl:grid-cols-3">
                            @foreach ($posts as $row)
                                <a href="{{ route('page.pagedetail', ['parentUri' => $data->uri, 'uri' => $row->uri]) }}"
                                    class="group block overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm transition-all duration-300 hover:-translate-y-0.5 hover:shadow-lg">

                                    <div class="relative aspect-[1/1] overflow-hidden bg-[#edf2f5] sm:aspect-[1.25/1]">
                                        <img src="{{ $row->page_thumbnail ? asset('uploads/medium/' . $row->page_thumbnail) : asset('theme-assets/document-placeholder.webp') }}"
                                            alt="{{ $row->post_title }}" width="700" height="560" loading="lazy"
                                            decoding="async"
                                            class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.025]">

                                        <span
                                            class="absolute right-2 top-2 flex h-7 w-7 items-center justify-center rounded-full bg-white/95 text-[var(--figma-navy)] opacity-0 shadow-sm transition-opacity duration-300 group-hover:opacity-100 sm:right-3 sm:top-3 sm:h-8 sm:w-8">
                                            <i class="fa-solid fa-arrow-up-right-from-square text-[10px] sm:text-xs"
                                                aria-hidden="true"></i>
                                        </span>
                                    </div>

                                    <div
                                        class="bg-[#4397B6] px-2 py-2 text-center text-white transition-colors duration-300 group-hover:bg-[var(--teal-dark)] sm:px-3 sm:py-2.5">
                                        <span class="text-base font-medium tracking-wide sm:text-lg">
                                            {{ $row->post_title }}
                                        </span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                        <!-- PAGINATION Here-->
                    </div>
                </div>
            </div>
        </section>
    </main>

@endsection

@section('schema')
@endsection
