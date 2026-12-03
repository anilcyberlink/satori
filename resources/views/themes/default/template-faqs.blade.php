@extends('themes.default.common.master')
@section('title', $data->post_title)
@section('meta_keyword', $data->meta_keyword)
@section('meta_description', $data->meta_description)
@section('thumbnail', $data->page_thumbnail)
@section('content')

    <main id="main-content" class="satori-{{ $data->post_title }}-page bg-white">

        <section class="relative h-[220px] sm:h-[260px] lg:h-[285px] overflow-hidden"
            aria-labelledby="{{ $data->post_title }}-page-title">
            <img src="{{ $data->page_banner ? asset('uploads/banners/' . $data->page_banner) : asset('theme-assets/about-banner.jpg') }}"
                alt="{{ $data->post_title }}" width="1920" height="600" fetchpriority="high" decoding="async"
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
                        <span class="hover:text-white/80 truncate">
                            {{ $data->post_title }}
                        </span>
                    </nav>
                </div>
            </div>
        </section>

        <section class="relative bg-white py-9 sm:py-11 lg:py-13" aria-labelledby="faq-content-title">
            <div class="mx-auto max-w-8xl px-5 sm:px-8 lg:px-12 xl:px-16">
                <div
                    class="grid grid-cols-1 items-start gap-7 lg:grid-cols-[minmax(0,1fr)_320px] xl:grid-cols-[minmax(0,1fr)_350px] lg:gap-9">
                    <div class="min-w-0">
                        <!-- Section title -->
                        <div class="mb-6 flex items-center justify-between gap-3">
                            <h2 id="faq-content-title"
                                class="text-[28px] font-semibold uppercase leading-none tracking-tight text-[var(--text-primary)] sm:text-3xl lg:text-[32px]">
                                {{ $data->post_title }} RELATED QUESTION
                            </h2>
                            <button type="button" id="faq-toggle-all"
                                class="inline-flex shrink-0 items-center gap-2 rounded-lg border border-[#c5e0eb] bg-[#f2f8fa] px-3 py-2 text-sm font-medium uppercase tracking-wide text-[var(--text-primary)] transition-all duration-200 hover:bg-[#d7ebf3] focus:outline-none focus:ring-2 focus:ring-[var(--teal-brand)]/30"
                                aria-expanded="false" aria-controls="faq-accordion">
                                <i class="fa-solid fa-angles-down text-xs" aria-hidden="true"></i>
                                <span>Open All</span>
                            </button>
                        </div>
                        <div id="faq-accordion" class="mt-3 space-y-2">
                            <article id="faq-01" class="faq-item overflow-hidden rounded-[7px] bg-[#d7ebf3] shadow-sm"
                                data-faq-item data-faq-number="01" data-faq-title="Am I considered a trekker or a climber?">
                                <button type="button"
                                    class="faq-question flex min-h-[50px] w-full items-center gap-3 px-4 py-3.5 text-left transition hover:bg-[#cde5ef] focus:outline-none focus:ring-2 focus:ring-inset focus:ring-[var(--teal-brand)]/30 sm:px-5"
                                    aria-expanded="true" aria-controls="faq-answer-01">
                                    <span class="shrink-0 text-lg font-semibold tracking-wide text-[#141414] sm:text-xl">
                                        01
                                    </span>

                                    <span
                                        class="min-w-0 flex-1 text-base font-medium uppercase leading-relaxed tracking-wide text-[#141414] sm:text-lg lg:text-xl">
                                        AM I CONSIDERED A TREKKER OR A CLIMBER?
                                    </span>

                                    <span
                                        class="faq-icon flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-[var(--figma-navy)] transition-transform duration-300"
                                        aria-hidden="true">
                                        <i class="fa-solid fa-chevron-down text-[20px]"></i>
                                    </span>
                                </button>

                                <div id="faq-answer-01" class="faq-answer">
                                    <div class="border-t border-white/70 px-4 pb-6 pt-4 sm:px-5">
                                        <p
                                            class="text-sm leading-[1.8] text-black sm:text-base lg:text-[17px] text-justify">
                                            This is a very important question for all visitors. Clients should assess which
                                            type of adventure they are capable of handling based on their physical fitness,
                                            previous experience, acceptable level of risk, and desired experience. Trekking
                                            in Nepal is generally considered hiking, with varying levels of difficulty and
                                            required skill. Easy trekking typically involves Class 1–3 terrain, which is
                                            mostly flat or rolling with some rocks and is non-technical, requiring no ropes.
                                            Class 4–5 hiking is considered difficult and may involve navigating
                                            high-altitude passes that can require ropes and crampons. Climbers are expected
                                            to traverse steep rock, ice, and glaciated terrain using specialized techniques
                                            and equipment. Regardless of the adventure level, Satori is committed to
                                            providing organized, high-quality services across all trekking and
                                            mountaineering packages. Many of our clients leave Nepal describing their
                                            experience as luxurious, thanks to Satori Adventure.
                                        </p>
                                    </div>
                                </div>
                            </article>
                        </div>

                        <div id="faq-accordion" class="mt-3 space-y-2">
                            <article id="faq-02"
                                class="faq-item overflow-hidden rounded-[7px] bg-[#d7ebf3] shadow-sm transition-all duration-300"
                                data-faq-item data-faq-number="02"
                                data-faq-title="How will the Nepalese culture differ from my native culture?">
                                <button type="button"
                                    class="faq-question flex min-h-[50px] w-full items-center gap-3 px-4 py-3.5 text-left transition hover:bg-[#cde5ef] focus:outline-none focus:ring-2 focus:ring-inset focus:ring-[var(--teal-brand)]/30 sm:px-5"
                                    aria-expanded="false" aria-controls="faq-answer-02">
                                    <span class="shrink-0 text-lg font-semibold tracking-wide text-[#141414] sm:text-xl">
                                        02
                                    </span>
                                    <span
                                        class="min-w-0 flex-1 text-base font-medium uppercase leading-relaxed tracking-wide text-[#141414] sm:text-lg lg:text-xl">
                                        HOW WILL THE NEPALESE CULTURE DIFFER FROM MY NATIVE CULTURE?
                                    </span>
                                    <span
                                        class="faq-icon flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-[var(--text-primary)] transition-transform duration-300"
                                        aria-hidden="true">
                                        <i class="fa-solid fa-chevron-down text-[20px]">
                                        </i>
                                    </span>
                                </button>
                                <div id="faq-answer-02" class="faq-answer hidden">
                                    <div class="border-t border-white/70 px-4 pb-6 pt-4 sm:px-5">
                                        <p
                                            class="text-sm leading-[1.8] text-black sm:text-base lg:text-[17px] text-justify">
                                            When traveling to Nepal, visitors may encounter different cultures, attitudes,
                                            and ways of doing things compared with their home country. As a developing
                                            country, travel arrangements may not always be as streamlined as visitors
                                            expect. English is widely spoken among tourism professionals, while
                                            communication may be more limited in local villages. Visitors should also be
                                            prepared for differences in food handling, hygiene, and toilet facilities. A
                                            flexible attitude, a good sense of humor, and a willingness to go with the flow
                                            can greatly enhance the overall travel experience.
                                        </p>
                                    </div>
                                </div>
                            </article>
                            <article id="faq-03" class="faq-item overflow-hidden rounded-[7px] bg-[#d7ebf3] shadow-sm"
                                data-faq-item data-faq-number="03"
                                data-faq-title="Will Satori Adventures be the best holiday planner for me?">
                                <button type="button"
                                    class="faq-question flex min-h-[50px] w-full items-center gap-3 px-4 py-3.5 text-left transition hover:bg-[#cde5ef] focus:outline-none focus:ring-2 focus:ring-inset focus:ring-[var(--teal-brand)]/30 sm:px-5"
                                    aria-expanded="false" aria-controls="faq-answer-03"><span
                                        class="shrink-0 text-lg font-semibold tracking-wide text-[#141414] sm:text-xl">
                                        03
                                    </span>
                                    <span
                                        class="min-w-0 flex-1 text-base font-medium uppercase leading-relaxed tracking-wide text-[#141414] sm:text-lg lg:text-xl">
                                        WILL SATORI ADVENTURES BE THE BEST HOLIDAY PLANNER FOR ME?
                                    </span>
                                    <span
                                        class="faq-icon flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-[var(--figma-navy)] transition-transform duration-300"
                                        aria-hidden="true">
                                        <i class="fa-solid fa-chevron-down text-[20px]">
                                        </i>
                                    </span>
                                </button>
                                <div id="faq-answer-03" class="faq-answer hidden">
                                    <div class="border-t border-white/70 px-4 pb-6 pt-4 sm:px-5">
                                        <p
                                            class="text-sm leading-[1.8] text-black sm:text-base lg:text-[17px] text-justify">
                                            Satori Adventures offers cultural activities and outdoor excursions for
                                            travelers who enjoy staying active and exploring new places. The team considers
                                            physical fitness, age, and previous experience when planning each adventure.
                                            Clients can ask questions throughout the planning process, modify their
                                            itinerary, choose their preferred accommodation and transportation, and decide
                                            how much support they would like from the company.
                                        </p>
                                    </div>
                                </div>
                            </article>
                            <article id="faq-04" class="faq-item overflow-hidden rounded-[7px] bg-[#d7ebf3] shadow-sm"
                                data-faq-item data-faq-number="04"
                                data-faq-title="Is Nepal politically safe and stable after the consultations?">
                                <button type="button"
                                    class="faq-question flex min-h-[50px] w-full items-center gap-3 px-4 py-3.5 text-left transition hover:bg-[#cde5ef] focus:outline-none focus:ring-2 focus:ring-inset focus:ring-[var(--teal-brand)]/30 sm:px-5"
                                    aria-expanded="false" aria-controls="faq-answer-04">
                                    <span class="shrink-0 text-lg font-semibold tracking-wide text-[#141414] sm:text-xl">
                                        04
                                    </span>
                                    <span
                                        class="min-w-0 flex-1 text-base font-medium uppercase leading-relaxed tracking-wide text-[#141414] sm:text-lg lg:text-xl">
                                        IS NEPAL POLITICALLY SAFE AND STABLE AFTER THE CONSULTATIONS?
                                    </span>
                                    <span
                                        class="faq-icon flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-[var(--figma-navy)] transition-transform duration-300"
                                        aria-hidden="true">
                                        <i class="fa-solid fa-chevron-down text-[20px]">
                                        </i>
                                    </span>
                                </button>
                                <div id="faq-answer-04" class="faq-answer hidden">
                                    <div class="border-t border-white/70 px-4 pb-6 pt-4 sm:px-5">
                                        <p
                                            class="text-sm leading-[1.8] text-black sm:text-base lg:text-[17px] text-justify">
                                            Nepal is a democratic republic with many political parties, ideologies, and
                                            leaders. While disturbances may occur in some parts of the country, these
                                            generally do not affect everyday life or tourism in other areas. Current travel
                                            conditions should always be checked before departure.
                                        </p>
                                    </div>
                                </div>
                            </article>
                            <!-- FAQ 05 -->
                            <article id="faq-05" class="faq-item overflow-hidden rounded-[7px] bg-[#d7ebf3] shadow-sm"
                                data-faq-item data-faq-number="05"
                                data-faq-title="What essential documents do I need to bring with me on tour?">
                                <button type="button"
                                    class="faq-question flex min-h-[50px] w-full items-center gap-3 px-4 py-3.5 text-left transition hover:bg-[#cde5ef] focus:outline-none focus:ring-2 focus:ring-inset focus:ring-[var(--teal-brand)]/30 sm:px-5"
                                    aria-expanded="false" aria-controls="faq-answer-05">
                                    <span class="shrink-0 text-lg font-semibold tracking-wide text-[#141414] sm:text-xl">
                                        05
                                    </span>
                                    <span
                                        class="min-w-0 flex-1 text-base font-medium uppercase leading-relaxed tracking-wide text-[#141414] sm:text-lg lg:text-xl">
                                        WHAT ESSENTIAL DOCUMENTS DO I NEED TO BRING WITH ME ON TOUR?
                                    </span>
                                    <span
                                        class="faq-icon flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-[var(--figma-navy)] transition-transform duration-300"
                                        aria-hidden="true">
                                        <i class="fa-solid fa-chevron-down text-[20px]">
                                        </i>
                                    </span>
                                </button>
                                <div id="faq-answer-05" class="faq-answer hidden">
                                    <div class="border-t border-white/70 px-4 pb-6 pt-4 sm:px-5">
                                        <p
                                            class="text-sm leading-[1.8] text-black sm:text-base lg:text-[17px] text-justify">
                                            Travelers should carry a passport valid for at
                                            least six months, the required Nepal visa or
                                            documentation for obtaining it, travel insurance
                                            including appropriate medical evacuation coverage,
                                            and a printed or confirmed flight ticket. Indian
                                            residents may use an accepted government-issued
                                            identity document according to the applicable rules.
                                        </p>
                                    </div>
                                </div>
                            </article>
                            <!-- =================================================
                                 FAQ 06
                            ================================================== -->
                            <article id="faq-06" class="faq-item overflow-hidden rounded-[7px] bg-[#d7ebf3] shadow-sm"
                                data-faq-item data-faq-number="06" data-faq-title="Will I need visas for Nepal?">
                                <button type="button"
                                    class="faq-question flex min-h-[50px] w-full items-center gap-3 px-4 py-3.5 text-left transition hover:bg-[#cde5ef] focus:outline-none focus:ring-2 focus:ring-inset focus:ring-[var(--teal-brand)]/30 sm:px-5"
                                    aria-expanded="false" aria-controls="faq-answer-06">
                                    <span class="shrink-0 text-lg font-semibold tracking-wide text-[#141414] sm:text-xl">
                                        06
                                    </span>
                                    <span
                                        class="min-w-0 flex-1 text-base font-medium uppercase leading-relaxed tracking-wide text-[#141414] sm:text-lg lg:text-xl">
                                        WILL I NEED VISAS FOR NEPAL?
                                    </span>
                                    <span
                                        class="faq-icon flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-[var(--figma-navy)] transition-transform duration-300"
                                        aria-hidden="true">
                                        <i class="fa-solid fa-chevron-down text-[20px]">
                                        </i>
                                    </span>
                                </button>
                                <div id="faq-answer-06" class="faq-answer hidden">
                                    <div class="border-t border-white/70 px-4 pb-6 pt-4 sm:px-5">
                                        <p
                                            class="text-sm leading-[1.8] text-black sm:text-base lg:text-[17px] text-justify">
                                            Visa requirements depend on your nationality and
                                            the countries you will visit. Many visitors can
                                            obtain a Nepal entry visa on arrival, while certain
                                            nationalities need to arrange their visa through
                                            their local embassy in advance. Travelers should
                                            confirm the latest requirements with the relevant
                                            embassy or official authority before departure.
                                        </p>
                                    </div>
                                </div>
                            </article>
                            <!-- =================================================
                                 FAQ 07
                            ================================================== -->
                            <article id="faq-07" class="faq-item overflow-hidden rounded-[7px] bg-[#d7ebf3] shadow-sm"
                                data-faq-item data-faq-number="07" data-faq-title="How hard is the trekking in Nepal?">
                                <button type="button"
                                    class="faq-question flex min-h-[50px] w-full items-center gap-3 px-4 py-3.5 text-left transition hover:bg-[#cde5ef] focus:outline-none focus:ring-2 focus:ring-inset focus:ring-[var(--teal-brand)]/30 sm:px-5"
                                    aria-expanded="false" aria-controls="faq-answer-07">
                                    <span class="shrink-0 text-lg font-semibold tracking-wide text-[#141414] sm:text-xl">
                                        07
                                    </span>
                                    <span
                                        class="min-w-0 flex-1 text-base font-medium uppercase leading-relaxed tracking-wide text-[#141414] sm:text-lg lg:text-xl">
                                        HOW HARD IS THE TREKKING IN NEPAL?
                                    </span>
                                    <span
                                        class="faq-icon flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-[var(--figma-navy)] transition-transform duration-300"
                                        aria-hidden="true">
                                        <i class="fa-solid fa-chevron-down text-[20px]">
                                        </i>
                                    </span>
                                </button>
                                <div id="faq-answer-07" class="faq-answer hidden">
                                    <div class="border-t border-white/70 px-4 pb-6 pt-4 sm:px-5">
                                        <p
                                            class="text-sm leading-[1.8] text-black sm:text-base lg:text-[17px] text-justify">
                                            The difficulty depends on preparation, age, physical
                                            fitness, previous experience, the time available
                                            in the mountains and the route selected. Nepal has
                                            hundreds of trekking trails and different levels of
                                            difficulty. Good preparation, adequate food and water,
                                            mental attitude and appropriate acclimatization are
                                            important for a successful Himalayan trek.
                                        </p>
                                    </div>
                                </div>
                            </article>
                        </div>
                    </div>
                    <!--RIGHT — ON THIS PAGE-->
                    <!-- LEFT: FAQ ON THIS PAGE -->
                    <aside
                        class="sticky top-6 hidden w-full overflow-hidden rounded-[10px] border border-slate-200 bg-[#E2E2E2] lg:mt-[64px] lg:block">
                        <!-- Header -->
                        <div class="flex items-center gap-3 rounded-t-sm bg-[var(--header)] px-5 py-3.5">
                            <div
                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-[7px] bg-white/15 text-white">
                                <i class="fa-solid fa-person-hiking text-lg" aria-hidden="true"></i>
                            </div>
                            <h2 id="faq-toc-title" class="text-xl font-medium uppercase tracking-[0.08em] text-white">
                                ON THIS PAGE
                            </h2>
                        </div>
                        <!-- Links -->
                        <nav aria-label="FAQ questions" class="bg-[#E2E2E2]">
                            <?php
                        $tocItems = [
                            [
                                'id' => 'faq-01',
                                'number' => '01',
                                'title' => 'How will the Nepalese culture differ from my native culture?',
                            ],
                            [
                                'id' => 'faq-02',
                                'number' => '02',
                                'title' => 'Will Satori Adventures be the best holiday planner for me?',
                            ],
                            [
                                'id' => 'faq-03',
                                'number' => '03',
                                'title' => 'Is Nepal politically safe and stable after the consultations?',
                            ],
                            [
                                'id' => 'faq-04',
                                'number' => '04',
                                'title' => 'How hard is the trekking in Nepal?',
                            ],
                            [
                                'id' => 'faq-05',
                                'number' => '05',
                                'title' => 'What Essential Documents Do I Need To Bring With Me On Tour?',
                            ],
                            [
                                'id' => 'faq-06',
                                'number' => '06',
                                'title' => 'Will I Need Visas For Nepal?',
                            ],
                        ];
                        foreach ($tocItems as $index => $toc): ?>
                            <a href="#<?= htmlspecialchars($toc['id']) ?>"
                                class="faq-toc-link group flex items-center justify-between border-b-2 border-slate-200 bg-[#F2F8FA] px-4 py-3 text-lg font-medium text-[var(--text-primary)] transition-all duration-200 hover:bg-[#f5f9fb] hover:text-[var(--teal-brand)]"
                                data-faq-target="<?= htmlspecialchars($toc['id']) ?>">
                                <span class="flex items-center gap-2">
                                    <span
                                        class="faq-toc-icon flex h-4 w-4 shrink-0 items-center justify-center text-[var(--text-primary)] transition-all duration-200 group-hover:text-[var(--teal-brand)]">
                                        <i class="fa-solid fa-caret-right text-sm" aria-hidden="true"></i>
                                    </span>
                                    <span>
                                        <?= htmlspecialchars($toc['title']) ?>
                                    </span>
                                </span>
                            </a>
                            <?php endforeach; ?>
                        </nav>
                    </aside>
                </div>
            </div>
        </section>

        <!-- RELATED FAQS -->
        <section id="related-faqs" class="relative overflow-hidden bg-[#d7ebf3] py-9 sm:py-11 lg:py-13"
            aria-labelledby="related-faqs-title">
            <div class="absolute -top-1 left-0 right-0 z-10 h-[10px] sm:h-[20px] lg:h-[30px] pointer-events-none"
                aria-hidden="true">
                <img src="{{ asset('theme-assets/img/background/decorative-design.webp')}}" alt="Decorative design"
                    class="absolute bottom-0 left-0 h-full w-full object-cover object-bottom">
            </div>
            <div class="mx-auto max-w-8xl px-5 sm:px-8 lg:px-12 xl:px-16">
                <!-- Header -->
                <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <div class="border-l-8 border-[var(--teal-brand)] pl-3 sm:pl-4">
                            <h2 id="related-faqs-title"
                                class="text-3xl font-bold capitalize leading-none tracking-tight text-[var(--text-primary)] sm:text-4xl lg:text-[39px]">
                                Related FAQS
                            </h2>
                            <p class="text-base font-normal text-black sm:text-[17px]">
                            </p>
                        </div>
                    </div>
                </div>
                <!-- RELATED FAQ CARDS -->
                <div id="related-faq-grid"
                    class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 gap-7 lg:gap-8">
                    @foreach ($related as $row)
                        <article
                            class="related-faq-card group overflow-hidden rounded-lg bg-white shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-xl"
                            data-related-faq data-title="{{ $row->post_title }}"
                            data-category="{{ $row->uri }}"
                            data-date="{{ $row->created_at->format('Y-m-d') }}">
                            <a href="{{ route('page.pagedetail', ['parentUri' => $post_type->uri, 'uri' => $row->uri]) }}"
                                class="block h-full" aria-label="Read {{ $row->post_title }}">
                                <!-- Image -->
                                <div class="relative h-[270px] overflow-hidden bg-slate-100">
                                    <img src="{{ $row->page_thumbnail ? asset('uploads/medium/' . $row->page_thumbnail) : asset('theme-assets/document-placeholder.webp') }}"
                                        alt="{{ $row->post_title }}" loading="lazy" decoding="async"
                                        class="h-full w-full object-cover opacity-90 transition duration-700 group-hover:scale-105">
                                    <div class="absolute inset-0 bg-white/30" aria-hidden="true"></div>
                                    <!-- Category -->
                                    @if($row->sub_title)
                                        <span
                                            class="absolute left-3 top-3 rounded-full bg-[var(--text-primary)] px-2 py-1 text-[13px] font-semibold uppercase tracking-wide text-white">
                                            {{ $row->sub_title }}
                                        </span>
                                    @endif
                                </div>
                                <!-- Card footer -->
                                <div class="bg-white px-4 py-3.5">
                                    <div class="flex items-center gap-3 text-sm font-normal text-black sm:text-[15px]">
                                        <span class="flex items-center gap-1.5">
                                            <i class="fa-regular fa-calendar text-[var(--teal-brand)]"
                                                aria-hidden="true"></i>
                                            {{ $row->created_at->format('Y-m-d') }}
                                        </span>
                                        <span class="h-1 w-1 rounded-full bg-slate-300" aria-hidden="true"></span>
                                    </div>
                                    <h3
                                        class="mt-2 text-2xl font-semibold capitalize leading-tight tracking-wide text-[var(--teal-brand)] transition group-hover:text-[var(--figma-navy)] sm:text-[25px]">
                                        {{ $row->post_title }}
                                    </h3>
                                </div>
                            </a>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    </main>

@endsection

@section('schema')

@endsection
