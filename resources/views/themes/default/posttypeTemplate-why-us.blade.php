@extends('themes.default.common.master')
@section('title', $data->post_type)
@section('meta_keyword', $data->meta_keyword)
@section('meta_description', $data->meta_description)
@section('thumbnail', $data->banner)
@section('content')

    <main id="main-content" class="satori-why-page bg-white" aria-label="Why choose Satori Adventures">
        
        {{-- Old banner (kept for quick rollback)
        <section class="relative h-[220px] sm:h-[260px] lg:h-[285px] overflow-hidden" aria-labelledby="about-page-title">
            <img src="{{ $data->banner ? asset('uploads/original/' . $data->banner) : asset('theme-assets/about-banner.jpg')}}"
                alt="Satori Adventures trekking team in the Himalayas" width="1920" height="600" fetchpriority="high"
                decoding="async" class="absolute inset-0 w-full h-full object-cover object-center">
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
        <section class="relative bg-[#071c2d] sm:bg-transparent sm:h-[260px] lg:h-[285px] overflow-hidden" aria-labelledby="about-page-title">
            <img src="{{ $data->banner ? asset('uploads/original/' . $data->banner) : asset('theme-assets/about-banner.jpg')}}"
                alt="Satori Adventures trekking team in the Himalayas" width="1920" height="600" fetchpriority="high"
                decoding="async" class="block w-full h-auto sm:absolute sm:inset-0 sm:h-full sm:object-cover sm:object-center">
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

        @if($posts->count() > 0)
            <section class="relative bg-[#dceef5] py-9 sm:py-11 lg:py-12" aria-labelledby="travel-reasons-title">
                <div class="max-w-8xl mx-auto px-5 sm:px-8 lg:px-12 xl:px-16">
                    <!-- Section Heading -->
                    <h2 id="travel-reasons-title"
                        class="text-center text-[var(--text-primary)] text-3xl sm:text-4xl lg:text-[39px] font-bold uppercase tracking-tight">
                        {{$posts[0]->post_title}}
                    </h2>
                    <!-- Reason Cards -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5 mt-7">
                        <!-- SAFETY FRAMEWORK -->
                        
                        @foreach ($posts[0]->associated_posts as $index => $row)
                            <article
                                class="bg-white rounded-[10px] shadow-md border border-slate-200 p-4 sm:p-5 text-center hover:shadow-xl transition-all duration-300">
                                <div
                                    class="mx-auto mx-auto w-[65px] h-[65px] flex items-center justify-center text-[var(--teal-brand)] mb-2">
                                    <i class="fa-solid {{ $row->icon_class ?? 'fa-shield-halved' }} text-2xl sm:text-2xl md:text-3xl" aria-hidden="true"></i>
                                </div>
                                <h3 class="text-[var(--teal-brand)] text-[24px] sm:text-[26px] font-bold uppercase tracking-tight">
                                    {{$row->title}}
                                </h3>
                                <div class="rich-text mt-2 text-black text-base sm:text-[17px] leading-[1.65] text-justify">
                                    {!! $row->content !!}
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <!-- 03. DETAILED REASONS -->
        <section class="relative bg-white pt-12 sm:pt-16 lg:pt-20 pb-10 sm:pb-12 lg:pb-16"
            aria-labelledby="why-choose-us-title">
            <div class="absolute top-0 left-0 w-full h-[25px] sm:h-[30px] lg:h-[35px] z-10 pointer-events-none bg-[#dceef5]"
                style="-webkit-mask: url('{{ asset('theme-assets/img/background/decorative-design.webp')}}') center / 100% 100% no-repeat; mask: url('{{ asset('theme-assets/img/background/decorative-design.webp')}}') center / 100% 100% no-repeat;"
                aria-hidden="true">
            </div>
            <div class="max-w-8xl mx-auto space-y-16 px-5 sm:px-8 lg:px-10">
                @foreach ($posts->skip(1) as $row)
                    @if ($loop->odd)
                        <!-- REASON 01 -->
                        <article class="grid grid-cols-1 gap-10 md:grid-cols-2 lg:gap-12">
                            <figure class="relative h-[240px] w-full self-start overflow-hidden rounded-[4px] border border-slate-200 sm:h-[300px] md:h-[340px] lg:h-[380px]">
                                <img src="{{ $row->page_thumbnail ? asset('uploads/medium/' . $row->page_thumbnail) : asset('theme-assets/img/why-us/reason-01.webp')}}" alt="{{$row->post_title}}"
                                    loading="lazy" decoding="async" class="h-full w-full object-cover object-center">
                            </figure>
                            <div>
                                <div class="flex items-center gap-3">
                                    <span
                                        class="shrink-0 bg-[var(--primary)] px-1 py-1 text-2xl font-extrabold leading-none text-[var(--white)] sm:text-[28px]">
                                        {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                    <h2
                                        class="text-2xl font-semibold uppercase leading-tight text-[var(--text-primary)] sm:text-[28px]">
                                        {{$row->post_title}}
                                    </h2>
                                </div>
                                <div class="rich-text mt-3 text-justify text-base font-normal leading-[1.75] text-black sm:text-[17px]">
                                    {!! $row->post_content !!}
                                </div>
                            </div>
                        </article>
                    @else
                        <!-- REASON 02 -->
                        <article class="grid grid-cols-1 gap-10 md:grid-cols-2 lg:gap-12">
                            <!-- Text -->
                            <div>
                                <div class="flex items-center gap-3">
                                    <span
                                        class="shrink-0 bg-[var(--primary)] px-1 py-1 text-2xl font-extrabold leading-none text-[var(--white)] sm:text-[28px]">
                                        {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                    <h2
                                        class="text-2xl font-semibold uppercase leading-tight text-[var(--text-primary)] sm:text-[28px]">
                                        {{$row->post_title}}
                                    </h2>
                                </div>
                                <div class="rich-text mt-3 text-justify text-base font-normal leading-[1.75] text-black sm:text-[17px]">
                                    {!! $row->post_content !!}
                                </div>
                            </div>
                            <!-- Image -->
                            <figure class="order-2 md:order-1 relative h-[240px] w-full self-start overflow-hidden rounded-[4px] border border-slate-200 sm:h-[300px] md:h-[340px] lg:h-[380px]">
                                <img src="{{ $row->page_thumbnail ? asset('uploads/medium/' . $row->page_thumbnail) : asset('theme-assets/img/why-us/reason-01.webp')}}" alt="{{$row->post_title}}"
                                    loading="lazy" decoding="async" class="h-full w-full object-cover object-center">
                            </figure>
                        </article>
                    @endif
                @endforeach
            </div>
        </section>
    </main>

@endsection

@section('schema')
@endsection
