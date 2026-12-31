@extends('themes.default.common.master')

@section('title', $data->post_title)
@section('meta_keyword', $data->meta_keyword)
@section('meta_description', $data->meta_description)
@section('thumbnail', $data->page_thumbnail)

@section('content')

    @php
        $eventStatus = strtolower(trim($data->author ?? ''));
        $eventDate = $data->sub_title ?: ($data->created_at ? $data->created_at->format('Y-m-d') : '');
        $eventImage = $data->page_thumbnail
            ? asset('uploads/medium/' . $data->page_thumbnail)
            : asset('theme-assets/document-placeholder.webp');
    @endphp

    <main id="main-content" class="satori-event-detail-page bg-white">

        <!-- EVENT BANNER -->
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
                        <a href="{{ route('page.posttype_detail', $post_type->uri) }}" class="hover:text-white/80 truncate">
                            {{ $post_type->post_type }}
                        </a>
                    </nav>
                </div>
            </div>
        </section>

        <!-- EVENT CONTENT -->
        
        <!-- EVENT CONTENT -->
        <section class="bg-white py-8 sm:py-12 lg:py-16">
            <div class="mx-auto max-w-8xl px-5 sm:px-8 lg:px-12 xl:px-16">

                <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-[1fr_320px] lg:gap-12">

                    <!-- LEFT: EVENT DESCRIPTION -->
                    <div class="min-w-0">

                        <!-- EVENT INFORMATION -->
                        <div class="mb-6 flex flex-wrap items-center gap-4 border-b border-slate-200 pb-5">
                            @if ($eventDate)
                                <div class="flex items-center gap-2 text-sm text-slate-600">
                                    <i class="fa-regular fa-calendar-days text-[#0B3853]"></i>
                                    <span>{{ $eventDate }}</span>
                                </div>
                            @endif

                            @if ($data->author)
                                <span class="rounded-full px-3 py-1 text-xs font-bold uppercase
                                    {{ $eventStatus === 'ongoing' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-700' }}">
                                    {{ $data->author }}
                                </span>
                            @endif
                        </div>

                        <h2 class="mb-5 text-2xl font-bold uppercase tracking-tight text-[#0B3853] sm:text-3xl">
                            Event Overview
                        </h2>

                        <!-- SCROLLABLE DESCRIPTION -->
                        <div class="event-content text-slate-700 prose prose-lg max-w-none">
                            @if ($data->post_content)
                                {!! $data->post_content !!}
                            @else
                                <p>Event information will be updated soon.</p>
                            @endif
                        </div>

                    </div>

                    <!-- RIGHT: STICKY EVENT THUMBNAIL -->
                    <aside class="w-full lg:sticky lg:top-24 lg:self-start">
                        @if ($data->page_thumbnail)
                            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-md">
                                <img
                                    src="{{ asset('uploads/medium/' . $data->page_thumbnail) }}"
                                    alt="{{ $data->post_title }}"
                                    loading="lazy"
                                    decoding="async"
                                    class="h-auto max-h-[400px] w-full object-cover">
                            </div>
                        @endif
                    </aside>

                </div>
            </div>
        </section>


        <!-- RELATED EVENTS -->
        @if (isset($related) && $related->count())
            <section class="bg-[#d7ebf3] py-10 sm:py-12 lg:py-16">

                <div class="mx-auto max-w-8xl px-5 sm:px-8 lg:px-12 xl:px-16">

                    <div class="mb-7 border-l-8 border-[#0B3853] pl-4">
                        <h2 class="text-2xl font-bold uppercase tracking-tight text-[#0B3853] sm:text-3xl">
                            Related Events
                        </h2>
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">

                        @foreach ($related as $row)
                            @php
                                $rowDate =
                                    $row->sub_title ?: ($row->created_at ? $row->created_at->format('Y-m-d') : '');

                                $rowStatus = strtolower(trim($row->author ?? ''));

                                $rowImage = $row->page_thumbnail
                                    ? asset('uploads/medium/' . $row->page_thumbnail)
                                    : asset('theme-assets/document-placeholder.webp');
                            @endphp

                            <a href="{{ route('page.pagedetail', [
                                'parentUri' => 'satori-summit-events',
                                'uri' => $row->uri,
                            ]) }}"
                                class="group flex flex-col overflow-hidden rounded-xl border border-[#c5dce7] bg-[#0B3853] shadow-md transition-all duration-300 hover:-translate-y-1 hover:shadow-xl">

                                <div class="relative aspect-[4/3] overflow-hidden">
                                    <img src="{{ $rowImage }}" alt="{{ $row->post_title }}" loading="lazy"
                                        class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">

                                    @if ($row->author)
                                        <span
                                            class="absolute left-3 top-3 rounded-md px-3 py-1.5 text-[11px] font-bold uppercase
                                            {{ $rowStatus === 'ongoing' ? 'bg-emerald-500 text-white' : 'bg-white text-[#0B3853]' }}">
                                            {{ $row->author }}
                                        </span>
                                    @endif
                                </div>

                                <div class="flex flex-1 flex-col p-4 text-white">
                                    @if ($rowDate)
                                        <p class="text-xs text-white/75">
                                            <i class="fa-regular fa-calendar-days mr-1 text-[#8ed5ee]"></i>
                                            {{ $rowDate }}
                                        </p>
                                    @endif

                                    <h3 class="mt-3 line-clamp-2 text-base font-bold uppercase leading-snug sm:text-lg">
                                        {{ $row->post_title }}
                                    </h3>

                                    <span
                                        class="mt-5 flex items-center justify-between text-xs font-semibold uppercase tracking-wider text-white/75">
                                        View Event
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </span>
                                </div>

                            </a>
                        @endforeach

                    </div>
                </div>
            </section>
        @endif

    </main>

@endsection

@section('schema')
@endsection
