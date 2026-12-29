@extends('themes.default.common.master')
@section('title', $data->post_type)
@section('meta_keyword', $data->meta_keyword)
@section('meta_description', $data->meta_description)
@section('thumbnail', $data->banner)
@section('content')

    <!-- <main id="main-content" class="satori-terms-page bg-white" aria-label="Message from Founder and Managing Director"> -->
    <main id="main-content" class="satori-terms-page satori-message-page bg-white"
        aria-label="Satori Adventures {{ $data->post_type }} ">

        <section class="bg-[#dceef5] py-10 sm:py-12 lg:py-14" aria-labelledby="founder-intro-title">
            <div class="mx-auto max-w-8xl px-5 sm:px-8 lg:px-12 xl:px-16">
                <div class="grid grid-cols-1 items-stretch gap-8 lg:grid-cols-[minmax(0,1fr)_320px] lg:gap-12">
                    <!-- Leadership message -->
                    <div
                        class="relative flex items-center overflow-hidden rounded-[6px] bg-white px-6 py-8 shadow-sm sm:px-8 sm:py-10">
                        <div class="absolute left-0 top-0 h-full w-[4px] bg-[var(--figma-blue)]"></div>
                        <div class="max-w-5xl">
                            <h1 id="founder-intro-title"
                                class="max-w-full text-2xl font-black capitalize leading-[1.1] tracking-[-0.01em] text-[var(--figma-navy)] sm:text-3xl">
                                Few Words From {!! strip_tags($data->brief, '<strong><em><span>') !!}
                            </h1>
                            <div class="mb-3 flex items-center gap-3">
                                <span class="relative top-[3px] h-px w-6 shrink-0 bg-[var(--figma-blue)]"></span>
                                <p
                                    class="text-[10px] sm:text-[11px] font-bold capitalize tracking-[0.1em] text-[var(--figma-blue)] !mt-[6px]">
                                    A Message From Our Leadership
                                </p>
                            </div>
                            <div class="mt-6 h-px w-full bg-slate-200"></div>
                            <div
                                class="rich-text mt-6 max-w-full text-sm leading-[1.85] font-normal text-black text-justify sm:text-[15px] lg:text-base">
                                
                                {!! $data->content !!}
                            </div>
                        </div>
                    </div>
                    <!-- Founder profile -->
                    <div
                        class="group relative min-h-[320px] overflow-hidden rounded-[6px] bg-slate-100 shadow-sm lg:h-full">
                        <img src="{{ $data->banner ? asset('uploads/original/'.$data->banner) : asset('theme-assets/default-team.webp') }}"
                            alt="{{ $data->associated_title }}" width="600"
                            height="700" loading="eager" decoding="async"
                            class="absolute inset-0 h-full w-full object-cover object-center transition-transform duration-700 group-hover:scale-[1.03]">
                        <div class="absolute bottom-0 left-0 right-0 bg-[var(--primary-dark)] p-3 px-4 sm:p-4 sm:px-5">
                            <h2 class="font-bold tracking-tight text-white"
                                style="color:white !important; font-size:28px !important;">
                                {{ $data->associated_title }}
                            </h2>
                            <div class="font-medium tracking-[0.02em] text-white [&_p]:!text-white [&_p]:!m-0 [&_p]:!text-[15px]"
                                style="color:white !important; font-size:15px !important; margin-top:0 !important;">
                                {!! $data->brief !!}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @if($posts->count() > 0)
            <section class="relative bg-white py-8 sm:py-10 lg:py-14">
                <div class="absolute top-0 left-0 w-full h-[25px] sm:h-[30px] lg:h-[35px] z-10 pointer-events-none bg-[#dceef5]"
                    style="-webkit-mask: url('{{asset('theme-assets/img/background/decorative-design.webp')}}') center / 100% 100% no-repeat; mask: url('{{asset('theme-assets/img/background/decorative-design.webp')}} ') center / 100% 100% no-repeat;"
                    aria-hidden="true">
                </div>
                <div class="max-w-8xl mx-auto px-5 sm:px-8 lg:px-12 xl:px-16">
                    <div class="grid grid-cols-1 lg:grid-cols-[350px_minmax(0,1fr)] gap-8 lg:gap-12 items-start">
                        <aside class="lg:sticky lg:top-24 order-1" aria-label="Message navigation">
                            <div class="w-full overflow-hidden rounded-[10px] border border-slate-200 bg-[#E2E2E2]">
                                <!-- Header -->
                                <div class="rounded-t-sm bg-[var(--figma-navy)] px-4 py-3">
                                    <h2 class="text-center font-medium uppercase tracking-[0.08em] text-white"
                                        style="color:white !important;font-size: 20px !important;">
                                        IN THIS MESSAGE
                                    </h2>
                                </div>
                                <!-- Links -->
                                <nav aria-label="Message navigation" class="bg-[#E2E2E2]">
                                    @foreach($posts as $row)
                                        <a href="#{{ $row->uri }}"
                                            class="message-toc-link group flex items-center justify-between border-b-2 border-slate-200 bg-white px-4 py-3 text-lg font-medium text-[var(--text-primary)] transition-all duration-200 hover:bg-[#f5f9fb] hover:text-[var(--teal-brand)]">
                                            <span class="flex items-center gap-2">
                                                <span
                                                    class="flex h-4 w-4 items-center justify-center text-[var(--text-primary)] transition-all duration-200 group-hover:text-[var(--teal-brand)]">
                                                    <i class="fa-solid fa-caret-right text-sm" aria-hidden="true"></i>
                                                </span>
                                                {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}. {{$row->post_title}}
                                            </span>
                                            <i class="fa-solid fa-chevron-right text-sm text-slate-300 transition-transform duration-200 group-hover:translate-x-0.5 group-hover:text-[var(--teal-brand)]"
                                                aria-hidden="true"></i>
                                        </a>
                                    @endforeach
                                </nav>
                            </div>
                        </aside>
                        <article class="order-2 min-w-0">
                            @foreach($posts as $row)
                                <section id="{{ $row->uri }}" class="@if(!$loop->first)mt-12 sm:mt-14 pt-8 border-t border-slate-200 @endif scroll-mt-24"  aria-labelledby="{{ $row->uri }}-title">
                                    <div class="flex items-start gap-3">
                                        <span class="shrink-0 bg-[var(--primary)] px-1 py-1 text-2xl font-extrabold leading-none text-[var(--white)] sm:text-[28px]">
                                            {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                        </span>
                                        <div class="min-w-0 flex-1">
                                            <h2 id="{{ $row->post_title }}-title" class="text-[var(--text-primary)] text-xl sm:text-2xl font-semibold uppercase">{{ $row->post_title }}</h2>
                                            <div class="rich-text mt-2 text-black text-sm sm:text-base leading-7">
                                                {!! $row->post_content !!}
                                            </div>
                                            <div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-3">
                                                @foreach ($row->associated_posts as $ass)
                                                    <div class="border border-slate-200 rounded-[4px] bg-[#f7fbfd] p-4 text-center"><span class="text-[var(--figma-blue)] text-lg font-black">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                                        <h3 class="mt-2 text-[var(--figma-navy)] text-lg font-black uppercase">
                                                            {{ $ass->title }}
                                                        </h3>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </section>
                            @endforeach
                            <section class="mt-12 sm:mt-14" aria-labelledby="closing-title">
                                <div class="relative overflow-hidden rounded-[4px] bg-[var(--figma-navy)] p-6 sm:p-8 lg:p-10">
                                    <div class="absolute -right-12 -top-12 h-32 w-32 rounded-full border border-white/10" aria-hidden="true"></div>
                                    <div class="absolute -right-5 -bottom-16 h-40 w-40 rounded-full border border-white/10" aria-hidden="true"></div>
                                    <div class="relative">
                                        {!! $setting->invitation !!}
                                    </div>
                                </div>
                            </section>
                        </article>
                    </div>
                </div>
            </section>
        @endif

    </main>

@endsection

@section('schema')
@endsection
