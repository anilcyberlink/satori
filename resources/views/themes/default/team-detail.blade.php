@extends('themes.default.common.master')
@section('title', 'MEET OUR TEAM')
@section('meta_keyword', 'Meet Our Team | Satori Adventures')
@section('meta_description', '')
@section('content')

<main id="main-content" class="satori-team-member-page bg-white" aria-label="Pasang Sherpa profile">
    <!-- 01. BREADCRUMB -->
    <div class="bg-blog-blue border-t border-white/10">
        <div class="mx-auto w-full max-w-8xl px-4 sm:px-8 lg:px-12 xl:px-16">
            <nav aria-label="Breadcrumb" class="flex min-h-[48px] w-full items-center gap-1.5 overflow-hidden capitalize whitespace-nowrap text-sm font-medium text-white sm:min-h-[54px] sm:gap-2 sm:text-base md:min-h-[60px] md:text-lg lg:text-xl">
                <a href="{{ url('/') }}" class="shrink-0 transition-colors hover:text-white/80">
                    Home
                </a>
                <span aria-hidden="true" class="shrink-0">/</span>
                <a href="{{ route('page.team') }}" class="shrink-0 transition-colors hover:text-white/80">
                    {{ $category->category }}
                </a>
                <span aria-hidden="true" class="shrink-0 text-sm">/</span>
                <span class="min-w-0 flex-1 truncate transition-colors hover:text-white/80" >
                    {{ $data->name }}
                </span>
            </nav>
        </div>
    </div>

    <!-- MAIN PROFILE CONTENT  -->
    <section class="bg-white py-8 sm:py-10 lg:py-12">
        <div class="max-w-8xl mx-auto px-5 sm:px-8 lg:px-12 xl:px-16">
            <!-- PROFILE GRID  -->
            <div class="grid grid-cols-1 lg:grid-cols-[400px_minmax(0,1fr)] xl:grid-cols-[438px_minmax(0,1fr)] gap-7 lg:gap-9 xl:gap-10">
                <!-- LEFT COLUMN  -->
                <aside class="lg:self-start lg:sticky lg:top-28 lg:self-start" aria-label="{{ $data->name }} contact information">
                    <!-- Profile Image -->
                    <div class="overflow-hidden rounded-[5px] bg-slate-100 border border-slate-200">
                        <img src="{{ $data->thumbnail ? asset('uploads/team/'.$data->thumbnail) : asset('theme-assets/img/team/pasang-sherpa.webp')}}" alt="{{ $data->name }} - {{ $category->category }}" width="640" height="760" fetchpriority="high" decoding="async" class="w-full aspect-[4/4.7] object-cover object-center">
                    </div>
                    <!-- Contact -->
                    <div class="mt-4 space-y-1 flex justify-between">
                        <div>
                            <a class="flex items-center gap-2.5 text-black hover:text-[var(--teal-brand)] transition-colors">
                                <i class="fa-solid fa-phone text-[var(--teal-brand)] text-base w-4 text-center" aria-hidden="true"></i>
                                <span class="text-[20px] font-medium">
                                    {{ $data->phone }}
                                </span>
                            </a>
                            <a class="flex items-center gap-2.5 text-black hover:text-[var(--teal-brand)] transition-colors">
                                <i class="fa-solid fa-envelope text-[var(--teal-brand)] text- w-4 base text-center"
                                    aria-hidden="true"></i>
                                <span class="text-[20px] font-medium break-all">
                                    {{ $data->email }}
                                </span>
                            </a>
                        </div>
                        <!-- Social -->
                        <div class="flex items-start gap-2">
                            <a href="{{ $data->twitter_url }}" aria-label="X" class="w-10 h-10 rounded-full bg-[#12334a] text-white flex items-center justify-center hover:bg-[var(--teal-brand)] transition-colors">
                                <i class="fa-brands fa-x-twitter text-xl" aria-hidden="true"></i>
                            </a>
                            <a href="{{ $data->instagram_url }}" aria-label="Instagram" class="w-10 h-10 rounded-full bg-[#12334a] text-white flex items-center justify-center hover:bg-[var(--teal-brand)] transition-colors">
                                <i class="fa-brands fa-instagram text-2xl" aria-hidden="true"></i>
                            </a>
                        </div>
                    </div>
                </aside>

                <!-- RIGHT COLUMN  -->
                <div class="min-w-0">
                    <!-- TITLE  -->
                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                        <div>
                            <h1 class="text-[var(--text-primary)] text-[39px] sm:text-[39px] lg:text-[39px] xl:text-[39px] font-bold uppercase tracking-tight leading-tight">
                                MEET {{ $data->name }}
                            </h1>
                            <p class="mt-1 text-black text-base sm:text-[17px] font-medium uppercase tracking-wide">
                                {{ $category->category }}
                            </p>
                        </div>
                        <!-- Download PDF -->
                        <a download class="btn-join-group">
                            <span> Download PDF </span>
                            <span class="w-5 h-5 rounded-full border border-white/40 flex items-center justify-center text-[16px]">
                                <i class="fa-solid fa-arrow-right">
                                </i>
                            </span>
                        </a>
                    </div>

                    <!-- BIOGRAPHY -->
                    <div class="mt-5 space-y-3 text-black text-base sm:text-[17px] font-medium leading-[1.5] text-justify">
                        <p>
                            {!! $data->description !!}
                        </p>
                    </div>

                    <!-- MOUNTAIN SUMMITS  -->
                    <section class="mt-7" aria-labelledby="mountain-summits-title">
                        <h2 id="mountain-summits-title" class="text-[var(--text-primary)] text-2xl sm:text-[25px] font-bold uppercase tracking-tight">
                            MOUNTAIN SUMMITTED BY PASANG SHERPA
                        </h2>
                        <div
                            class="mt-3 overflow-x-auto rounded-[4px]">
                            <table class="w-full min-w-[620px] border-collapse">
                                <thead>
                                    <tr class="bg-[var(--header)] text-white">
                                        <th scope="col" class="px-4 py-2.5 text-lg sm:text-xl font-medium uppercase text-left">
                                            SN
                                        </th>
                                        <th scope="col" class="px-4 py-2.5 text-lg sm:text-xl font-medium uppercase text-left">
                                            NAME OF MOUNTAIN
                                        </th>
                                        <th scope="col" class="px-4 py-2.5 text-lg sm:text-xl font-medium uppercase text-left">
                                            SUBMITTED YEAR
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="bg-[#F2F8FA]">
                                        <td class="px-4 py-2.5 text-base sm:text-[17px] font-medium text-[var(--text-primary)]">
                                            01
                                        </td>
                                        <td class="px-4 py-2.5 text-base sm:text-[17px] font-medium text-[var(--text-primary)]">
                                            Mt. Makalu (8485M) - Nepal
                                        </td>
                                        <td class="px-4 py-2.5 text-base sm:text-[17px] font-medium text-[var(--text-primary)]">
                                            2001 - Summer Summit
                                        </td>
                                    </tr>
                                    <tr class="bg-white">
                                        <td class="px-4 py-2.5 text-base sm:text-[17px] font-medium text-[var(--text-primary)]">
                                            02
                                        </td>
                                        <td class="px-4 py-2.5 text-base sm:text-[17px] font-medium text-[var(--text-primary)]">
                                            Mount Everest (8848M) - Nepal
                                        </td>
                                        <td class="px-4 py-2.5 text-base sm:text-[17px] font-medium text-[var(--text-primary)]">
                                            2005 - Summer Summit
                                        </td>
                                    </tr>
                                    <tr class="bg-[#F2F8FA]">
                                        <td class="px-4 py-2.5 text-base sm:text-[17px] font-medium text-[var(--text-primary)]">
                                            03
                                        </td>
                                        <td class="px-4 py-2.5 text-base sm:text-[17px] font-medium text-[var(--text-primary)]">
                                            Manaslu (8163M) - Nepal
                                        </td>
                                        <td class="px-4 py-2.5 text-base sm:text-[17px] font-medium text-[var(--text-primary)]">
                                            2011 - Summer Summit
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </section>

                    <!-- CERTIFICATION  -->
                    <section class="mt-8" aria-labelledby="certification-title">
                        <h2 id="certification-title" class="text-[var(--text-primary)] text-2xl sm:text-[25px] font-bold uppercase tracking-tight">
                            CERTIFICATION
                        </h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mt-4">
                            <!-- MT EVEREST -->
                            <button type="button" class="gallery-card group relative h-[194px] w-full overflow-hidden rounded-[5px] bg-white text-left" data-gallery-item data-gallery-group="experience-gallery" data-gallery-image="assets/img/team/pasang-certificate.webp" data-gallery-title="MT EVEREST" data-image="assets/img/team/pasang-certificate.webp" data-title="MT EVEREST">
                                <img src="assets/img/team/pasang-certificate.webp" alt="Pasang Sherpa Mount Everest certification" class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 group-hover:scale-105">
                                <div class="absolute inset-0 bg-black/20"></div>
                                <div class="absolute inset-x-0 bottom-0 flex items-center justify-center pb-7">
                                    <span class="text-[20px] font-bold uppercase leading-none text-white drop-shadow-md">MT EVEREST</span>
                                </div>
                            </button>
                            <!-- MT LHOTSE -->
                            <button type="button" class="gallery-card group relative h-[194px] w-full overflow-hidden rounded-[5px] bg-white text-left" data-gallery-item data-gallery-group="experience-gallery" data-gallery-image="assets/img/team/pasang-certificate.webp" data-gallery-title="MT LHOTSE" data-image="assets/img/team/pasang-certificate.webp" data-title="MT LHOTSE">
                                <img src="assets/img/team/pasang-certificate.webp" alt="Pasang Sherpa Mount Everest certification" class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 group-hover:scale-105">
                                <div class="absolute inset-0 bg-black/20"></div>
                                <div class="absolute inset-x-0 bottom-0 flex items-center justify-center pb-7">
                                    <span class="text-[20px] font-bold uppercase leading-none text-white drop-shadow-md">MT LHOTSE</span>
                                </div>
                            </button>
                            <!-- MT ANNAPURNA -->
                            <button type="button" class="gallery-card group relative h-[194px] w-full overflow-hidden rounded-[5px] bg-white text-left" data-gallery-item data-gallery-group="experience-gallery" data-gallery-image="assets/img/team/pasang-certificate.webp" data-gallery-title="MT ANNAPURNA" data-image="assets/img/team/pasang-certificate.webp" data-title="MT ANNAPURNA">
                                <img src="assets/img/team/pasang-certificate.webp" alt="Pasang Sherpa Mount Everest certification" class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 group-hover:scale-105">
                                <div class="absolute inset-0 bg-black/20"></div>
                                <div class="absolute inset-x-0 bottom-0 flex items-center justify-center pb-7">
                                    <span class="text-[20px] font-bold uppercase leading-none text-white drop-shadow-md">MT ANNAPURNA</span>
                                </div>
                            </button>
                        </div>
                    </section>

                    <!-- PICTURES -->
                    <section class="mt-8" aria-labelledby="pictures-title">
                        <h2 id="pictures-title" class="text-[var(--text-primary)] text-2xl sm:text-[25px] font-bold uppercase tracking-tight">
                            PICTURES OF PASANG SHERPA
                        </h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mt-4">
                            <!-- PICTURE 1 -->
                            <button type="button" class="gallery-card group relative h-[194px] w-full overflow-hidden rounded-[5px] bg-white text-left" data-gallery-item data-gallery-group="experience-gallery" data-gallery-image="assets/img/team/pasang-certificate.webp" data-gallery-title="MT ANNAPURNA" data-image="assets/img/team/pasang-certificate.webp" data-title="MT ANNAPURNA">
                                <img src="assets/img/team/pasang-certificate.webp" alt="Pasang Sherpa" width="600" height="400" loading="lazy" decoding="async" class="h-[194px] w-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                            </button>
                            <!-- PICTURE 2 -->
                            <button type="button" class="gallery-card group w-full overflow-hidden rounded-[4px] border border-slate-200 bg-white text-left shadow-sm" data-gallery-item data-gallery-group="experience-gallery" data-gallery-image="assets/img/team/pasang-certificate.webp" data-gallery-title="Pasang Sherpa" data-image="assets/img/team/pasang-certificate.webp" data-title="Pasang Sherpa">
                                <img src="assets/img/team/pasang-certificate.webp" alt="Pasang Sherpa" width="600" height="400" loading="lazy" decoding="async" class="h-[194px] w-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                            </button>
                            <!-- PICTURE 3 -->
                            <button type="button" class="gallery-card group w-full overflow-hidden rounded-[4px] border border-slate-200 bg-white text-left shadow-sm" data-gallery-item data-gallery-group="experience-gallery" data-gallery-image="assets/img/team/pasang-certificate.webp" data-gallery-title="Pasang Sherpa" data-image="assets/img/team/pasang-certificate.webp" data-title="Pasang Sherpa">
                                <img src="assets/img/team/pasang-certificate.webp" alt="Pasang Sherpa" width="600" height="400" loading="lazy" decoding="async" class="h-[194px] w-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                            </button>
                            <!-- PICTURE 4 -->
                            <button type="button" class="gallery-card group w-full overflow-hidden rounded-[4px] border border-slate-200 bg-white text-left shadow-sm" data-gallery-item data-gallery-group="experience-gallery" data-gallery-image="assets/img/team/pasang-certificate.webp" data-gallery-title="Pasang Sherpa" data-image="assets/img/team/pasang-certificate.webp" data-title="Pasang Sherpa">
                                <img src="assets/img/team/pasang-certificate.webp" alt="Pasang Sherpa" width="600" height="400" loading="lazy" decoding="async" class="h-[194px] w-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                            </button>
                            <!-- PICTURE 5 -->
                            <button type="button" class="gallery-card group w-full overflow-hidden rounded-[4px] border border-slate-200 bg-white text-left shadow-sm" data-gallery-item data-gallery-group="experience-gallery" data-gallery-image="assets/img/team/pasang-certificate.webp" data-gallery-title="Pasang Sherpa" data-image="assets/img/team/pasang-certificate.webp" data-title="Pasang Sherpa">
                                <img src="assets/img/team/pasang-certificate.webp" alt="Pasang Sherpa" width="600" height="400" loading="lazy" decoding="async" class="h-[194px] w-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                            </button>
                            <!-- PICTURE 6 -->
                            <button type="button" class="gallery-card group w-full overflow-hidden rounded-[4px] border border-slate-200 bg-white text-left shadow-sm" data-gallery-item data-gallery-group="experience-gallery" data-gallery-image="assets/img/team/pasang-certificate.webp" data-gallery-title="Pasang Sherpa" data-image="assets/img/team/pasang-certificate.webp" data-title="Pasang Sherpa">
                                <img src="assets/img/team/pasang-certificate.webp" alt="Pasang Sherpa" width="600" height="400" loading="lazy" decoding="async" class="h-[194px] w-full object-cover transition-transform duration-300 group-hover:scale-[1.02]">
                            </button>
                        </div>
                    </section>
                    
                </div>
            </div>
        </div>
    </section>
</main>
@include('themes.default.layouts.gallery_image_model')

@stop
