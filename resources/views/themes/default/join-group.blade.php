@extends('themes.default.common.master')
@section('title', 'Plan Your Custom Trip')
@section('meta_keyword', '')
@section('meta_description', 'SATORI ADVENTURES FIRMLY BELIEVES IN PROVIDING THE HIGHEST QUALITY OF SERVICE IN
    TREKKING')
@section('content')

    <main id="main-content" class="bg-[#f5f8fa]">

        {{-- Old banner (kept for quick rollback)
        <section class="relative h-[220px] sm:h-[260px] lg:h-[285px] overflow-hidden" aria-labelledby="about-page-title">
            <img src="{{ asset('theme-assets/about-banner.jpg') }}" alt="Satori Adventures trekking team in the Himalayas"
                width="1920" height="600" fetchpriority="high" decoding="async"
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
                            Fixed Departures | Satori Adventures</h1>
                        <p class="mt-2 text-white text-xs sm:text-sm md:text-[15px] lg:text-[17px] font-semibold capitalize tracking-wide leading-snug break-words"
                            style="color:white !important;">Transparent dates & prices. Limited seats. Join a group with expert Sherpa leadership.</p>
                    </div>
                    <!-- Breadcrumb -->
                    <nav aria-label="Breadcrumb"
                        class="flex shrink-0 items-center gap-2 bg-[var(--text-primary)] text-sm md:text-[16px] lg:text-[17px] capitalize font-medium text-white backdrop-blur-sm px-3 sm:px-4 py-2 rounded-md whitespace-nowrap max-w-fit overflow-hidden">
                        <a href="{{ url('/') }}" class="transition-colors hover:text-white/80 shrink-0">
                            Home
                        </a>
                        <span class="shrink-0">/</span>
                        <span class="hover:text-white/80 truncate">
                            FIXED DEPARTURES
                        </span>
                    </nav>
                </div>
            </div>
        </section>
        --}}
        {{-- New responsive banner (uncropped on mobile, identical overlay on sm+/desktop) --}}
        <section class="relative bg-[#071c2d] sm:bg-transparent sm:h-[260px] lg:h-[285px] overflow-hidden" aria-labelledby="about-page-title">
            <img src="{{ asset('theme-assets/about-banner.jpg') }}" alt="Satori Adventures trekking team in the Himalayas"
                width="1920" height="600" fetchpriority="high" decoding="async"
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
                            Fixed Departures | Satori Adventures</h1>
                        <p class="mt-2 text-white text-xs sm:text-sm md:text-[15px] lg:text-[17px] font-semibold capitalize tracking-wide leading-snug break-words"
                            style="color:white !important;">Transparent dates & prices. Limited seats. Join a group with expert Sherpa leadership.</p>
                    </div>
                    <!-- Breadcrumb -->
                    <nav aria-label="Breadcrumb"
                        class="flex shrink-0 items-center gap-2 bg-[var(--text-primary)] text-sm md:text-[16px] lg:text-[17px] capitalize font-medium text-white backdrop-blur-sm px-3 sm:px-4 py-2 rounded-md whitespace-nowrap max-w-fit overflow-hidden">
                        <a href="{{ url('/') }}" class="transition-colors hover:text-white/80 shrink-0">
                            Home
                        </a>
                        <span class="shrink-0">/</span>
                        <span class="hover:text-white/80 truncate">
                            FIXED DEPARTURES
                        </span>
                    </nav>
                </div>
            </div>
        </section>

        <!-- FIXED DEPARTURES -->
        <section class="relative py-10 sm:py-12" aria-labelledby="fixed-departures-title">
            <div class="mx-auto max-w-8xl px-5 sm:px-8 lg:px-12 xl:px-16">

                <!-- PAGE HEADER  -->
                <div class="mb-4 sm:mb-2 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                    <!-- <div>
                        <div class="flex items-center gap-2">
                            <span class="h-20 sm:h-14 w-2 bg-[var(--teal-brand)]">
                            </span>
                            <span>
                                <h1 id="fixed-departures-title" class="text-2xl font-bold uppercase tracking-tight text-[var(--primary-dark)] sm:text-3xl lg:text-[33px]">
                                    FIXED DEPARTURES
                                </h1>
                                <p class="max-w-3xl text-base leading-6 text-black sm:text-[17px]">
                                    Transparent dates & prices. Limited seats. Join a group with expert Sherpa leadership.
                                </p>
                            </span>
                        </div>
                    </div> -->
                    <!-- Mobile Filter Button -->
                    <button type="button" id="open-filters"
                        class="inline-flex h-11 items-center justify-center gap-2 rounded-xl bg-[var(--primary-dark)] px-5 text-xs font-black uppercase tracking-wide text-white shadow-sm transition hover:bg-[var(--teal-brand)] lg:hidden">
                        <i class="fa-solid fa-sliders"></i>
                        FILTER DEPARTURES
                    </button>
                </div>

                <!-- MAIN CONTENT -->
                <div class="grid grid-cols-1 gap-7 lg:grid-cols-[300px_minmax(0,1fr)]">

                    <!-- FILTER SIDEBAR -->
                    <aside id="filter-sidebar"
                        class="hidden h-fit self-start rounded-lg border border-slate-200 bg-white p-5 shadow-sm lg:sticky lg:top-24 lg:block"
                        aria-label="Departure filters">
                        <div class="mb-4 flex items-center justify-between">
                            <h2 class="mt-1 text-xl sm:text-[22px] font-bold text-[var(--primary-dark)]">
                                FILTERS
                            </h2>
                            <button type="button" id="reset-filters-desktop"
                                class="inline-flex h-8 items-center justify-center gap-2 rounded-md border border-slate-300 bg-white px-2 text-sm font-semibold uppercase tracking-wide text-[var(--text-primary)] shadow-sm transition-all duration-200 hover:border-[var(--teal-brand)] hover:bg-[var(--teal-brand)] hover:text-white hover:shadow-md focus:outline-none focus:ring-2 focus:ring-[var(--teal-brand)] focus:ring-offset-2 active:scale-[0.98]">
                                <i class="fa-solid fa-rotate-left text-xs" aria-hidden="true"></i>
                                RESET
                            </button>
                        </div>
                        <!-- Category -->
                        <div class="space-y-1">
                            <label for="filter-category"
                                class="text-base sm:text-lg font-semibold text-[var(--text-primary)]">
                                Category
                            </label>
                            <select id="filter-category"
                                class="filter-input h-10 w-full rounded-md border border-slate-200 bg-white px-3 text-base text-black outline-none transition focus:border-[var(--teal-brand)] focus:ring-2 focus:ring-cyan-100">
                                <option value="">All</option>
                                @foreach ($schedules->pluck('trip.activities')->flatten()->unique('id')->sortBy('title') as $activity)
                                    <option value="{{ strtolower($activity->title) }}">
                                        {{ $activity->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <!-- Region -->
                        {{-- <div class="mt-2 xl:mt-1 space-y-1">
                            <label for="filter-region"
                                class="text-base sm:text-lg font-semibold text-[var(--text-primary)]">
                                Region
                            </label>
                            <select id="filter-region"
                                class="filter-input h-10 w-full rounded-md border border-slate-200 bg-white px-3 text-base text-black outline-none transition focus:border-[var(--teal-brand)] focus:ring-2 focus:ring-cyan-100">
                                <option value="">
                                    Any
                                </option>
                                <option value="Manaslu">
                                    Manaslu
                                </option>
                                <option value="Tibet">
                                    Tibet
                                </option>
                                <option value="Dhaulagiri">
                                    Dhaulagiri
                                </option>
                                <option value="Annapurna">
                                    Annapurna
                                </option>
                            </select>
                        </div> --}}
                        <!-- Difficulty -->
                        <div class="mt-2 xl:mt-1 space-y-1">
                            <label for="filter-difficulty"
                                class="text-base sm:text-lg font-semibold text-[var(--text-primary)]">
                                Difficulty
                            </label>
                            <select id="filter-difficulty"
                                class="filter-input h-10 w-full rounded-md border border-slate-200 bg-white px-3 text-base text-black outline-none transition focus:border-[var(--teal-brand)] focus:ring-2 focus:ring-cyan-100">
                                <option value="">Any</option>
                                @for ($i = 1; $i <= 5; $i++)
                                    <option value="{{ $i }}">{{ $i }} / 5</option>
                                @endfor
                            </select>
                        </div>
                        <!-- Duration -->
                        <div class="mt-2 xl:mt-1">
                            <label class="text-base sm:text-lg font-semibold text-[var(--text-primary)]">
                                Duration (days)
                            </label>
                            <div class="mt-2 grid grid-cols-[1fr_auto_1fr] items-center gap-2">
                                <input type="number" id="duration-min" value="1" min="1"
                                    class="filter-input h-10 min-w-0 rounded-xl border border-slate-200 px-3 text-base text-black outline-none focus:border-[var(--teal-brand)]">
                                <span class="text-base text-black">to</span>
                                <input type="number" id="duration-max" value="100" min="1"
                                    class="filter-input h-11 min-w-0 rounded-xl border border-slate-200 px-3 text-base text-black outline-none focus:border-[var(--teal-brand)]">
                            </div>
                        </div>
                        <!-- Budget -->
                        <div class="mt-2 xl:mt-1">
                            <label class="text-base font-semibold text-[var(--text-primary)] sm:text-lg">Budget
                                (USD)</label>
                            <div class="mt-2 grid grid-cols-[1fr_auto_1fr] items-center gap-2">
                                <input type="number" id="budget-min" value="0" min="0"
                                    class="filter-input h-10 min-w-0 rounded-xl border border-slate-200 px-3 text-base text-black outline-none focus:border-[var(--teal-brand)]">
                                <span class="text-base text-black">to</span>
                                <input type="number" id="budget-max" value="50000" min="0"
                                    class="filter-input h-10 min-w-0 rounded-xl border border-slate-200 px-3 text-base text-black outline-none focus:border-[var(--teal-brand)]">
                            </div>
                        </div>
                        <!-- Seats -->
                        <label class="mt-3 xl:mt-2 flex cursor-pointer items-center gap-2 text-sm text-slate-700">
                            <input type="checkbox" id="seats-only"
                                class="h-4 w-4 rounded border-slate-300 text-[var(--teal-brand)] focus:ring-[var(--teal-brand)]">
                            <span class="text-sm text-black sm:text-base">Seats available</span>
                        </label>
                        <!-- Apply -->
                        <button type="button" id="apply-filters-desktop"
                            class="mt-4 xl:mt-3 inline-flex h-10 w-full items-center justify-center rounded-xl bg-[var(--teal-brand)] px-4 text-xs font-black uppercase tracking-wide text-white shadow-sm transition hover:bg-[var(--primary-dark)]">
                            APPLY FILTERS
                        </button>
                    </aside>

                    <!-- DEPARTURES AREA  -->
                    <div class="min-w-0">
                        <!-- Search / Sort / View -->
                        <div class="rounded-lg border border-slate-200 bg-white p-3 shadow-sm sm:p-4">
                            <div class="grid grid-cols-1 gap-3 md:grid-cols-[minmax(0,1fr)_180px_auto]">
                                <!-- Search -->
                                <div class="relative">
                                    <i
                                        class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-base text-[var(--text-primary)]"></i>
                                    <input type="search" id="departure-search"
                                        placeholder="Search peaks, routes, regions..."
                                        class="h-11 w-full rounded-xl border border-slate-200 bg-white pl-10 pr-4 text-sm text-black outline-none transition placeholder:text-black focus:border-[var(--teal-brand)] focus:ring-2 focus:ring-cyan-100 sm:text-base">
                                </div>

                                <!-- Sort -->
                                <select id="departure-sort"
                                    class="h-11 rounded-xl border border-slate-200 bg-white px-3 text-sm text-black outline-none focus:border-[var(--teal-brand)] sm:text-base">
                                    <option value="soonest">Soonest first</option>
                                    <option value="latest">Latest first</option>
                                    <option value="price-low">Price: Low to High</option>
                                    <option value="price-high">Price: High to Low</option>
                                    <option value="duration-low">Shortest duration</option>
                                </select>

                                <!-- View -->
                                <div class="hidden h-11 rounded-xl border border-slate-200 bg-slate-50 p-1 md:flex">
                                    <button type="button" id="grid-view"
                                        class="view-button flex flex-1 items-center justify-center gap-2 rounded-lg bg-[var(--teal-brand)] px-3 text-sm font-medium text-white sm:text-base">
                                        <i class="fa-solid fa-grip" aria-hidden="true"></i>
                                        <span>Grid</span>
                                    </button>
                                    <button type="button" id="list-view"
                                        class="view-button flex flex-1 items-center justify-center gap-2 rounded-lg px-3 text-sm font-medium text-[var(--text-primary)] sm:text-base">
                                        <i class="fa-solid fa-list" aria-hidden="true"></i>
                                        <span>List</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Result Header -->
                        <div class="mb-3 mt-4 flex items-center justify-between">
                            <p id="results-count" class="text-sm font-semibold text-slate-700 sm:text-base">
                                {{ $schedules->total() }} departures found</p>
                            <span
                                class="hidden text-sm font-semibold uppercase tracking-wide text-slate-700 sm:block">Fixed group departures</span>
                        </div>

                        <!-- Cards -->
                        <div id="departures-grid" class="grid grid-cols-1 gap-5 sm:gap-6 md:grid-cols-2 xl:grid-cols-3">
                            @foreach ($schedules as $schedule)
                                @php
                                    $departure = $schedule->trip;
                                    $effectivePrice = ($schedule->discount_price && $schedule->discount_price > 0)
                                        ? $schedule->discount_price
                                        : $schedule->price;
                                @endphp

                                @if($departure)
                                    <article
                                        class="departure-card group flex min-w-0 w-full flex-col overflow-hidden rounded-[12px] border border-slate-200 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl"
                                        data-id="{{ $schedule->id }}"
                                        data-name="{{ strtolower($departure->trip_title ?? '') }}"
                                        data-search="{{ strtolower(implode(' ', array_filter([
                                            $departure->trip_title ?? '',
                                            $departure->peak_name ?? '',
                                            $departure->route ?? '',
                                            $departure->location ?? '',
                                        ]))) }}"
                                        data-category="{{ strtolower($departure->activities->first()?->title ?? '') }}"
                                        data-region="{{ strtolower($departure->location ?? '') }}"
                                        data-difficulty="{{ (int) ($departure->trip_grade ?? 0) }}"
                                        data-duration="{{ $schedule->end_date ? \Carbon\Carbon::parse($schedule->start_date)->diffInDays(\Carbon\Carbon::parse($schedule->end_date)) + 1 : 0 }}"
                                        data-price="{{ $effectivePrice }}"
                                        data-seats="{{ max(0, (int) $schedule->seats - (int) $schedule->reserved_seats) }}">

                                        <!-- IMAGE -->
                                        <div class="departure-image relative h-[190px] w-full shrink-0 overflow-hidden sm:h-[215px]">
                                            <img src="{{ $departure->thumbnail ? asset('uploads/thumbnails/' . $departure->thumbnail) : asset('theme-assets/thumbnail.jpg') }}" alt="{{ $departure->trip_title }}" loading="lazy" decoding="async" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105">

                                            <div class="absolute inset-0 bg-gradient-to-t from-black/25 via-transparent to-transparent">
                                            </div>
                                            
                                            @if($schedule->price > 0 && $schedule->discount_price > 0 && $schedule->discount_price < $schedule->price)
                                                @php
                                                    $discountPercent = round((($schedule->price - $schedule->discount_price) / $schedule->price) * 100);
                                                @endphp
                                                <span
                                                    class="absolute left-3 top-3 rounded-full bg-[var(--primary-dark)] px-2 py-1 text-xs font-semibold uppercase tracking-wide text-white shadow-lg sm:left-4 sm:top-4 sm:px-2.5 sm:py-1.5 sm:text-sm"
                                                    aria-label="{{ $discountPercent }}% off">
                                                    {{ $discountPercent }}% Off
                                                </span>
                                            @endif

                                            <span
                                                class="absolute right-3 top-3 inline-flex items-center gap-1.5 rounded-full bg-white px-2 py-1 text-xs font-semibold text-[var(--teal-brand)] shadow-lg sm:right-4 sm:top-4 sm:px-2.5 sm:py-1.5 sm:text-sm"
                                                aria-label="Rated 4 out of 5">
                                                <i class="fa-solid fa-star text-xs text-amber-500 sm:text-sm"></i>
                                                4.0
                                            </span>
                                            <span
                                                class="absolute bottom-3 left-3 inline-flex max-w-[calc(100%-1.5rem)] items-center gap-1.5 rounded-full bg-black/60 px-2.5 py-1.5 text-xs font-semibold text-white backdrop-blur-sm sm:bottom-4 sm:left-4 sm:px-3 sm:text-sm">
                                                <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-emerald-400"></span>
                                                <span class="truncate">{{ $schedule->seats }} seats remaining</span>
                                            </span>
                                        </div>

                                        <!-- CARD CONTENT -->
                                        <div class="departure-content flex min-w-0 flex-1 flex-col p-4 sm:p-6">

                                            <!-- CATEGORY + TITLE -->
                                            <div class="mb-2 min-w-0 sm:mb-3">
                                                <p
                                                    class="mb-1 truncate text-xs font-bold uppercase tracking-[0.15em] text-black sm:text-sm">
                                                    {{ $departure->activities->first()?->title }}
                                                </p>
                                                <h3
                                                    class="break-words text-[18px] font-bold uppercase leading-tight text-[var(--teal-brand)] sm:text-[22px]">
                                                    {{ $departure->trip_title }}
                                                </h3>
                                            </div>
                                            <!-- STAR RATING BELOW TITLE -->
                                            <div class="departure-rating mb-3 flex items-center gap-0.5 text-xs text-amber-500 sm:mb-4 sm:text-sm"
                                                aria-label="Rated 5 out of 5">
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                            </div>
                                            <!-- DETAILS -->
                                            <div class="departure-details min-w-0 space-y-2.5 text-[13px] font-semibold text-slate-800 sm:space-y-3 sm:text-[15px]">
                                                <!-- DURATION | DEPARTURE -->
                                                <div
                                                    class="departure-row grid min-w-0 grid-cols-2 gap-3 border-b border-slate-100 pb-2 sm:gap-2 sm:pb-3">
                                                    <!-- DURATION -->
                                                    <div class="departure-info flex min-w-0 items-center gap-2 sm:gap-2.5">
                                                        <span
                                                            class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-cyan-50 text-[var(--teal-brand)] sm:h-8 sm:w-8">
                                                            <i class="fa-solid fa-stopwatch text-xs sm:text-sm"></i>
                                                        </span>
                                                        <div class="min-w-0 flex-1">
                                                            <span
                                                                class="block text-xs font-medium uppercase tracking-wide text-black sm:text-sm">
                                                                Duration
                                                            </span>
                                                            <span class="block truncate">
                                                                {{ $schedule->end_date ? \Carbon\Carbon::parse($schedule->start_date)->diffInDays(\Carbon\Carbon::parse($schedule->end_date)) + 1 : 'N/A' }} {{ $schedule->end_date ? 'Days' : '' }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <!-- DEPARTURE -->
                                                    <div class="departure-info flex min-w-0 items-center gap-2 sm:gap-2.5">
                                                        <span
                                                            class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-cyan-50 text-[var(--teal-brand)] sm:h-8 sm:w-8">
                                                            <i class="fa-solid fa-calendar-days text-xs sm:text-sm"></i>
                                                        </span>
                                                        <div class="min-w-0 flex-1">
                                                            <span
                                                                class="block text-xs font-medium uppercase tracking-wide text-black sm:text-sm">
                                                                Departure
                                                            </span>
                                                            <span
                                                                class="block text-[13px] font-semibold leading-tight text-slate-800 sm:text-[14px] 2xl:text-[15px]">
                                                                {{ $schedule->start_date ? \Carbon\Carbon::parse($schedule->start_date)->format('M d, Y') : 'N/A' }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- ALTITUDE | PRICE -->
                                                <div class="departure-row flex min-w-0 items-start justify-between gap-2 sm:gap-3">

                                                    <!-- ALTITUDE -->
                                                    <div class="departure-info flex shrink-0 items-center gap-2 sm:gap-2.5">
                                                        <span
                                                            class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-cyan-50 text-[var(--teal-brand)] sm:h-8 sm:w-8">
                                                            <i class="fa-solid fa-mountain text-xs sm:text-sm"></i>
                                                        </span>
                                                        <div class="min-w-0">
                                                            <span
                                                                class="block text-xs font-medium uppercase tracking-wide text-black sm:text-sm">
                                                                Altitude
                                                            </span>
                                                            <span class="block truncate">
                                                                {{ $departure->max_altitude }}m
                                                            </span>
                                                        </div>
                                                    </div>

                                                    <!-- PRICE -->
                                                    <div class="departure-price min-w-0 text-right">
                                                        <span class="block text-xs font-medium uppercase tracking-wide text-black sm:text-sm">
                                                            Price
                                                        </span>
                                                        @if($schedule->discount_price && $schedule->discount_price > 0)
                                                            <div
                                                                class="flex flex-wrap items-baseline justify-end gap-x-1.5 gap-y-0.5 text-sm sm:text-base">
                                                                <span class="whitespace-nowrap font-bold text-[var(--primary-dark)] line-through decoration-[var(--text-red)]">${{ number_format($schedule->price) }}</span>
                                                                <span class="whitespace-nowrap font-bold text-[var(--text-red)]">{{ number_format($schedule->discount_price) }}</span>
                                                                <span class="whitespace-nowrap text-xs font-medium text-black sm:text-sm">per person</span>
                                                            </div>
                                                        @else
                                                            <div
                                                                class="flex flex-wrap items-baseline justify-end gap-x-1 gap-y-0.5 text-sm sm:text-base">
                                                                <span class="whitespace-nowrap font-bold text-[var(--primary-dark)]">${{ number_format($schedule->price) }}</span>
                                                                <span class="whitespace-nowrap text-xs font-medium text-black sm:text-sm">per person</span>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- ACTION BUTTONS -->
                                            <div class="mt-auto pt-3 sm:pt-4">
                                                <div
                                                    class="departure-actions flex min-w-0 items-stretch gap-2 border-t border-slate-100 pt-3 sm:pt-4">
                                                    <a href="{{ route('trip.tripdetail',$departure->uri )}}"
                                                        class="departure-button inline-flex h-10 min-w-0 flex-1 items-center justify-center rounded-lg border-2 border-[var(--teal-brand)] px-2 py-1 text-xs font-bold uppercase tracking-wide text-[var(--teal-brand)] transition-all duration-200 hover:bg-[var(--teal-brand)] hover:text-white sm:px-3 sm:text-sm">
                                                        Details
                                                    </a>
                                                    <a href="{{ route('page.book-now', ['schedule' => $schedule->id]) }}"
                                                        class="departure-button inline-flex h-10 min-w-0 flex-1 items-center justify-center gap-1.5 rounded-lg border-2 border-[var(--teal-brand)] bg-[var(--teal-brand)] px-2 py-1 text-xs font-bold uppercase tracking-wide text-white transition-all duration-200 hover:bg-[var(--primary-dark)] sm:gap-2 sm:px-3 sm:text-sm">
                                                        Book Now
                                                        <i class="fa-solid fa-arrow-right text-[10px] sm:text-sm"></i>
                                                    </a>
                                                </div>
                                            </div>

                                        </div>

                                    </article>
                                @endif
                            @endforeach
                        </div>
                        <div id="departure-pagination" class="mt-8">
                            {{ $schedules->links('themes.default.common.pagination') }}
                        </div>

                        <!-- Empty State -->
                        <div id="empty-state"
                            class="hidden rounded-lg border border-dashed border-slate-300 bg-white px-6 py-16 text-center">
                            <div
                                class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#e8f4f7] text-[var(--teal-brand)]">
                                <i class="fa-solid fa-mountain-sun text-xl">
                                </i>
                            </div>
                            <h3 class="mt-4 text-lg font-semibold text-[var(--primary-dark)]">
                                No departures found
                            </h3>
                            <p class="mx-auto mt-2 max-w-md text-sm text-slate-500">
                                Try changing your search or filter options to find another fixed departure.
                            </p>
                            <button type="button" id="empty-reset"
                                class="mt-5 rounded-xl bg-[var(--teal-brand)] px-5 py-2.5 text-xs font-black uppercase text-white">
                                RESET FILTERS
                            </button>
                        </div>

                    </div>
                </div>
            </div>
        </section>

        <!-- MOBILE FILTER DRAWER -->
        <div id="filter-overlay" class="fixed inset-0 z-[80] hidden bg-slate-950/50 backdrop-blur-sm"></div>

        <aside id="mobile-filter"
            class="fixed inset-y-0 right-0 z-[90] hidden w-[88%] max-w-sm overflow-y-auto bg-white shadow-2xl"
            aria-label="Mobile departure filters">
            <div class="sticky top-0 z-10 flex items-center justify-between border-b border-slate-200 bg-white px-5 py-4">
                <div>
                    <p class="text-xs font-black uppercase tracking-wider text-[var(--teal-brand)]">FIND YOUR EXPEDITION
                    </p>
                    <h2 class="mt-1 text-lg font-black text-[var(--primary-dark)]">FILTERS</h2>
                </div>
                <button type="button" id="close-filters"
                    class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-100 text-slate-600">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div class="space-y-5 p-5">
                <div class="space-y-1">
                    <label class="text-base font-semibold text-[var(--text-primary)] sm:text-lg">Category</label>
                    <select id="mobile-category"
                        class="mobile-filter-input h-11 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none">
                        <option value="">All</option>
                        <option value="8000m Peaks">8000m Peaks</option>
                        <option value="7000m Peaks">7000m Peaks</option>
                    </select>
                </div>
                <div class="space-y-1">
                    <label class="text-base font-semibold text-[var(--text-primary)] sm:text-lg">Region</label>
                    <select id="mobile-region"
                        class="mobile-filter-input h-11 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none">
                        <option value="">Any</option>
                        <option value="Manaslu">Manaslu</option>
                        <option value="Tibet">Tibet</option>
                        <option value="Dhaulagiri">Dhaulagiri</option>
                        <option value="Annapurna">Annapurna</option>
                    </select>
                </div>
                <div class="space-y-1">
                    <label class="text-base font-semibold text-[var(--text-primary)] sm:text-lg">Difficulty</label>
                    <select id="mobile-difficulty"
                        class="mobile-filter-input h-11 w-full rounded-xl border border-slate-200 px-3 text-sm outline-none">
                        <option value="">Any</option>
                        <option value="Hard">Hard</option>
                        <option value="Extreme">Extreme</option>
                    </select>
                </div>
                <div>
                    <label class="text-base font-semibold text-[var(--text-primary)] sm:text-lg">Duration</label>
                    <div class="mt-2 grid grid-cols-[1fr_auto_1fr] items-center gap-2">
                        <input type="number" id="mobile-duration-min" value="1"
                            class="mobile-filter-input h-11 min-w-0 rounded-xl border border-slate-200 px-3 text-sm outline-none">
                        <span class="text-xs text-slate-400">to</span>
                        <input type="number" id="mobile-duration-max" value="100"
                            class="mobile-filter-input h-11 min-w-0 rounded-xl border border-slate-200 px-3 text-sm outline-none">
                    </div>
                </div>
                <div>
                    <label class="text-base font-semibold text-[var(--text-primary)] sm:text-lg">Budget (USD)</label>
                    <div class="mt-2 grid grid-cols-[1fr_auto_1fr] items-center gap-2">
                        <input type="number" id="mobile-budget-min" value="0"
                            class="mobile-filter-input h-11 min-w-0 rounded-xl border border-slate-200 px-3 text-sm outline-none">
                        <span class="text-xs text-slate-400">to</span>
                        <input type="number" id="mobile-budget-max" value="50000"
                            class="mobile-filter-input h-11 min-w-0 rounded-xl border border-slate-200 px-3 text-sm outline-none">
                    </div>
                </div>
                <label class="flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" id="mobile-seats-only" class="h-4 w-4 rounded border-slate-300">
                    Seats available
                </label>
                <button type="button" id="apply-mobile-filters"
                    class="h-11 w-full rounded-xl bg-[var(--teal-brand)] text-xs font-black uppercase text-white">APPLY
                    FILTERS</button>
                <button type="button" id="reset-mobile-filters"
                    class="h-11 w-full rounded-xl border border-slate-200 bg-slate-50 text-xs font-black uppercase text-slate-600">RESET</button>
            </div>
        </aside>

    </main>

@stop
