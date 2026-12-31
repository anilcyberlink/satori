@extends('themes.default.common.master')
@section('title', 'MEET OUR TEAM')
@section('meta_keyword', 'Meet Our Team | Satori Adventures')
@section('meta_description', 'Meet the experienced trekking guides, expedition professionals, office staff and climbing sherpas behind Satori Adventures.')

@section('content')
    <main id="main-content" class="satori-team-page bg-white" aria-label="Satori Adventures Team">
        {{-- Banner --}}
        {{-- Old banner (kept for quick rollback)
        <section class="relative h-[220px] sm:h-[260px] lg:h-[285px] overflow-hidden" aria-labelledby="about-page-title">
            <img src="{{asset('theme-assets/about-banner.jpg') }}"
                alt="MEET OUR TEAM" width="1920" height="600" fetchpriority="high" decoding="async"
                class="absolute inset-0 w-full h-full object-cover object-center">
            <div class="absolute inset-0 bg-gradient-to-t from-[#071c2d]/95 via-[#071c2d]/45 to-[#071c2d]/10" aria-hidden="true"></div>
            <div
                class="relative z-10 h-full max-w-8xl mx-auto px-4 sm:px-6 md:px-8 lg:px-12 xl:px-16 flex items-end pb-6 sm:pb-8 lg:pb-10">
                <div class="w-full flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 sm:gap-6">
                    <!-- Page Title & Description -->
                    <div class="min-w-0 max-w-6xl">
                        <h1 id="about-page-title"
                            class="text-white text-2xl sm:text-3xl md:text-4xl lg:text-[54px] font-bold uppercase tracking-tight leading-none break-words">
                            MEET OUR TEAM
                        </h1>
                        <p class="mt-2 text-white text-xs sm:text-sm md:text-[15px] lg:text-[17px] font-semibold capitalize tracking-wide leading-snug break-words"
                            style="color:white !important;">Our certified team combines mountain expertise, safety training, and genuine passion for the Himalayas.</p>
                    </div>
                    <!-- Breadcrumb -->
                    <nav aria-label="Breadcrumb"
                        class="flex shrink-0 items-center gap-2 bg-[var(--text-primary)] text-sm md:text-[16px] lg:text-[17px] capitalize font-medium text-white backdrop-blur-sm px-3 sm:px-4 py-2 rounded-md whitespace-nowrap max-w-fit overflow-hidden">
                        <a href="{{ url('/') }}" class="transition-colors hover:text-white/80 shrink-0">
                            Home
                        </a>
                        <span class="shrink-0">/</span>
                        <span class="hover:text-white/80 truncate">
                            Team Members
                        </span>
                    </nav>
                </div>
            </div>
        </section>
        --}}
        {{-- New responsive banner (uncropped on mobile, identical overlay on sm+/desktop) --}}
        <section class="relative bg-[#071c2d] sm:bg-transparent sm:h-[260px] lg:h-[285px] overflow-hidden" aria-labelledby="about-page-title">
            <img src="{{asset('theme-assets/about-banner.jpg') }}"
                alt="MEET OUR TEAM" width="1920" height="600" fetchpriority="high" decoding="async"
                class="block w-full h-auto sm:absolute sm:inset-0 sm:h-full sm:object-cover sm:object-center">
            <div class="hidden sm:block sm:absolute sm:inset-0 bg-gradient-to-t from-[#071c2d]/95 via-[#071c2d]/45 to-[#071c2d]/10" aria-hidden="true"></div>
            <div
                class="relative z-10 sm:h-full max-w-8xl mx-auto px-4 py-4 sm:py-0 sm:px-6 md:px-8 lg:px-12 xl:px-16 sm:flex sm:items-end sm:pb-8 lg:pb-10">
                <div class="w-full flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 sm:gap-6">
                    <!-- Page Title & Description -->
                    <div class="min-w-0 max-w-6xl">
                        <h1 id="about-page-title"
                            class="text-white text-2xl sm:text-3xl md:text-4xl lg:text-[54px] font-bold uppercase tracking-tight leading-none break-words">
                            MEET OUR TEAM
                        </h1>
                        <p class="mt-2 text-white text-xs sm:text-sm md:text-[15px] lg:text-[17px] font-semibold capitalize tracking-wide leading-snug break-words"
                            style="color:white !important;">Our certified team combines mountain expertise, safety training, and genuine passion for the Himalayas.</p>
                    </div>
                    <!-- Breadcrumb -->
                    <nav aria-label="Breadcrumb"
                        class="flex shrink-0 items-center gap-2 bg-[var(--text-primary)] text-sm md:text-[16px] lg:text-[17px] capitalize font-medium text-white backdrop-blur-sm px-3 sm:px-4 py-2 rounded-md whitespace-nowrap max-w-fit overflow-hidden">
                        <a href="{{ url('/') }}" class="transition-colors hover:text-white/80 shrink-0">
                            Home
                        </a>
                        <span class="shrink-0">/</span>
                        <span class="hover:text-white/80 truncate">
                            Team Members
                        </span>
                    </nav>
                </div>
            </div>
        </section>

        <!-- 02. TEAM SECTION -->
        <section class="bg-white py-10 sm:py-12 lg:py-14" aria-labelledby="team-directory-title">
            <div class="max-w-8xl mx-auto px-5 sm:px-8 lg:px-12 xl:px-16">

                <div class="mb-9 overflow-x-auto scrollbar-hide">
                    <div id="team-filters"
                        class="flex flex-wrap items-center sm:justify-center gap-2 px-1 sm:gap-2.5 md:gap-3" role="tablist"
                        aria-label="Team categories">
                        <button type="button"
                            class="team-filter-btn shrink-0 rounded-full bg-[#12334a] px-3.5 py-2 text-xs font-semibold leading-none text-white whitespace-nowrap transition-all duration-200 hover:bg-[#0c293d] sm:px-5 sm:py-2.5 sm:text-[15px] md:px-6 md:py-3 md:text-[17px]"
                            data-filter="all" role="tab" aria-selected="true">ALL</button>

                        @foreach($data as $category)
                            @if($category->teams->isNotEmpty())
                                <button type="button"
                                    class="team-filter-btn shrink-0 rounded-full bg-[#e5edf5] px-3.5 py-2 text-xs font-semibold leading-none text-[var(--text-primary)] whitespace-nowrap transition-all duration-200 hover:bg-[#d8e5f0] sm:px-5 sm:py-2.5 sm:text-[15px] md:px-6 md:py-3 md:text-base"
                                    data-filter="{{ $category->uri }}" role="tab" aria-selected="false">{{ strtoupper($category->category) }}</button>
                            @endif
                        @endforeach
                    </div>
                </div>
                <!-- TEAM DIRECTORY -->
                @if($data->every(fn($category) => $category->teams->isEmpty()))
                    <div class="py-16 text-center">
                        <div class="w-16 h-16 mx-auto rounded-full bg-[#e6f3f7] flex items-center justify-center text-[var(--teal-brand)]">
                            <i class="fa-solid fa-users-slash text-2xl" aria-hidden="true"></i>
                        </div>
                        <h2 class="mt-5 text-[var(--text-primary)] text-lg sm:text-xl font-black">
                            No team members found
                        </h2>
                        <p class="mt-2 text-sm text-slate-500">
                            Please check back later.
                        </p>
                    </div>
                @else
                    <div id="team-directory" class="space-y-10">
                        <!-- EXECUTIVE TEAM  -->
                        @foreach($data as $category)
                            @if($category->teams->isNotEmpty())
                                <section class="team-category-section" data-category-section="{{ $category->uri }}"
                                    aria-labelledby="{{ $category->uri }}-team-title">
                                    <div class="mb-5 flex items-center">
                                        <h2 id="{{ $category->uri }}-team-title"
                                            class="border-l-[5px] md:border-l-8 border-[var(--text-primary)] pl-2.5 md:pl-3 text-[var(--text-primary)] text-[22px] sm:text-[26px] md:text-[34px] font-bold uppercase tracking-tight leading-tight md:leading-[1]">
                                            {{ $category->category }}</h2>
                                    </div>
                                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-x-8 sm:gap-x-10 lg:gap-x-12 gap-y-10">
                                        <!-- TEAM MEMBER 01 -->
                                        @foreach($category->teams as $team)
                                            <article class="group">
                                                <a href="{{ route('page.teamdetail', $team->uri) }}" class="block" aria-label="View {{ $team->name }} profile">
                                                    <div
                                                        class="relative w-full h-[240px] overflow-hidden rounded-[8px] bg-[#a9a9a9] border border-slate-200">
                                                        <img src="{{ $team->thumbnail ? asset('uploads/team/'.$team->thumbnail) : asset('theme-assets/img/team/default-team.webp') }}" alt="{{ $team->name }}"
                                                            class="w-full h-full object-cover object-center" loading="lazy" decoding="async"
                                                            height="275" />
                                                    </div>
                                                </a>
                                                <div class="pt-3 text-center">
                                                    <h3
                                                        class="text-[var(--text-primary)] text-base sm:text-lg md:text-[24px] font-semibold uppercase leading-tight capitalize">
                                                        {{ $team->name }}
                                                    </h3>
                                                    <p
                                                        class="text-black text-[16px] sm:text-[17px] font-medium uppercase leading-tight capitalize">
                                                        {{ $team->position }}
                                                    </p>
                                                </div>
                                            </article>
                                        @endforeach
                                    </div>
                                </section>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    </main>
@stop
