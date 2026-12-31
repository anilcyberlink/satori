@extends('themes.default.common.master')
@section('title', $data->post_type)
@section('meta_keyword', $data->meta_keyword)
@section('meta_description', $data->meta_description)
@section('thumbnail', !empty($data->banner) ? asset('uploads/original/' . $data->banner) : asset('theme-assets/about-banner.jpg'))
@section('content')

    <main id="main-content" class="bg-white" aria-label="Satori Adventures {{ $data->post_type }}">

        {{-- Old banner (kept for quick rollback)
        <section class="relative h-[220px] sm:h-[260px] lg:h-[285px] overflow-hidden" aria-labelledby="{{ $data->post_type }}-page-title">
            <img src="{{ $data->banner ? asset('uploads/original/' . $data->banner) : asset('theme-assets/about-banner.jpg')}}"
                alt="{{ $data->post_type }}" width="1920" height="600" fetchpriority="high"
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
        <section class="relative bg-[#071c2d] sm:bg-transparent sm:h-[260px] lg:h-[285px] overflow-hidden" aria-labelledby="{{ $data->post_type }}-page-title">
            <img src="{{ $data->banner ? asset('uploads/original/' . $data->banner) : asset('theme-assets/about-banner.jpg')}}"
                alt="{{ $data->post_type }}" width="1920" height="600" fetchpriority="high"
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

        <section class="relative bg-white overflow-hidden" aria-labelledby="welcome-title">
            <div class="max-w-8xl mx-auto px-5 sm:px-8 lg:px-12 xl:px-16 py-12 sm:py-14 lg:py-16">
                <div
                    class="grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_320px] xl:grid-cols-[minmax(0,1fr)_350px] gap-10 lg:gap-14 items-start">
                    <article>
                        <div class="mb-4">
                            <p class="text-black text-[32px] sm:text-[35px] font-bold uppercase leading-none">
                                WELCOME TO
                            </p>
                            <h2 id="welcome-title" class="mt-1 text-[var(--teal-brand)] text-[32px] sm:text-[36px] lg:text-[42px] font-black uppercase tracking-tight leading-none">
                                SATORI ADVENTURES
                            </h2>
                        </div>
                        <div class="rich-text text-sm sm:text-[15px] lg:text-[17px] text-black font-normal leading-7 text-justify">
                            {!! $data->brief !!}
                        </div>
                        <div class="rich-text text-sm sm:text-[15px] lg:text-[17px] text-black font-normal leading-7 text-justify">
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
                                RELATED  
                            </h2>
                        </div>
                        <!-- Links -->
                        <nav aria-label="About navigation" class="bg-[#E2E2E2]">
                            @foreach ($related as $row)
                                <a href="{{route('page.posttype_detail',$row->uri)}}"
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

        @if($posts->count() > 0)
            <section class="relative bg-[#d7ebf3] py-10 sm:py-12 lg:py-14 overflow-hidden" aria-labelledby="mission-title">
                <div class="absolute -top-1 left-0 right-0 z-10 h-[10px] sm:h-[20px] lg:h-[30px] pointer-events-none"
                    aria-hidden="true">
                    <img src="{{ asset('theme-assets/img/background/decorative-design.webp')}}" alt="Decorative design"
                        class="absolute bottom-0 left-0 h-full w-full object-cover object-bottom">
                </div>
                <div class="max-w-8xl mx-auto px-5 sm:px-8 lg:px-12 xl:px-16 pt-5">
                    <h2 id="mission-title"
                        class="text-center text-[var(--text-primary)] text-2xl sm:text-3xl lg:text-[39px] font-bold uppercase tracking-tight">
                        {{$posts[0]->post_title}}
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8 mt-8">
                        @foreach ($posts[0]->associated_posts as $index => $row)
                            <article
                                class="bg-white rounded-[10px] shadow-md border border-slate-200 p-4 sm:p-5 text-center hover:shadow-xl transition-all duration-300">
                                <div
                                    class="mx-auto w-[65px] h-[65px] flex items-center justify-center text-[var(--teal-brand)] mb-2">
                                    <i class="fa-solid {{ $row->icon_class ?? 'fa-circle-info' }} text-2xl sm:text-2xl md:text-3xl" aria-hidden="true"></i>
                                </div>
                                <h3 class="text-[var(--teal-brand)] text-[24px] sm:text-[26px] font-bold uppercase tracking-tight">
                                    {{$row->title}}
                                </h3>
                                <div class="rich-text mt-3 text-base sm:text-[17px] text-black text-justify font-normal leading-7">
                                    {!! $row->content !!}
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        @if($posts->count() > 1)
            <section class="relative bg-white py-10 sm:py-12 lg:py-14" aria-labelledby="philosophy-title">
                <div class="max-w-8xl mx-auto px-5 sm:px-8 lg:px-12 xl:px-16">
                    <div class="grid grid-cols-1 lg:grid-cols-[300px_minmax(0,1fr)] gap-8 lg:gap-10">
                        <div class="lg:sticky lg:top-28 lg:self-start">
                            <h2 id="philosophy-title"
                                class="text-[var(--teal-brand)] text-4xl sm:text-[42px] font-bold uppercase tracking-tight leading-tight">
                                {{$posts[1]->post_title}}
                            </h2>
                            <div class="rich-text mt-4 text-base sm:text-[17px] font-normal text-justify leading-7">
                                {!! $posts[1]->post_content !!}
                            </div>
                        </div>
                        <div class="space-y-3">
                            @foreach ($posts[1]->associated_posts as  $row)
                                <article class="bg-[#d7ebf3] rounded-md p-4 sm:p-5 border border-white">
                                    <h3 class="text-[var(--text-primary)] text-2xl sm:text-[25px] font-black uppercase">
                                        {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}. {{ $row->title }}
                                    </h3>
                                    <div class="rich-text mt-2 text-base sm:text-[17px] font-normal text-black text-justify leading-6">
                                        {!! $row->content !!}
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @endif

        @if($posts->count() > 2)
            <section class="relative min-h-[700px] sm:min-h-[740px] lg:min-h-[760px] overflow-hidden"
                aria-labelledby="milestones-title">
                <div class="absolute inset-0 bg-[url('{{ asset('theme-assets/img/background/temple-bg.webp')}}')] bg-cover h-full bg-no-repeat bg-[center_-60%]"
                    aria-hidden="true"></div>
                <div class="absolute inset-x-0 -bottom-10 h-[40%] bg-[url('{{ asset('theme-assets/img/background/white-background-mountain_with_blue_border.webp')}}')] bg-contain bg-no-repeat bg-bottom z-[10]"
                    aria-hidden="true"></div>
                <div class="relative z-10 max-w-8xl mx-auto px-5 sm:px-8 lg:px-12 xl:px-16 py-12 sm:py-16">
                    <div class="grid grid-cols-1 lg:grid-cols-[3fr_2fr] gap-10 lg:gap-16">
                        <div class="order-2 lg:order-1">
                            <h2 id="milestones-title" class="sr-only text-[42px] font-bold">
                                Satori Adventures {{$posts[2]->post_title}}
                            </h2>
                            <div class="space-y-6 bg-white p-6 pr-12 shadow-[0_0_25px_rgba(0,0,0,0.16)]">
                                @foreach ($posts[2]->associated_posts as  $row)
                                    <div class="flex items-center gap-5">
                                        <div
                                            class="relative h-[84px] w-[84px] sm:h-[90px] sm:w-[90px] rounded-full bg-[var(--teal-brand)] shadow-lg flex items-center justify-center shrink-0">
                                            <div class="absolute inset-[8px] rounded-full border-[2px] border-dashed border-white">
                                            </div>
                                            <span class="relative z-10 text-white text-xl sm:text-2xl font-semibold leading-none">
                                                {{ $row->brief }}
                                            </span>
                                        </div>
                                        <p class="text-[#303030] text-xl sm:text-2xl font-medium leading-6 text-justify">
                                            {{ $row->title }}
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        <div class="order-1 lg:order-2">
                            <h2 class="text-[var(--teal-brand)] text-2xl sm:text-3xl font-black uppercase tracking-tight">
                                {{$posts[2]->post_title}}
                            </h2>
                            <div class="rich-text mt-3 max-w-xl text-base sm:text-lg text-black font-semibold leading-7">
                                {!! $posts[2]->post_content !!}
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        <section class="bg-white py-8 sm:py-10 lg:py-12" aria-label="Satori Adventures statistics">
            <div class="mx-auto max-w-8xl px-4 sm:px-6 lg:px-12">
                <div class="overflow-hidden rounded-md bg-blog-blue shadow-lg">
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4">
                        <!-- STAT 1 -->
                        <div
                            class="flex min-h-[150px] flex-col items-center justify-center px-4 py-7 text-center sm:min-h-[175px] sm:px-6 sm:py-10 lg:min-h-0 lg:px-8 lg:py-12">
                            <div class="text-2xl font-semibold leading-tight text-white sm:text-3xl lg:text-[30px]">
                                {{ $setting->support }}
                            </div>
                            <p class="mt-1 text-base font-medium leading-snug text-white sm:text-lg lg:text-xl">
                                Summits Supported
                            </p>
                        </div>
                        <!-- STAT 2 -->
                        <div
                            class="flex min-h-[150px] flex-col items-center justify-center px-4 py-7 text-center sm:min-h-[175px] sm:px-6 sm:py-10 lg:min-h-0 lg:px-8 lg:py-12">
                            <div class="text-2xl font-semibold leading-tight text-white sm:text-3xl lg:text-[30px]">
                                {{ $setting->experience }}
                            </div>
                            <p class="mt-1 text-base font-medium leading-snug text-white sm:text-lg lg:text-xl">
                                Operated in Himalayas
                            </p>
                        </div>
                        <!-- STAT 3 -->
                        <div
                            class="flex min-h-[150px] flex-col items-center justify-center px-4 py-7 text-center sm:min-h-[175px] sm:px-6 sm:py-10 lg:min-h-0 lg:px-8 lg:py-12">
                            <div class="text-2xl font-semibold leading-tight text-white sm:text-3xl lg:text-[30px]">
                                {{ $setting->referals }}
                            </div>
                            <p class="mt-1 text-base font-medium leading-snug text-white sm:text-lg lg:text-xl">
                                Repeat / Referrals
                            </p>
                        </div>
                        <!-- STAT 4 -->
                        <div
                            class="flex min-h-[150px] flex-col items-center justify-center px-4 py-7 text-center sm:min-h-[175px] sm:px-6 sm:py-10 lg:min-h-0 lg:px-8 lg:py-12">
                            <div class="text-2xl font-semibold leading-tight text-white sm:text-3xl lg:text-[30px]">
                                Countries
                            </div>
                            <p
                                class="mt-1 whitespace-nowrap text-base font-medium leading-snug text-white sm:text-lg lg:text-xl">
                                {{ $setting->overseas }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>


@endsection

@section('schema')
@endsection
