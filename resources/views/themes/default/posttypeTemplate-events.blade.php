@extends('themes.default.common.master')

@section('title', $data->post_type)
@section('meta_keyword', $data->meta_keyword)
@section('meta_description', $data->meta_description)
@section('thumbnail', $data->banner)

@section('content')
    <main id="main-content" class="bg-white">

        <!-- PAGE BANNER -->
        {{-- Old banner (kept for quick rollback)
        <section class="relative h-[220px] overflow-hidden sm:h-[260px] lg:h-[285px]">
            <img src="{{ $data->banner ? asset('uploads/original/' . $data->banner) : asset('theme-assets/about-banner.jpg') }}"
                alt="{{ $data->post_type }}" class="absolute inset-0 h-full w-full object-cover" fetchpriority="high">

            <div class="absolute inset-0 bg-gradient-to-t from-[#071c2d]/95 via-[#071c2d]/45 to-[#071c2d]/10"></div>

            <div class="relative z-10 mx-auto flex h-full max-w-8xl items-end px-5 pb-8 sm:px-8 lg:px-12 xl:px-16">
                <div>
                    <h1 class="text-3xl font-bold uppercase tracking-tight text-white sm:text-4xl lg:text-[54px]">
                        {{ $data->post_type }}
                    </h1>
                    @if ($data->associated_title)
                        <p class="mt-2 text-sm font-semibold text-white sm:text-base">
                            {{ $data->associated_title }}
                        </p>
                    @endif
                </div>
            </div>
        </section>
        --}}
        {{-- New responsive banner (uncropped on mobile, identical overlay on sm+/desktop) --}}
        <section class="relative bg-[#071c2d] sm:bg-transparent overflow-hidden sm:h-[260px] lg:h-[285px]">
            <img src="{{ $data->banner ? asset('uploads/original/' . $data->banner) : asset('theme-assets/about-banner.jpg') }}"
                alt="{{ $data->post_type }}" class="block h-auto w-full sm:absolute sm:inset-0 sm:h-full sm:object-cover sm:object-center" fetchpriority="high">

            <div class="hidden sm:block sm:absolute sm:inset-0 bg-gradient-to-t from-[#071c2d]/95 via-[#071c2d]/45 to-[#071c2d]/10"></div>

            <div class="relative z-10 mx-auto max-w-8xl px-4 py-4 sm:py-0 sm:flex sm:h-full sm:items-end sm:px-8 sm:pb-8 lg:px-12 xl:px-16">
                <div>
                    <h1 class="text-2xl font-bold uppercase tracking-tight text-white sm:text-4xl lg:text-[54px]">
                        {{ $data->post_type }}
                    </h1>
                    @if ($data->associated_title)
                        <p class="mt-2 text-xs sm:text-sm font-semibold text-white md:text-base">
                            {{ $data->associated_title }}
                        </p>
                    @endif
                </div>
            </div>
        </section>

        <!-- EVENTS -->
        <section class="bg-[#d7ebf3] py-8 sm:py-10 lg:py-12">
            <div class="mx-auto max-w-8xl px-5 sm:px-8 lg:px-12 xl:px-16">

                <!-- SEARCH AND SORT -->
                <div class="mb-7">
                    <form id="event-search-form" action="{{ url()->current() }}" method="GET"
                        class="flex w-full flex-col gap-3 sm:w-auto sm:flex-row">

                        <!-- SEARCH -->
                        <div class="relative w-full sm:w-[250px]">
                            <label for="event-search" class="sr-only">Search events</label>
                            <input
                                id="event-search"
                                type="search"
                                name="q"
                                value="{{ request('q') }}"
                                placeholder="Search events..."
                                autocomplete="off"
                                class="h-11 w-full rounded-full border border-transparent bg-white px-5 pr-11 text-sm font-medium text-[#0B3853] outline-none focus:border-[#0B3853]">

                            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-[#0B3853]">
                                <i class="fa-solid fa-magnifying-glass"></i>
                            </span>
                        </div>

                        <!-- SORT -->
                        <div class="relative w-full sm:w-[160px]">
                            <label for="event-sort" class="sr-only">Sort events</label>
                            <select
                                id="event-sort"
                                name="sort"
                                class="h-11 w-full appearance-none rounded-full border border-transparent bg-[#c5dce7] px-5 pr-10 text-sm font-semibold text-[#0B3853] outline-none focus:border-[#0B3853]">

                                <option value="default" {{ $sort == 'default' ? 'selected' : '' }}>Sort By</option>
                                <option value="newest" {{ $sort == 'newest' ? 'selected' : '' }}>Newest</option>
                                <option value="oldest" {{ $sort == 'oldest' ? 'selected' : '' }}>Oldest</option>
                                <option value="az" {{ $sort == 'az' ? 'selected' : '' }}>A - Z</option>
                            </select>

                            <span class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-[#0B3853]">
                                <i class="fa-solid fa-chevron-down text-xs"></i>
                            </span>
                        </div>
                    </form>
                </div>

                <!-- EVENT RESULTS -->
                <div id="event-results-container">
                    @include('themes.default.layouts.event-search-results', [
                        'posts' => $posts,
                        'data' => $data,
                    ])
                </div>

            </div>
        </section>
    </main>
@endsection

@section('schema')
@endsection
