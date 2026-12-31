@extends('themes.default.common.master')
@section('title', 'Client Reviews')
@section('meta_keyword', '')
@section('meta_description', 'Read authentic traveler reviews and experiences from climbers, trekkers and adventurers who have traveled with Satori Adventures.')
@section('content')

    <main id="main-content" class="bg-[#f6f9fb] text-slate-800" aria-label="Traveler reviews">

        {{-- Old banner (kept for quick rollback)
        <section class="relative h-[220px] sm:h-[260px] lg:h-[285px] overflow-hidden" aria-labelledby="Review -page-title">
            <img src="{{ asset('theme-assets/about-banner.jpg') }}" alt="Satori Adventures Client Reviews" width="1920" height="600"
                fetchpriority="high" decoding="async" class="absolute inset-0 w-full h-full object-cover object-center">
            <div class="absolute inset-0 bg-gradient-to-t from-[#071c2d]/95 via-[#071c2d]/45 to-[#071c2d]/10"
                aria-hidden="true"></div>
            <div
                class="relative z-10 h-full max-w-8xl mx-auto px-4 sm:px-6 md:px-8 lg:px-12 xl:px-16 flex items-end pb-6 sm:pb-8 lg:pb-10">
                <div class="w-full flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 sm:gap-6">
                    <!-- Page Title & Description -->
                    <div class="min-w-0 max-w-6xl">
                        <h1 id="about-page-title"
                            class="text-white text-2xl sm:text-3xl md:text-4xl lg:text-[54px] font-bold uppercase tracking-tight leading-none break-words">
                            Traveler Reviews
                        </h1>
                        <p class="mt-2 text-white text-xs sm:text-sm md:text-[15px] lg:text-[17px] font-semibold capitalize tracking-wide leading-snug break-words"
                            style="color:white !important;">
                            Read what climbers and trekkers say about Satori Adventures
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
                            TRAVELER REVIEWS
                        </span>
                    </nav>
                </div>
            </div>
        </section>
        --}}
        {{-- New responsive banner (uncropped on mobile, identical overlay on sm+/desktop) --}}
        <section class="relative bg-[#071c2d] sm:bg-transparent sm:h-[260px] lg:h-[285px] overflow-hidden" aria-labelledby="Review -page-title">
            <img src="{{ asset('theme-assets/about-banner.jpg') }}" alt="Satori Adventures Client Reviews" width="1920" height="600"
                fetchpriority="high" decoding="async" class="block w-full h-auto sm:absolute sm:inset-0 sm:h-full sm:object-cover sm:object-center">
            <div class="hidden sm:block sm:absolute sm:inset-0 bg-gradient-to-t from-[#071c2d]/95 via-[#071c2d]/45 to-[#071c2d]/10"
                aria-hidden="true"></div>
            <div
                class="relative z-10 sm:h-full max-w-8xl mx-auto px-4 py-4 sm:py-0 sm:px-6 md:px-8 lg:px-12 xl:px-16 sm:flex sm:items-end sm:pb-8 lg:pb-10">
                <div class="w-full flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 sm:gap-6">
                    <!-- Page Title & Description -->
                    <div class="min-w-0 max-w-6xl">
                        <h1 id="about-page-title"
                            class="text-white text-2xl sm:text-3xl md:text-4xl lg:text-[54px] font-bold uppercase tracking-tight leading-none break-words">
                            Traveler Reviews
                        </h1>
                        <p class="mt-2 text-white text-xs sm:text-sm md:text-[15px] lg:text-[17px] font-semibold capitalize tracking-wide leading-snug break-words"
                            style="color:white !important;">
                            Read what climbers and trekkers say about Satori Adventures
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
                            TRAVELER REVIEWS
                        </span>
                    </nav>
                </div>
            </div>
        </section>

        <section class="py-8 sm:py-10 lg:py-12">
            <div class="max-w-8xl mx-auto px-5 sm:px-8 lg:px-12 xl:px-16">

                <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                    <div class="grid grid-cols-1 lg:grid-cols-[280px_minmax(0,1fr)_260px]">
                        <!-- OVERALL RATING -->
                        @php
                            $totalReviews = $reviews->count();
                            $averageRating = $totalReviews > 0 ? round($reviews->avg('rating'), 1) : 0;
                            $fullStars = (int) floor($averageRating);
                        @endphp
                        <div class="border-b border-slate-200 p-5 text-center lg:border-b-0 lg:border-r sm:p-6">
                            <p class="text-base font-bold uppercase tracking-[0.16em] text-black">
                                Overall Rating
                            </p>
                            <div class="mt-2 text-4xl font-bold leading-none text-[var(--text-primary)] sm:text-5xl">
                                {{ number_format($averageRating, 1) }}
                            </div>
                            <div class="mt-2 flex justify-center gap-1 text-lg text-[#f59e0b]">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="{{ $i <= $fullStars ? 'fa-solid' : 'fa-regular' }} fa-star"></i>
                                @endfor
                            </div>
                            <p class="mt-2 text-base text-black/90">
                                Based on
                                <strong class="text-black">
                                    {{ $totalReviews }} reviews
                                </strong>
                            </p>
                        </div>

                        <!-- RATING BREAKDOWN -->
                        <div class="p-5 sm:p-6">
                            <div class="space-y-3">
                                @for ($rating = 5; $rating >= 1; $rating--)
                                    @php
                                        $count = $reviews->where('rating', $rating)->count();
                                        $percentage = $totalReviews > 0 ? ($count / $totalReviews) * 100 : 0;
                                    @endphp
                                    <button type="button" data-rating-filter="{{ $rating }}"
                                        class="rating-filter group flex w-full items-center gap-3 text-left">
                                        <span class="w-10 shrink-0 text-base font-bold text-[var(--text-primary)]">
                                            {{ $rating }}
                                            <i class="fa-solid fa-star ml-0.5 text-xs text-[#f59e0b]">
                                            </i>
                                        </span>
                                        <span class="h-2 flex-1 overflow-hidden rounded-full bg-black/30">
                                            <span
                                                class="block h-full rounded-full bg-[var(--region-heading)] transition-all duration-500 group-hover:bg-[#006f91]"
                                                style="width: {{ $percentage }}%">
                                            </span>
                                        </span>
                                        <span class="w-8 text-right text-base font-semibold text-black">
                                            {{ $count }}
                                        </span>
                                    </button>
                                @endfor
                            </div>
                        </div>

                        <!-- WRITE REVIEW -->
                        <div
                            class="flex flex-col justify-center border-t border-slate-200 bg-[#f8fbfc] p-5 sm:p-6 lg:border-l lg:border-t-0">
                            <div class="text-center">
                                <div
                                    class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-[#dff1f6] text-[var(--teal-brand)]">
                                    <i class="fa-solid fa-pen-to-square text-lg">
                                    </i>
                                </div>
                                <h2 class="mt-2 text-lg font-black uppercase text-[var(--text-primary)]">
                                    Share Your Experience
                                </h2>
                                <p class="mt-1 text-sm leading-5 text-black">
                                    Traveled with us? Tell future adventurers about your experience.
                                </p>
                                <button type="button" id="open-client-review-form"
                                    class="mt-4 inline-flex h-10 w-full items-center justify-center gap-2 rounded-lg bg-[#06243a] px-5 text-sm font-semibold uppercase tracking-wide text-white shadow-sm transition hover:bg-[var(--region-heading)]">
                                    <i class="fa-solid fa-star text-[#f59e0b]">
                                    </i>
                                    Write a Review
                                </button>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="mt-8 rounded-xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
                    <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">

                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-[minmax(200px,1fr)_170px_170px] lg:flex lg:items-center">
                            {{-- Search --}}
                            <label class="relative block">
                                <span class="sr-only">
                                    Search reviews
                                </span>
                                <i
                                    class="fa-solid fa-magnifying-glass pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-sm text-[var(--text-primary)]">
                                </i>
                                <input type="search" id="review-search" placeholder="Search reviews..."
                                    class="h-11 w-full rounded-lg border border-slate-200 bg-white pl-10 pr-4 text-sm sm:text-base font-medium text-black outline-none transition placeholder:text-[var(--text-primary)] focus:border-[var(--region-heading)] focus:ring-2 focus:ring-[var(--region-heading)]/10 lg:w-[260px] xl:w-[280px]">
                            </label>

                            {{-- Filter country --}}
                            @php
                                $reviewCountries = $reviews
                                    ->pluck('country')
                                    ->map(fn ($country) => trim((string) $country))
                                    ->filter()
                                    ->unique(fn ($country) => strtolower($country))
                                    ->sort(fn ($a, $b) => strcasecmp($a, $b));
                            @endphp
                            <select id="country-select"
                                class="h-11 rounded-lg border border-slate-200 bg-white px-4 text-sm sm:text-base font-medium text-[var(--text-primary)] outline-none transition focus:border-[var(--region-heading)] focus:ring-2 focus:ring-[var(--region-heading)]/10">
                                <option value="all">All countries</option>
                                @foreach ($countries as $country)
                                    <option value="{{ $country }}">{{ $country }}</option>
                                @endforeach
                            </select>

                            {{-- Filter star --}}
                            <select id="rating-select"
                                class="h-11 rounded-lg border border-slate-200 bg-white px-4 text-sm sm:text-base font-medium text-[var(--text-primary)] outline-none transition focus:border-[var(--region-heading)] focus:ring-2 focus:ring-[var(--region-heading)]/10">
                                <option value="all">All ratings</option>
                                <option value="5">★★★★★ 5 stars</option>
                                <option value="4">★★★★ 4 stars</option>
                                <option value="3">★★★ 3 stars</option>
                                <option value="2">★★ 2 stars</option>
                                <option value="1">★ 1 star</option>
                            </select>

                        </div>

                        <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                            
                            <div class="flex items-center gap-2">
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="button"
                                    id="reset-review-filters"
                                    class="flex h-11 items-center justify-center gap-2 rounded-lg bg-white/50 px-4 text-sm font-semibold text-slate-700 transition-colors hover:bg-slate-200"
                                    title="Reset review filters">
                                    <i class="fa fa-refresh"></i>
                                    Reset
                                </button>
                                <button type="button"
                                    class="review-source-toggle flex h-11 w-11 items-center justify-center rounded-lg bg-sky-100 transition-all hover:bg-sky-200/80"
                                    data-review-source="google" aria-label="Show Google reviews" aria-pressed="false"
                                    title="Google reviews">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" aria-hidden="true">
                                        <path fill="#4285F4"
                                            d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" />
                                        <path fill="#34A853"
                                            d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" />
                                        <path fill="#FBBC05"
                                            d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" />
                                        <path fill="#EA4335"
                                            d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" />
                                    </svg>
                                </button>
                                <button type="button"
                                    class="review-source-toggle flex h-11 w-11 items-center justify-center rounded-lg bg-[#D9D9D9] transition-all hover:bg-slate-200"
                                    data-review-source="tripadvisor" aria-label="Show TripAdvisor reviews"
                                    aria-pressed="false" title="TripAdvisor reviews">
                                    <img src="{{asset('theme-assets/img/logo/icon-trip-advisor.webp')}}" alt="TripAdvisor" loading="lazy"
                                        class="h-5 w-5 object-contain">
                                </button>
                            </div>

                            {{-- Sort --}}
                            <div class="flex items-center gap-2.5">
                                <label for="review-sort"
                                    class="whitespace-nowrap text-sm sm:text-base font-bold uppercase tracking-wide text-[var(--text-primary)]">
                                    Sort by
                                </label>

                                <select id="review-sort"
                                    class="h-11 rounded-lg border border-slate-200 bg-white px-4 text-sm sm:text-base font-medium text-[var(--text-primary)] outline-none transition focus:border-[var(--region-heading)] focus:ring-2 focus:ring-[var(--region-heading)]/10">
                                    <option value="default">Default</option>
                                    <option value="newest">Newest first</option>
                                    <option value="highest">Highest rated</option>
                                    <option value="lowest">Lowest rated</option>
                                </select>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="mt-8 flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-2xl sm:text-3xl lg:text-[33px] font-bold uppercase tracking-tight text-[var(--text-primary)]">
                            Traveler Experiences
                        </h2>
                        <p id="review-result-count" class="mt-1 text-base text-black sm:text-[17px]">
                            Showing 6 of 248 reviews
                        </p>
                    </div>
                </div>

                <div id="reviews-grid" class="mt-5 grid grid-cols-1 gap-8 md:grid-cols-2 xl:grid-cols-3">
                    @foreach ($reviews as $index => $review)
                        <article
                            class="relative review-card group flex flex-col rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-[#b8dce7] hover:shadow-lg sm:p-6"
                            data-review-id="{{ $index }}"
                            data-review-date="{{ $review->created_at->timestamp }}"
                            data-rating="{{ $review->rating }}"
                            data-source="{{ strcasecmp((string) $review->review_type, 'Google') === 0 ? 'google' : 'tripadvisor' }}"
                            data-country="{{ $review->country }}"
                            data-name="{{ $review->full_name }}"
                            data-title="{{ $review->title }}"
                            data-text="{{ $review->message }}">

                            <div class="absolute right-3 top-3 z-10">
                                @if (strcasecmp((string) $review->review_type, 'Google') === 0)
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                                        aria-label="Google review">
                                        <path fill="#4285F4"
                                            d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" />
                                        <path fill="#34A853"
                                            d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" />
                                        <path fill="#FBBC05"
                                            d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" />
                                        <path fill="#EA4335"
                                            d="M12 5.38c1.62 0 3.06 0.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" />
                                    </svg>
                                @else
                                    <img src="{{asset('theme-assets/img/logo/icon-trip-advisor.webp')}}" alt="TripAdvisor review"
                                        class="h-5 w-5 object-contain">
                                @endif
                            </div>

                            <!-- REVIEWER -->
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex min-w-0 items-center gap-3">
                                    @if ($review->image_url)
                                        <img src="{{ $review->image_url }}"
                                            alt="{{ $review->full_name }}"
                                            class="h-14 w-14 shrink-0 rounded-full border-2 border-white object-cover shadow-md ring-1 ring-slate-200">
                                    @else
                                        <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-[#dceef5] text-sm font-black text-[var(--figma-blue)]">
                                            {{ strtoupper(substr(trim($review->full_name), 0, 1)) }}
                                        </span>
                                    @endif
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <h3 class="truncate text-xl font-semibold text-[var(--teal-brand)] sm:text-2xl">
                                                {{ $review->full_name }}
                                            </h3>
                                        </div>
                                        <p class="mt-1 text-sm font-medium text-black">
                                            {{ $review->country }}
                                            <span class="mx-1 text-black">
                                                •
                                            </span>
                                            {{ $review->created_at->format('F d, Y') }}
                                        </p>
                                    </div>
                                </div>
                                <div class="mt-4 shrink-0 text-[#f59e0b]">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fa-{{ $i <= $review->rating ? 'solid' : 'regular' }} fa-star text-[12px]"></i>
                                    @endfor
                                </div>
                            </div>

                            <!-- REVIEW TITLE -->
                            <h4 class="mt-5 text-base font-semibold leading-snug text-[var(--text-primary)] sm:text-lg">
                                {{ $review->title }}
                            </h4>
                            <!-- REVIEW TEXT -->
                            <div class="relative mt-3">
                                <p class="review-text line-clamp-5 text-base text-justify leading-6 text-black">
                                    {{ $review->message }}
                                </p>
                                <div class="pointer-events-none absolute bottom-0 left-0 right-0 h-8 bg-gradient-to-t from-white to-transparent"></div>
                            </div>

                            <!-- IMAGES -->
                            <div class="mt-4 grid grid-cols-2 gap-2">
                                @foreach ($review->images->take(4) as $img)
                                    <img src="{{ $img->image_url }}" alt="{{ $review->full_name }}" loading="lazy" class="h-20 w-full rounded-lg object-cover transition duration-300 group-hover:brightness-95">
                                @endforeach
                            </div>

                            <!-- FOOTER -->
                            @php
                                $reviewData = [
                                    'name' => $review->full_name,
                                    'avatar' => $review->image_url,
                                    'country' => $review->country,
                                    'date' => $review->created_at->format('F d, Y'),
                                    'rating' => $review->rating,
                                    'title' => $review->title,
                                    'text' => $review->message,
                                    'source' => 'google',
                                    'images' => $review->images->pluck('image_url')->filter()->values()->toArray(),
                                ];
                            @endphp
                            <div class="mt-auto flex items-center justify-between gap-3 border-t border-slate-100 pt-4">
                                <button type="button"
                                    class="show-review-button text-lg font-semibold text-[var(--figma-blue)] transition hover:text-[var(--region-heading)]"
                                    data-review='{{ json_encode($reviewData, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP) }}'>
                                    Read full review
                                    <i class="fa-solid fa-arrow-right ml-1 text-sm"></i>
                                </button>
                                <button type="button" data-review-id="{{ $review->id }}"
                                    data-url="{{ route('review.helpful', $review->id) }}"
                                    class="helpful-button flex items-center gap-1.5 text-sm font-medium text-black transition hover:text-[var(--region-heading)]">
                                    <i class="fa-regular fa-thumbs-up">
                                    </i>
                                    Helpful
                                    @if ($review->usefulness > 0)
                                        <span class="helpful-count tabular-nums">({{ $review->usefulness }})</span>
                                    @endif
                                </button>
                            </div>
                        </article>
                    @endforeach
                </div>

                <!-- NO RESULTS -->
                <div id="no-reviews"
                    class="hidden rounded-xl border border-dashed border-slate-300 bg-white px-6 py-14 text-center">
                    <div
                        class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                        <i class="fa-solid fa-magnifying-glass text-xl">
                        </i>
                    </div>
                    <h3 class="mt-4 text-lg font-black text-[var(--figma-navy)]">
                        No reviews found
                    </h3>
                    <p class="mt-2 text-sm text-slate-500">
                        Try changing your search, country, rating, or review source filter.
                    </p>
                </div>

                <!-- LOAD MORE -->
                <div class="mt-8 flex justify-center">
                    <button type="button" id="load-more-reviews"
                        class="inline-flex h-11 items-center justify-center gap-2 rounded-full border border-[var(--figma-navy)] bg-white px-7 text-sm font-black uppercase tracking-wide text-[var(--figma-navy)] transition hover:bg-[var(--figma-navy)] hover:text-white">
                        Load More Reviews
                        <i class="fa-solid fa-chevron-down text-xs">
                        </i>
                    </button>
                </div>

            </div>
        </section>

        <!-- FULL REVIEW MODAL -->
        <div id="full-review-modal"
            class="fixed inset-0 z-[1000] hidden items-center justify-center bg-[#031522]/70 p-4 backdrop-blur-sm"
            role="dialog" aria-modal="true">
            <div class="relative max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-xl bg-white shadow-2xl">
                <button type="button" id="close-full-review"
                    class="absolute right-4 top-4 z-10 flex h-9 w-9 items-center justify-center rounded-full bg-white/90 text-slate-500 shadow-sm transition-transform duration-300 hover:rotate-90 hover:bg-slate-100">
                    <i class="fa-solid fa-xmark">
                    </i>
                </button>
                <div id="full-review-content" class="p-5 sm:p-6">
                </div>
            </div>
        </div>
        
        <!-- WRITE REVIEW -->
        <div id="review-modal"
            class="fixed inset-0 z-[1100] hidden items-center justify-center bg-[#031522]/70 px-4 py-6 backdrop-blur-sm"
            role="dialog" aria-modal="true" aria-labelledby="review-modal-title">
            <div id="review-modal-panel" class="relative max-h-[92vh] w-full max-w-4xl overflow-y-auto rounded-xl bg-white shadow-2xl">
                <!-- HEADER -->
                <div
                    class="sticky top-0 z-10 flex items-center justify-between border-b border-slate-200 bg-white px-5 py-4 sm:px-7">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.15em] text-[var(--region-heading)]">
                            Share your experience
                        </p>
                        <h2 id="review-modal-title" class="mt-1 text-xl font-black text-[var(--figma-navy)] sm:text-2xl">
                            Write a Review
                        </h2>
                    </div>
                    <button type="button" id="close-review-modal"
                        class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-100 text-slate-500 transition-transform duration-300 hover:rotate-90 hover:bg-slate-200 hover:text-slate-800"
                        aria-label="Close review form">
                        <i class="fa-solid fa-xmark">
                        </i>
                    </button>
                </div>
                <!-- FORM -->
                
                <form id="traveller-review-form" action="{{ route('review.post') }}" method="POST"
                    enctype="multipart/form-data" class="max-h-[calc(100vh-190px)] overflow-y-auto">
                    @csrf
                    <!--  PERSONAL INFORMATION -->
                    <div class="border-b border-slate-200 px-5 py-5 sm:px-7 sm:py-6">
                        <div class="mb-4">
                            <h3
                                class="text-[13px] font-black uppercase tracking-wide text-[var(--figma-navy)] sm:text-[14px]">
                                PERSONAL INFORMATION
                            </h3>
                            <p class="mt-1 text-base text-slate-500 sm:text-base">
                                Tell us a little about yourself.
                            </p>
                        </div>
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <!-- FULL NAME -->
                            <div>
                                <label for="review-name"
                                    class="mb-1.5 block text-base font-bold uppercase tracking-wide text-[var(--figma-navy)]">
                                    Full Name
                                    <span class="text-red-500">
                                        *
                                    </span>
                                </label>
                                <input id="review-name" name="name" type="text" required maxlength="100"
                                    autocomplete="name" placeholder="Enter your full name"
                                    class="h-10 w-full rounded-[4px] border border-slate-200 bg-slate-50 px-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-[var(--teal-brand)] focus:bg-white focus:ring-2 focus:ring-[var(--teal-brand)]/10">
                            </div>
                            <!-- EMAIL -->
                            <div>
                                <label for="review-email"
                                    class="mb-1.5 block text-base font-bold uppercase tracking-wide text-[var(--figma-navy)]">
                                    Email Address
                                    <span class="text-red-500">
                                        *
                                    </span>
                                </label>
                                <input id="review-email" name="email" type="email" required maxlength="150"
                                    autocomplete="email" placeholder="you@example.com"
                                    class="h-10 w-full rounded-[4px] border border-slate-200 bg-slate-50 px-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-[var(--teal-brand)] focus:bg-white focus:ring-2 focus:ring-[var(--teal-brand)]/10">
                            </div>
                            <!-- COUNTRY -->
                            <div>
                                <label for="review-country"
                                    class="mb-1.5 block text-base font-bold uppercase tracking-wide text-[var(--figma-navy)]">
                                    Country / Nationality
                                </label>
                                <select id="review-country" name="country" type="text" maxlength="80"
                                    autocomplete="country-name" placeholder="e.g. United Kingdom"
                                    class="h-10 w-full rounded-[4px] border border-slate-200 bg-slate-50 px-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-[var(--teal-brand)] focus:bg-white focus:ring-2 focus:ring-[var(--teal-brand)]/10">
                                    @include('themes.default.common.country')
                                </select>
                            </div>
                            <!-- TRAVEL DATE -->
                            <div>
                                <label for="review-travel-date"
                                    class="mb-1.5 block text-base font-bold uppercase tracking-wide text-[var(--figma-navy)]">
                                    Travel Date
                                </label>
                                <input id="review-travel-date" name="travel_date" type="date" max="{{ date('Y-m-d') }}"
                                    class="h-10 w-full rounded-[4px] border border-slate-200 bg-slate-50 px-3 text-sm text-slate-700 outline-none transition focus:border-[var(--teal-brand)] focus:bg-white focus:ring-2 focus:ring-[var(--teal-brand)]/10">
                            </div>
                        </div>
                    </div>
                    <!-- TRIP INFORMATION  -->
                    <div class="border-b border-slate-200 px-5 py-5 sm:px-7 sm:py-6">
                        <div class="mb-4">
                            <h3
                                class="text-[13px] font-black uppercase tracking-wide text-[var(--figma-navy)] sm:text-[14px]">
                                TRIP INFORMATION
                            </h3>
                            <p class="mt-1 text-base text-slate-500 sm:text-base">
                                Help us connect your story with the right adventure.
                            </p>
                        </div>
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <!-- TREK -->
                            <div>
                                <label for="review-trip"
                                    class="mb-1.5 block text-base font-bold uppercase tracking-wide text-[var(--figma-navy)]">
                                    Trek / Expedition
                                    <span class="text-red-500">
                                        *
                                    </span>
                                </label>
                                <select id="review-trip" name="trip_uri" required
                                    class="h-10 w-full rounded-[4px] border border-slate-200 bg-slate-50 px-3 text-sm text-slate-700 outline-none transition focus:border-[var(--teal-brand)] focus:bg-white focus:ring-2 focus:ring-[var(--teal-brand)]/10">
                                    <option value="" selected disabled>Select a trek / expedition</option>
                                    @foreach ($trips as $trip)
                                        <option value="{{ $trip->uri }}">{{ $trip->trip_title }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <!-- TRAVEL TYPE -->
                            <div>
                                <label for="review-travel-type"
                                    class="mb-1.5 block text-base font-bold uppercase tracking-wide text-[var(--figma-navy)]">
                                    Travel Type
                                </label>
                                <div class="relative">
                                    <select id="review-travel-type" name="travel_type"
                                        class="h-10 w-full appearance-none rounded-[4px] border border-slate-200 bg-slate-50 px-3 pr-9 text-sm text-slate-700 outline-none transition focus:border-[var(--teal-brand)] focus:bg-white focus:ring-2 focus:ring-[var(--teal-brand)]/10">
                                        <option value="" selected disabled hidden>Select travel type</option>
                                        <option value="trekking">Trekking</option>
                                        <option value="expedition">Peak / Mountain Expedition</option>
                                        <option value="climbing">Peak Climbing</option>
                                        <option value="tour">Cultural / Adventure Tour</option>
                                        <option value="expedition-tour">Expedition & Tour</option>
                                    </select>
                                    <i class="fa-solid fa-chevron-down pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-base text-slate-500"
                                        aria-hidden="true">
                                    </i>
                                </div>
                            </div>
                            <!-- EXPERIENCE TITLE -->
                            <div class="sm:col-span-2">
                                <label for="review-title"
                                    class="mb-1.5 block text-base font-bold uppercase tracking-wide text-[var(--figma-navy)]">
                                    Experience Title
                                    <span class="text-red-500">
                                        *
                                    </span>
                                </label>
                                <input id="review-title" name="review_title" type="text" required maxlength="150"
                                    placeholder="Give your experience a short title"
                                    class="h-10 w-full rounded-[4px] border border-slate-200 bg-slate-50 px-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-[var(--teal-brand)] focus:bg-white focus:ring-2 focus:ring-[var(--teal-brand)]/10">
                            </div>
                        </div>
                    </div>
                    <!--  RATING -->
                    <div class="border-b border-slate-200 px-5 py-5 sm:px-7 sm:py-6">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <h3
                                    class="text-[13px] font-black uppercase tracking-wide text-[var(--figma-navy)] sm:text-[14px]">
                                    YOUR RATING
                                    <span class="text-red-500">
                                        *
                                    </span>
                                </h3>
                                <p class="mt-1 text-base text-slate-500 sm:text-base">
                                    How would you rate your overall experience?
                                </p>
                            </div>
                            <div class="flex items-center gap-1" id="client-review-rating">
                                <input type="hidden" name="rating" id="client-review-rating-value" value="0" required>

                                @for ($i = 1; $i <= 5; $i++)
                                    <button type="button" class="client-review-star flex h-8 w-8 items-center justify-center text-slate-300 transition hover:scale-110" data-rating="{{ $i }}" aria-label="{{ $i }} star" aria-pressed="false">
                                        <i class="fa-solid fa-star text-base"></i>
                                    </button>
                                @endfor
                            </div>
                        </div>
                    </div>
                    <!-- EXPERIENCE -->
                    <div class="border-b border-slate-200 px-5 py-5 sm:px-7 sm:py-6">
                        <div class="mb-4">
                            <h3
                                class="text-[13px] font-black uppercase tracking-wide text-[var(--figma-navy)] sm:text-[14px]">
                                YOUR EXPERIENCE
                            </h3>
                        </div>
                        <!-- REVIEW -->
                        <div>
                            <label for="review-message"
                                class="mb-1.5 block text-base font-bold uppercase tracking-wide text-[var(--figma-navy)]">
                                Your Review
                                <span class="text-red-500">
                                    *
                                </span>
                            </label>
                            <textarea id="review-message" name="message" rows="5" required maxlength="3000"
                                placeholder="Tell us about your journey, the guides, service, highlights and what made your experience memorable..."
                                class="w-full resize-y rounded-[4px] border border-slate-200 bg-slate-50 px-3 py-3 text-sm leading-[1.7] text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-[var(--teal-brand)] focus:bg-white focus:ring-2 focus:ring-[var(--teal-brand)]/10"></textarea>
                            <div class="mt-1 flex justify-end">
                                <span id="review-character-count" class="text-base text-slate-400">
                                    0 / 3000
                                </span>
                            </div>
                        </div>
                        <!-- HIGHLIGHT -->
                        <div class="mt-4">
                            <label for="review-highlight"
                                class="mb-1.5 block text-base font-bold uppercase tracking-wide text-[var(--figma-navy)]">
                                What Did You Like Most?
                            </label>
                            <input id="review-highlight" name="highlight" type="text" maxlength="250"
                                placeholder="e.g. Our guide, organization, scenery, hospitality..."
                                class="h-10 w-full rounded-[4px] border border-slate-200 bg-slate-50 px-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-[var(--teal-brand)] focus:bg-white focus:ring-2 focus:ring-[var(--teal-brand)]/10">
                        </div>
                    </div>
                    <!--  SERVICE EXPERIENCE -->
                    <div class="border-b border-slate-200 px-5 py-5 sm:px-7 sm:py-6">
                        <div class="mb-4">
                            <h3
                                class="text-[13px] font-black uppercase tracking-wide text-[var(--figma-navy)] sm:text-[14px]">
                                SERVICE EXPERIENCE
                            </h3>
                            <p class="mt-1 text-base text-slate-500 sm:text-base">
                                Optional ratings that help us improve and understand your experience.
                            </p>
                        </div>
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                            <!-- GUIDE -->
                            <div>
                                <label for="review-guide-rating"
                                    class="mb-1.5 block text-base font-bold uppercase tracking-wide text-[var(--figma-navy)]">
                                    Guide & Staff
                                </label>
                                <select id="review-guide-rating" name="guide_rating"
                                    class="h-10 w-full rounded-[4px] border border-slate-200 bg-slate-50 px-3 text-base text-slate-700 outline-none transition focus:border-[var(--teal-brand)] focus:bg-white focus:ring-2 focus:ring-[var(--teal-brand)]/10">
                                    <option value="">Not rated</option>
                                    <option value="5">Excellent</option>
                                    <option value="4">Very Good</option>
                                    <option value="3">Good</option>
                                    <option value="2">Fair</option>
                                    <option value="1">Poor</option>
                                </select>
                            </div>
                            <!-- ACCOMMODATION -->
                            <div>
                                <label for="review-accommodation-rating"
                                    class="mb-1.5 block text-base font-bold uppercase tracking-wide text-[var(--figma-navy)]">
                                    Accommodation
                                </label>
                                <select id="review-accommodation-rating" name="accommodation_rating"
                                    class="h-10 w-full rounded-[4px] border border-slate-200 bg-slate-50 px-3 text-base text-slate-700 outline-none transition focus:border-[var(--teal-brand)] focus:bg-white focus:ring-2 focus:ring-[var(--teal-brand)]/10">
                                    <option value="">Not rated</option>
                                    <option value="5">Excellent</option>
                                    <option value="4">Very Good</option>
                                    <option value="3">Good</option>
                                    <option value="2">Fair</option>
                                    <option value="1">Poor</option>
                                </select>
                            </div>
                            <!-- SAFETY -->
                            <div>
                                <label for="review-safety-rating"
                                    class="mb-1.5 block text-base font-bold uppercase tracking-wide text-[var(--figma-navy)]">
                                    Safety & Organization
                                </label>
                                <select id="review-safety-rating" name="safety_rating"
                                    class="h-10 w-full rounded-[4px] border border-slate-200 bg-slate-50 px-3 text-base text-slate-700 outline-none transition focus:border-[var(--teal-brand)] focus:bg-white focus:ring-2 focus:ring-[var(--teal-brand)]/10">
                                    <option value="">Not rated</option>
                                    <option value="5">Excellent</option>
                                    <option value="4">Very Good</option>
                                    <option value="3">Good</option>
                                    <option value="2">Fair</option>
                                    <option value="1">Poor</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <!-- RECOMMENDATION -->
                    <div class="border-b border-slate-200 px-5 py-5 sm:px-7 sm:py-6">
                        <h3 class="text-[13px] font-black uppercase tracking-wide text-[var(--figma-navy)] sm:text-[14px]">
                            WOULD YOU RECOMMEND US?
                            <span class="text-red-500">
                                *
                            </span>
                        </h3>
                        <div class="mt-3 flex flex-wrap gap-2">
                            <label class="relative cursor-pointer">
                                <input type="radio" name="recommend" value="yes" class="peer sr-only">
                                <span
                                    class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-4 py-2 text-base font-bold uppercase text-slate-600 transition peer-checked:border-[var(--figma-blue)] peer-checked:bg-[var(--figma-blue)] peer-checked:text-white">
                                    <i class="fa-solid fa-thumbs-up text-base" aria-hidden="true">
                                    </i>
                                    YES, DEFINITELY
                                </span>
                            </label>
                            <label class="relative cursor-pointer">
                                <input type="radio" name="recommend" value="maybe" class="peer sr-only">
                                <span
                                    class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-4 py-2 text-base font-bold uppercase text-slate-600 transition peer-checked:border-[var(--figma-blue)] peer-checked:bg-[var(--figma-blue)] peer-checked:text-white">
                                    MAYBE
                                </span>
                            </label>
                            <label class="relative cursor-pointer">
                                <input type="radio" name="recommend" value="no" class="peer sr-only">
                                <span
                                    class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-4 py-2 text-base font-bold uppercase text-slate-600 transition peer-checked:border-[var(--figma-blue)] peer-checked:bg-[var(--figma-blue)] peer-checked:text-white">
                                    NO
                                </span>
                            </label>
                        </div>
                    </div>
                    <!-- PROFILE & PHOTOS -->
                    <div class="border-b border-slate-200 px-5 py-5 sm:px-7 sm:py-6">
                        <div class="mb-4">
                            <h3
                                class="text-[13px] font-black uppercase tracking-wide text-[var(--figma-navy)] sm:text-[14px]">
                                PROFILE & PHOTOS
                            </h3>
                            <p class="mt-1 text-base text-slate-500 sm:text-base">
                                Add a photo to make your testimonial more personal.
                            </p>
                        </div>
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <!-- PROFILE PHOTO -->
                            <div>
                                <label for="review-profile-photo"
                                    class="mb-1.5 block text-base font-bold uppercase tracking-wide text-[var(--figma-navy)]">
                                    Profile Photo
                                </label>
                                <input id="review-profile-photo" name="profile_photo" type="file"
                                    accept="image/jpeg,image/png,image/webp"
                                    class="block w-full rounded-[4px] border border-slate-200 bg-slate-50 text-base text-slate-600 file:mr-3 file:border-0 file:bg-[#d7ebf3] file:px-3 file:py-2.5 file:text-base file:font-bold file:uppercase file:text-[var(--figma-navy)]">
                                <p class="mt-1 text-base text-slate-400">
                                    JPG, PNG or WEBP · Recommended: square image
                                </p>
                            </div>

                            <!-- TRAVEL PHOTOS -->
                            <div>
                                <label for="review-photos-picker"
                                    class="mb-1.5 block text-base font-bold uppercase tracking-wide text-[var(--figma-navy)]">
                                    Travel Photos
                                </label>

                                <!-- Single Image Picker -->
                                <input id="review-photos-picker" type="file"
                                    accept="image/jpeg,image/png,image/webp"
                                    class="block w-full rounded-[4px] border border-slate-200 bg-slate-50 text-base text-slate-600 file:mr-3 file:border-0 file:bg-[#d7ebf3] file:px-3 file:py-2.5 file:text-base file:font-bold file:uppercase file:text-[var(--figma-navy)]">

                                <!-- Actual Input Submitted With Form -->
                                <input id="review-photos" type="file" name="photos[]" multiple hidden>

                                <div class="mt-2 flex items-center justify-between">
                                    <p class="text-base text-slate-400">
                                        Upload up to 6 trekking or expedition photos.
                                    </p>
                                    <span id="review-photo-count" class="text-base font-bold text-slate-500">
                                        0 / 6
                                    </span>
                                </div>

                                <p id="review-photo-error" class="mt-1 hidden text-sm text-red-500"></p>

                                <!-- Selected Images -->
                                <div id="review-photo-list" class="mt-3 space-y-2"></div>

                            </div>

                            <!-- SOCIAL -->
                            <div class="sm:col-span-2">
                                <label for="review-social"
                                    class="mb-1.5 block text-base font-bold uppercase tracking-wide text-[var(--figma-navy)]">
                                    Social / Profile URL
                                </label>
                                <input id="review-social" name="social_url" type="url" maxlength="300"
                                    placeholder="https://instagram.com/yourprofile"
                                    class="h-10 w-full rounded-[4px] border border-slate-200 bg-slate-50 px-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-[var(--teal-brand)] focus:bg-white focus:ring-2 focus:ring-[var(--teal-brand)]/10">
                            </div>
                        </div>
                    </div>
                    <!-- CONSENT -->
                    <div class="bg-[#f5f9fb] px-5 py-5 sm:px-7 sm:py-6">
                        <label class="flex cursor-pointer items-start gap-3">
                            <input type="checkbox" name="publish_consent" value="1" required
                                class="mt-0.5 h-4 w-4 shrink-0 accent-[var(--figma-blue)]">
                            <span class="text-base leading-[1.65] text-slate-600 sm:text-base">
                                I give Satori Adventures permission to publish my review, name, country and submitted
                                photographs on its website and promotional channels.
                                <span class="font-bold text-red-500">
                                    *
                                </span>
                            </span>
                        </label>
                        <label class="mt-3 flex cursor-pointer items-start gap-3">
                            <input type="checkbox" name="contact_consent" value="1"
                                class="mt-0.5 h-4 w-4 shrink-0 accent-[var(--figma-blue)]">
                            <span class="text-base leading-[1.65] text-slate-600 sm:text-base">
                                Satori Adventures may contact me regarding my submitted review if clarification is
                                required.
                            </span>
                        </label>
                        <!-- FORM ACTIONS -->
                        <div class="mt-5 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                            <button type="button" id="cancel-review-modal"
                                class="inline-flex h-10 items-center justify-center rounded-[4px] border border-slate-300 bg-white px-6 text-base font-bold uppercase tracking-wide text-slate-600 transition hover:bg-slate-50">
                                CANCEL
                            </button>
                            <button type="submit"
                                class="inline-flex h-10 items-center justify-center gap-2 rounded-[4px] bg-[#06243a] px-7 text-base font-bold uppercase tracking-wide text-white shadow-sm transition hover:bg-[var(--figma-blue)] hover:shadow-md">
                                SUBMIT REVIEW
                                <i class="fa-solid fa-paper-plane text-base" aria-hidden="true">
                                </i>
                            </button>
                        </div>
                        <p class="mt-3 text-center text-base text-slate-400">
                            Your review may be reviewed by our team before publication.
                        </p>
                    </div>
                </form>
            </div>
        </div>

    </main>

    <script>
        /* TRAVEL PHOTOS MULTIPLE UPLOAD */
        const reviewPhotoPicker = document.querySelector("#review-photos-picker");
        const reviewPhotosInput = document.querySelector("#review-photos");
        const reviewPhotoList = document.querySelector("#review-photo-list");
        const reviewPhotoCount = document.querySelector("#review-photo-count");
        const reviewPhotoError = document.querySelector("#review-photo-error");
        const reviewForm = document.querySelector("#traveller-review-form");

        const MAX_REVIEW_PHOTOS = 6;
        let selectedReviewPhotos = [];

        function showReviewPhotoError(message = "") {
            reviewPhotoError.textContent = message;
            reviewPhotoError.classList.toggle("hidden", !message);
        }

        async function getReviewPhotoHash(file) {
            const buffer = await file.arrayBuffer();
            const hash = await crypto.subtle.digest("SHA-256", buffer);

            return Array.from(new Uint8Array(hash))
                .map(byte => byte.toString(16).padStart(2, "0"))
                .join("");
        }

        function renderReviewPhotos() {
            reviewPhotoList.innerHTML = "";

            selectedReviewPhotos.forEach((photo, index) => {
                const item = document.createElement("div");

                item.className = "flex items-center justify-between gap-3 rounded-[4px] border border-slate-200 bg-slate-50 px-3 py-2";

                const fileName = document.createElement("span");
                fileName.className = "min-w-0 truncate text-sm font-medium text-slate-700";
                fileName.textContent = photo.file.name;

                const removeButton = document.createElement("button");
                removeButton.type = "button";
                removeButton.className = "flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-lg font-bold text-red-500 transition hover:bg-red-50 hover:text-red-700";
                removeButton.textContent = "×";
                removeButton.setAttribute("aria-label", `Remove ${photo.file.name}`);

                removeButton.addEventListener("click", () => {
                    selectedReviewPhotos.splice(index, 1);
                    updateReviewPhotoInput();
                    renderReviewPhotos();
                    showReviewPhotoError();
                });

                item.append(fileName, removeButton);
                reviewPhotoList.appendChild(item);
            });

            reviewPhotoCount.textContent = `${selectedReviewPhotos.length} / ${MAX_REVIEW_PHOTOS}`;
        }

        function updateReviewPhotoInput() {
            const dataTransfer = new DataTransfer();

            selectedReviewPhotos.forEach(photo => {
                dataTransfer.items.add(photo.file);
            });

            reviewPhotosInput.files = dataTransfer.files;
        }

        reviewPhotoPicker.addEventListener("change", async function () {
            const file = this.files[0];

            if (!file) return;

            // Allow selecting the same file again after removing it
            this.value = "";

            const allowedTypes = ["image/jpeg", "image/png", "image/webp"];

            if (!allowedTypes.includes(file.type)) {
                showReviewPhotoError("Only JPG, PNG and WEBP images are allowed.");
                return;
            }

            if (selectedReviewPhotos.length >= MAX_REVIEW_PHOTOS) {
                showReviewPhotoError("You can upload a maximum of 6 travel photos.");
                return;
            }

            showReviewPhotoError();

            try {
                const hash = await getReviewPhotoHash(file);

                // Prevent duplicate images based on actual file content
                const duplicate = selectedReviewPhotos.some(photo => photo.hash === hash);

                if (duplicate) {
                    showReviewPhotoError("This image has already been selected.");
                    return;
                }

                if (selectedReviewPhotos.length >= MAX_REVIEW_PHOTOS) {
                    showReviewPhotoError("You can upload a maximum of 6 travel photos.");
                    return;
                }

                selectedReviewPhotos.push({
                    file: file,
                    hash: hash
                });

                updateReviewPhotoInput();
                renderReviewPhotos();

            } catch (error) {
                showReviewPhotoError("Unable to process this image. Please try again.");
            }
        });

        // Reset selected photos when the review form is reset
        reviewForm.addEventListener("reset", function () {
            selectedReviewPhotos = [];
            reviewPhotosInput.value = "";
            reviewPhotoPicker.value = "";
            renderReviewPhotos();
            showReviewPhotoError();
        });

        /* CLIENT REVIEW STAR RATING */
        document.addEventListener("DOMContentLoaded", function () {
            const clientReviewStars = document.querySelectorAll(".client-review-star");
            const clientReviewRating = document.querySelector("#client-review-rating-value");
            const clientReviewForm = document.querySelector("#traveller-review-form");

            if (!clientReviewStars.length || !clientReviewRating) return;

            clientReviewStars.forEach(function (star) {
                star.addEventListener("click", function () {
                    const selectedRating = Number(this.dataset.rating);

                    clientReviewRating.value = selectedRating;

                    clientReviewStars.forEach(function (button) {
                        const buttonRating = Number(button.dataset.rating);
                        const selected = buttonRating <= selectedRating;

                        button.classList.toggle("text-amber-500", selected);
                        button.classList.toggle("text-slate-300", !selected);
                        button.setAttribute("aria-pressed", selected ? "true" : "false");
                    });
                });
            });

            if (clientReviewForm) {
                clientReviewForm.addEventListener("submit", function (event) {
                    const rating = Number(clientReviewRating.value);

                    if (rating < 1 || rating > 5) {
                        event.preventDefault();
                        alert("Please select a rating before submitting your review.");
                    }
                });
            }

            if (clientReviewForm) {
                clientReviewForm.addEventListener("reset", function () {
                    clientReviewRating.value = 0;
                    clientReviewStars.forEach(function (button) {
                        button.classList.remove("text-amber-500");
                        button.classList.add("text-slate-300");
                        button.setAttribute("aria-pressed", "false");
                    });
                });
            }
        });
        document.querySelectorAll(".helpful-button").forEach(button => {
            const reviewId = button.dataset.reviewId;
            const storageKey = `helpful_review_${reviewId}`;

            if (localStorage.getItem(storageKey)) {
                button.classList.add("text-sky-600");
                button.querySelector("i").classList.replace("fa-regular", "fa-solid");
            }

            button.addEventListener("click", async function () {
                if (localStorage.getItem(storageKey)) return;

                const icon = button.querySelector("i");
                const countElement = button.querySelector(".helpful-count");

                button.disabled = true;

                try {
                    const response = await fetch(button.dataset.url, {
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                            "Accept": "application/json"
                        }
                    });

                    const data = await response.json();

                    if (!response.ok || !data.success) {
                        throw new Error(data.message || "Unable to submit vote.");
                    }

                    countElement.textContent = `(${data.usefulness})`;
                    icon.classList.replace("fa-regular", "fa-solid");
                    button.classList.add("text-sky-600");
                    localStorage.setItem(storageKey, "1");
                } catch (error) {
                    console.error(error);
                } finally {
                    button.disabled = false;
                }
            });
        });
    </script>
@stop
