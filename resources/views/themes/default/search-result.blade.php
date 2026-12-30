@extends('themes.default.common.master')
@section('title', 'Search Results')
@section('meta_keyword', 'Satori Adventures, Trekking, Travel, Blogs, FAQs')
@section('meta_description', 'Explore trekking trips, travel guides, adventure blogs and frequently asked questions from Satori Adventures.')
@section('thumbnail', '')

@section('content')

    <main id="main-content" class="bg-white" aria-label="Satori Adventures Search Results">

        <!-- BREADCRUMB -->
        <div class="bg-blog-blue border-t border-white/10">
            <div class="mx-auto w-full max-w-8xl px-4 sm:px-8 lg:px-12 xl:px-16">
                <nav aria-label="Breadcrumb"
                    class="flex min-h-[48px] w-full items-center gap-2 overflow-hidden capitalize whitespace-nowrap text-sm font-medium text-white sm:min-h-[54px] sm:text-base md:min-h-[60px] md:text-lg">

                    <a href="{{ url('/') }}" class="shrink-0 transition-colors hover:text-white/80">
                        Home
                    </a>

                    <span aria-hidden="true">/</span>

                    <span class="truncate">
                        Search Results
                    </span>

                </nav>
            </div>
        </div>

        <!-- SEARCH RESULTS -->
        <section class="bg-white py-8 sm:py-10 lg:py-12" aria-labelledby="search-results-title">

            <div class="mx-auto w-full max-w-8xl px-5 sm:px-8 lg:px-12 xl:px-16">

                <!-- PAGE HEADING -->
                <div class="mb-8 sm:mb-10">

                    <div class="flex flex-col gap-5 md:flex-row md:items-end md:justify-between">

                        <div>
                            <p class="mb-2 text-sm font-bold uppercase tracking-[0.15em] text-[var(--teal-brand)]">
                                Explore Satori Adventures
                            </p>

                            <h1 id="search-results-title"
                                class="text-2xl font-bold capitalize leading-tight text-[var(--text-primary)] sm:text-3xl">
                                Search Results
                            </h1>

                            <p class="mt-2 text-sm text-slate-500 sm:text-base">
                                Showing results for
                                <span class="font-semibold text-[var(--text-primary)]">
                                    "{{ $keyword }}"
                                </span>
                            </p>
                        </div>

                        <!-- SEARCH AGAIN -->
                        <form action="{{ route('page.search') }}" method="GET" class="flex w-full gap-2 sm:max-w-[420px]">

                            <input type="search" name="q" value="{{ $keyword }}" minlength="3" maxlength="100"
                                required placeholder="Search trips, blogs and FAQs..."
                                class="h-11 min-w-0 flex-1 rounded-full border border-slate-300 bg-white px-5 text-sm text-slate-800 outline-none transition focus:border-[var(--teal-brand)] focus:ring-2 focus:ring-[var(--teal-brand)]/20">

                            <button type="submit"
                                class="flex h-11 shrink-0 items-center justify-center gap-2 rounded-full bg-[var(--primary)] px-5 text-sm font-semibold text-white transition hover:bg-[var(--teal-dark)]">
                                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                                <span>Search</span>
                            </button>

                        </form>

                    </div>

                    <!-- RESULT COUNT AND LEGEND -->
                    <div class="mt-6 flex flex-wrap items-center justify-between gap-3 border-b border-slate-200 pb-4">

                        <p class="text-sm font-medium text-slate-600">
                            {{ number_format($results->total()) }}
                            {{ \Illuminate\Support\Str::plural('result', $results->total()) }} found
                        </p>

                        <div class="flex flex-wrap items-center gap-3 text-xs font-semibold">

                            <span class="flex items-center gap-1.5 text-[var(--text-primary)]">
                                <span class="h-2.5 w-2.5 rounded-full bg-blue-500"></span>
                                TRIPS
                            </span>

                            <span class="flex items-center gap-1.5 text-[var(--text-primary)]">
                                <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                                BLOGS
                            </span>

                            <span class="flex items-center gap-1.5 text-[var(--text-primary)]">
                                <span class="h-2.5 w-2.5 rounded-full bg-purple-500"></span>
                                FAQS
                            </span>

                        </div>

                    </div>

                </div>

                <!-- RESULTS GRID -->
                @if ($results->count())

                    <div class="grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-2 lg:grid-cols-3">

                        @foreach ($results as $row)
                            <article
                                class="group flex h-full flex-col overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">

                                <!-- RESULT IMAGE -->
                                <a href="{{ $row['url'] }}"
                                    class="relative block h-[200px] overflow-hidden bg-slate-100 sm:h-[215px]">

                                    @if ($row['type'] === 'blog')
                                        <img src="{{ !empty($row['image']) ? asset('uploads/blogs/' . $row['image']) : asset('theme-assets/default.jpg') }}"
                                            alt="{{ $row['title'] }}" width="800" height="500" loading="lazy"
                                            decoding="async"
                                            class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                                    @elseif ($row['type'] === 'trip')
                                        <img src="{{ !empty($row['image']) ? asset('uploads/thumbnails/' . $row['image']) : asset('theme-assets/default.jpg') }}"
                                            alt="{{ $row['title'] }}" width="800" height="500" loading="lazy"
                                            decoding="async"
                                            class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                                    @else
                                        <img src="{{ !empty($row['image']) ? asset('uploads/medium/' . $row['image']) : asset('theme-assets/default.jpg') }}"
                                            alt="{{ $row['title'] }}" width="800" height="500" loading="lazy"
                                            decoding="async"
                                            class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                                    @endif

                                    <!-- TYPE BADGE -->
                                    <span
                                        class="absolute left-3 top-3 rounded-md px-3 py-1.5 text-[11px] font-bold tracking-wider text-white shadow-sm
                                        {{ $row['type'] === 'blog' ? 'bg-emerald-600' : ($row['type'] === 'faq' ? 'bg-purple-600' : 'bg-blue-600') }}">

                                        {{ strtoupper($row['type']) }}

                                    </span>

                                </a>

                                <!-- RESULT DETAILS -->
                                <div class="flex flex-1 flex-col p-4 sm:p-5">
                                    @if ($row['type'] === 'blog' && $row['date'])
                                        <div
                                            class="mb-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-500">

                                            <span class="flex items-center gap-1.5">
                                                <i class="fa-regular fa-calendar text-[var(--teal-brand)]"
                                                    aria-hidden="true"></i>
                                                {{ $row['date'] }}
                                            </span>

                                            @if ($row['writer'])
                                                <span class="flex items-center gap-1.5">
                                                    <i class="fa-regular fa-user text-[var(--teal-brand)]"
                                                        aria-hidden="true"></i>
                                                    {{ $row['writer'] }}
                                                </span>
                                            @endif

                                        </div>
                                    @elseif ($row['type'] === 'faq')
                                        <p class="mb-2 text-xs font-semibold uppercase tracking-wider text-purple-600">
                                            Frequently Asked Questions
                                        </p>
                                    @else
                                        <p
                                            class="mb-2 text-xs font-semibold uppercase tracking-wider text-[var(--teal-brand)]">
                                            Trekking & Adventure
                                        </p>
                                    @endif

                                    <!-- TITLE -->
                                    <h2
                                        class="line-clamp-2 text-lg font-semibold leading-snug text-[var(--text-primary)] transition-colors group-hover:text-[var(--teal-brand)] sm:text-xl">

                                        <a href="{{ $row['url'] }}">
                                            {{ $row['title'] }}
                                        </a>

                                    </h2>

                                    <!-- VIEW LINK -->
                                    <div class="mt-auto pt-5">

                                        <a href="{{ $row['url'] }}"
                                            class="inline-flex items-center gap-2 text-sm font-semibold text-[var(--teal-brand)] transition-all hover:gap-3">

                                            {{ $row['type'] === 'blog' ? 'Read Article' : ($row['type'] === 'faq' ? 'View Answer' : 'Explore Trip') }}

                                            <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i>

                                        </a>

                                    </div>

                                </div>
                            </article>
                        @endforeach
                    </div>

                    <!-- PAGINATION -->
                    @if ($results->hasPages())
                        <div class="mt-10 border-t border-slate-200 pt-6">
                            {{ $results->links('themes.default.common.pagination') }}
                        </div>
                    @endif
                @else
                    <!-- NO RESULTS -->
                    <div
                        class="flex min-h-[320px] flex-col items-center justify-center rounded-xl border border-slate-200 bg-[#f8fafc] px-5 py-12 text-center">

                        <div class="mb-5 flex h-20 w-20 items-center justify-center rounded-full bg-[#e2ebf5]">
                            <i class="fa-solid fa-magnifying-glass text-3xl text-[var(--text-primary)]"
                                aria-hidden="true"></i>
                        </div>

                        <h2 class="text-xl font-bold text-[var(--text-primary)] sm:text-2xl">
                            No Results Found
                        </h2>

                        <p class="mt-3 max-w-md text-sm leading-relaxed text-slate-500 sm:text-base">
                            We couldn't find any trips, blogs or FAQs matching
                            <strong class="text-[var(--text-primary)]">"{{ $keyword }}"</strong>.
                            Try another keyword or destination.
                        </p>

                        <a href="{{ url('/') }}"
                            class="mt-6 inline-flex items-center gap-2 rounded-full bg-[var(--primary)] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[var(--teal-dark)]">

                            <i class="fa-solid fa-house" aria-hidden="true"></i>
                            Back to Home

                        </a>
                    </div>
                @endif
            </div>
        </section>
    </main>

@endsection

@section('schema')
@endsection
