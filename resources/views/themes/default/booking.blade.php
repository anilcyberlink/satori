@extends('themes.default.common.master')
@section('title', 'Trip booking')
@section('meta_keyword', '')
@section('meta_description', 'SATORI ADVENTURES FIRMLY BELIEVES IN PROVIDING THE HIGHEST QUALITY OF SERVICE IN TREKKING')
@section('content')

    <main id="main-content" class="bg-white">
        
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
                            BOOK Your Trip </h1>
                        <p class="mt-2 text-white text-xs sm:text-sm md:text-[15px] lg:text-[17px] font-semibold capitalize tracking-wide leading-snug break-words"
                            style="color:white !important;">{{ $trip->trip_title }}</p>
                    </div>
                    <!-- Breadcrumb -->
                    <nav aria-label="Breadcrumb"
                        class="flex shrink-0 items-center gap-2 bg-[var(--text-primary)] text-sm md:text-[16px] lg:text-[17px] capitalize font-medium text-white backdrop-blur-sm px-3 sm:px-4 py-2 rounded-md whitespace-nowrap max-w-fit overflow-hidden">
                        <a href="{{ url('/') }}" class="transition-colors hover:text-white/80 shrink-0">
                            Home
                        </a>
                        <span class="shrink-0">/</span>
                        <span class="hover:text-white/80 truncate">
                            BOOK YOUR TRIP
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
                            BOOK Your Trip </h1>
                        <p class="mt-2 text-white text-xs sm:text-sm md:text-[15px] lg:text-[17px] font-semibold capitalize tracking-wide leading-snug break-words"
                            style="color:white !important;">{{ $trip->trip_title }}</p>
                    </div>
                    <!-- Breadcrumb -->
                    <nav aria-label="Breadcrumb"
                        class="flex shrink-0 items-center gap-2 bg-[var(--text-primary)] text-sm md:text-[16px] lg:text-[17px] capitalize font-medium text-white backdrop-blur-sm px-3 sm:px-4 py-2 rounded-md whitespace-nowrap max-w-fit overflow-hidden">
                        <a href="{{ url('/') }}" class="transition-colors hover:text-white/80 shrink-0">
                            Home
                        </a>
                        <span class="shrink-0">/</span>
                        <span class="hover:text-white/80 truncate">
                            BOOK YOUR TRIP
                        </span>
                    </nav>
                </div>
            </div>
        </section>

        <!-- PLAN YOUR TRIP -->
        <section class="bg-white py-8 sm:py-10 lg:py-12" aria-labelledby="personal-details-title">
            <div class="mx-auto max-w-8xl px-5 sm:px-8 lg:px-12 xl:px-16">
                <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-[300px_minmax(0,1fr)] xl:grid-cols-[380px_minmax(0,1fr)] lg:gap-7">

                    <!-- RIGHT — TRIP DETAIL -->
                    <aside class="overflow-hidden rounded-[5px] border border-slate-200 bg-white shadow-sm"
                        aria-labelledby="trip-detail-title">
                        <!-- Header -->
                        <div class="flex items-center gap-2.5 bg-[var(--header)] px-4 py-3">
                            <span class="flex h-8 w-8 items-center justify-center rounded bg-white/15 text-white"
                                aria-hidden="true">
                                <i class="fa-solid fa-person-hiking text-2xl p-2"></i>
                            </span>
                            <h2 id="trip-detail-title"
                                class="text-xl font-medium uppercase tracking-[0.08em] text-white sm:text-base">
                                TRIP DETAIL
                            </h2>
                        </div>
                        <!-- Trip Image -->
                        <a href="{{ route('trip.tripdetail',$trip->uri ) }}">
                            <div class="relative h-[245px] overflow-hidden sm:h-[200px] lg:h-[245px]">
                                <img src="{{ $trip->thumbnail ? asset('uploads/thumbnails/' . $trip->thumbnail) : asset('theme-assets/img/booking/chulu-west-climbing.webp')}}" alt="{{ $trip->trip_title }}" width="900" height="600" loading="lazy" decoding="async" class="h-full w-full object-cover">

                                <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent" aria-hidden="true"></div>
                            </div>
                        </a>
                        <!-- Trip Information -->
                        <div class="px-4 py-3.5 sm:px-5 sm:py-4 bg-[#f2f8fa]">
                            <a href="{{ route('trip.tripdetail',$trip->uri ) }}">
                                <h3 class="text-[13px] font-semibold uppercase leading-tight tracking-wide text-[var(--text-primary)] sm:text-[25px]">
                                    {{ $trip->trip_title }}
                                </h3>
                            </a>
                            <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1.5 text-black">
                                <span class="flex items-center gap-2 text-[17px] font-normal">
                                    <i class="fa-solid fa-mountain text-[var(--teal-brand)]" aria-hidden="true"></i>
                                    {{ $trip->max_altitude }}m
                                </span>
                                @if($schedule)
                                    <span class="flex items-center gap-2 text-[17px] font-normal">
                                        <i class="fa-solid fa-stopwatch text-[var(--teal-brand)]" aria-hidden="true"></i>
                                        {{ $schedule->end_date ? \Carbon\Carbon::parse($schedule->start_date)->diffInDays(\Carbon\Carbon::parse($schedule->end_date)) + 1 : 'N/A' }} {{ $schedule->end_date ? 'Days' : '' }}
                                    </span>
                                @else
                                    <span class="flex items-center gap-2 text-[17px] font-normal">
                                        <i class="fa-solid fa-stopwatch text-[var(--teal-brand)]" aria-hidden="true"></i>
                                        {{ $trip->duration }} Days
                                    </span>
                                @endif
                            </div>
                        </div>
                    </aside>

                    <!-- LEFT — PERSONAL DETAILS -->
                    <div class="min-w-0 rounded-[5px] border border-[#D9D9D9] bg-white shadow-sm">
                        @if (session('success'))
                            <div id="confirmationContainer"
                                class="bg-white border border-slate-200 rounded-lg shadow-sm p-5 sm:p-8 space-y-4">
                                <div class="text-center pb-4 border-b border-slate-100">
                                    <div
                                        class="w-12 h-12 bg-emerald-100 text-emerald-700 rounded-full flex items-center justify-center mx-auto mb-3 font-bold text-xl">
                                        ✓
                                    </div>
                                    <h2 class="text-lg sm:text-xl font-bold text-slate-900">Booking Request Submitted Successfully!</h2>
                                    <p class="text-sm text-slate-600 mt-2">
                                        Thank you for choosing {{ $setting->site_name }}. Your trip booking request has been received successfully. Our team will review your request and contact you shortly to confirm availability and discuss the next steps.
                                    </p>
                                </div>

                                <div class="text-center border-t border-slate-100 pt-5">
                                    <h3 class="text-lg font-bold text-slate-900">{{ $setting->site_name }}</h3>
                                    <p class="text-sm text-slate-500 mt-2">Have questions about your booking? Feel free to contact us.</p>
                                    <a  class="inline-block text-sm font-medium text-emerald-700 hover:text-emerald-800 mt-1">
                                        {{ $setting->email_primary }}
                                    </a>
                                </div>

                                <div class="flex flex-col items-center pt-2">
                                    <a href="{{ route('page.join-group') }}"
                                        class="inline-flex items-center justify-center px-6 py-2.5 bg-slate-900 text-white text-sm font-semibold rounded-lg hover:bg-slate-800 transition-colors">
                                        Book Another Trip
                                    </a>
                                    <a href="{{ url('/') }}"
                                        class="inline-block mt-3 text-sm underline text-slate-500 hover:text-slate-800">
                                        Back to Homepage
                                    </a>
                                </div>
                            </div>
                        @else
                            <!-- Form Header -->
                            <div class="px-5 pt-3.5 sm:px-6 sm:pt-4">
                                <div class="flex items-center gap-3">
                                    <h2 id="booking-form-title"
                                        class="shrink-0 text-xl sm:text-2xl md:text-[29px] font-semibold uppercase tracking-wide text-[var(--figma-navy)]">
                                        PERSONAL DETAILS
                                    </h2>
                                    <div class="h-px flex-1 bg-[#D9D9D9]"></div>
                                    <i class="fa-solid fa-mountain text-xl sm:text-2xl md:text-[29px] text-[var(--figma-navy)]" aria-hidden="true"></i>
                                </div>
                            </div>

                            <!-- Form -->
                            <form id="trip-booking-form" action="{{ route('book-trip-success') }}" method="POST" data-recaptcha data-recaptcha-action="booking" class="px-5 pb-4 sm:px-6 sm:pb-5">
                                @csrf
                                <input type="hidden" name="g_recaptcha_response" />
                                <input type="hidden" name="booking_type" value="{{ $bookingType ?? '' }}">

                                @if($schedule)
                                    <input type="hidden" name="schedule_id" value="{{ $schedule->id }}">
                                @endif
                                <!-- SELECT PACKAGE -->
                                <div>
                                    <label for="package" class="mb-1.5 block sm:text-[18px] text-[20px] font-normal text-[#343434]">
                                        Select A Package
                                        <span class="text-red-500 text-lg sm:text-xl md:text-[24px]" aria-hidden="true">*</span>
                                    </label>
                                    <div class="relative">
                                        <select id="package" name="trip_uri" required aria-describedby="package-error"
                                            class="h-9 w-full appearance-none rounded-[2px] border border-[#D9D9D9] bg-white px-3 pr-9 text-[16px] font-medium text-slate-600 outline-none transition focus:border-[var(--teal-brand)] focus:ring-2 focus:ring-[var(--teal-brand)]/10">
                                            <option value="{{ $trip->uri }}">{{ $trip->trip_title }}</option>
                                        </select>
                                        <i class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-[16px] text-slate-500 fa-solid fa-chevron-down"
                                            aria-hidden="true"></i>
                                    </div>
                                    <p id="package-error" class="mt-1 hidden text-sm font-medium text-red-500" role="alert">
                                    </p>
                                </div>

                                <!-- NAME / EMAIL -->
                                <div class="mt-3.5 grid grid-cols-1 gap-3 sm:grid-cols-2">
                                    <div>
                                        <label for="full-name"
                                            class="mb-1.5 block sm:text-[18px] text-[20px] font-normal text-[#343434]">
                                            Full Name
                                            <span class="text-red-500 text-lg sm:text-xl md:text-[24px]" aria-hidden="true">*</span>
                                        </label>
                                        <input id="full-name" name="full_name" type="text" autocomplete="name" required
                                            aria-describedby="full-name-error"
                                            class="h-10 w-full rounded-[2px] border border-[#D9D9D9] bg-white px-3 text-[17px] font-normal text-black outline-none transition placeholder:text-[#343434] focus:border-[var(--teal-brand)] focus:ring-2 focus:ring-[var(--teal-brand)]/10 sm:h-10 sm:text-base"
                                            placeholder="Enter your full name">
                                        <p id="full-name-error" class="mt-1 hidden text-sm font-medium text-red-500"
                                            role="alert"></p>
                                    </div>
                                    <div>
                                        <label for="email"
                                            class="mb-1.5 block sm:text-[18px] text-[20px] font-normal text-[#343434]">
                                            Email
                                            <span class="text-red-500 text-lg sm:text-xl md:text-[24px]" aria-hidden="true">*</span>
                                        </label>
                                        <input id="email" name="email" type="email" autocomplete="email" required
                                            aria-describedby="email-error"
                                            class="h-10 w-full rounded-[2px] border border-[#D9D9D9] bg-white px-3 text-[17px] font-normal text-black outline-none transition placeholder:text-[#343434] focus:border-[var(--teal-brand)] focus:ring-2 focus:ring-[var(--teal-brand)]/10 sm:h-10 sm:text-base"
                                            placeholder="Enter your email">
                                        <p id="email-error" class="mt-1 hidden text-sm font-medium text-red-500" role="alert">
                                        </p>
                                    </div>
                                </div>

                                <!-- PHONE / TRAVELLERS -->
                                <div class="mt-3.5 grid grid-cols-1 gap-3 sm:grid-cols-2">
                                    <div>
                                        <label for="phone"
                                            class="mb-1.5 block sm:text-[18px] text-[20px] font-normal text-[#343434]">
                                            Phone/Mobile Number
                                            <span class="text-red-500 text-lg sm:text-xl md:text-[24px]" aria-hidden="true">*</span>
                                        </label>
                                        <input id="phone" name="phone" type="text" autocomplete="tel" required
                                            aria-describedby="phone-error"
                                            class="h-10 w-full rounded-[2px] border border-[#D9D9D9] bg-white px-3 text-[17px] font-normal text-black outline-none transition placeholder:text-[#343434] focus:border-[var(--teal-brand)] focus:ring-2 focus:ring-[var(--teal-brand)]/10 sm:h-10 sm:text-base"
                                            placeholder="+977">
                                        <p id="phone-error" class="mt-1 hidden text-sm font-medium text-red-500"
                                            role="alert"></p>
                                    </div>
                                    <div>
                                        <label for="travellers"
                                            class="mb-1.5 block sm:text-[18px] text-[20px] font-normal text-[#343434]">
                                            No Of Travellers
                                            <span class="text-red-500 text-lg sm:text-xl md:text-[24px]" aria-hidden="true">*</span>
                                        </label>
                                        <input id="travellers" name="travellers" type="number" min="1"
                                            max="50" value="1" required aria-describedby="travellers-error"
                                            class="h-9 w-full rounded-[2px] border border-slate-200 bg-white px-3 text-[16px] font-medium text-slate-700 outline-none transition focus:border-[var(--teal-brand)] focus:ring-2 focus:ring-[var(--teal-brand)]/10 sm:h-10 sm:text-base">
                                        <p id="travellers-error" class="mt-1 hidden text-sm font-medium text-red-500"
                                            role="alert"></p>
                                    </div>
                                </div>

                                <!-- ADULT / CHILD PAX -->
                                <div class="mt-3.5 grid grid-cols-1 gap-3 sm:grid-cols-2">
                                    <div>
                                        <label for="adult-pax"
                                            class="mb-1.5 block sm:text-[18px] text-[20px] font-normal text-[#343434]">Adult
                                            Pax <span class="text-red-500 text-lg sm:text-xl md:text-[24px]" aria-hidden="true">*</span></label>
                                        <div
                                            class="flex h-10 w-full items-stretch overflow-hidden rounded-[2px] border border-[#D9D9D9] bg-white">
                                            <button type="button" data-pax-target="adult-pax" data-step="-1"
                                                aria-label="Decrease adult pax"
                                                class="w-11 shrink-0 border-r border-[#D9D9D9] text-xl text-slate-600 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-[var(--teal-brand)]">−</button><input
                                                id="adult-pax" name="adult_pax" type="number" min="1"
                                                max="50" value="1" required aria-describedby="adult-pax-error"
                                                class="h-full min-w-0 w-full border-0 bg-white px-3 text-center text-[16px] font-medium text-slate-700 outline-none focus:ring-2 focus:ring-inset focus:ring-[var(--teal-brand)]/10"><button
                                                type="button" data-pax-target="adult-pax" data-step="1"
                                                aria-label="Increase adult pax"
                                                class="w-11 shrink-0 border-l border-[#D9D9D9] text-xl text-slate-600 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-[var(--teal-brand)]">+</button>
                                        </div>
                                        <p id="adult-pax-error" class="mt-1 hidden text-sm font-medium text-red-500"
                                            role="alert"></p>
                                    </div>

                                    <div>
                                        <label for="children-pax"
                                            class="mb-1.5 block sm:text-[18px] text-[20px] font-normal text-[#343434]">Children
                                            Pax <span class="text-red-500 text-[24px]" aria-hidden="true"></span></label>
                                        <div
                                            class="flex h-10 w-full items-stretch overflow-hidden rounded-[2px] border border-[#D9D9D9] bg-white">
                                            <button type="button" data-pax-target="children-pax" data-step="-1"
                                                aria-label="Decrease children pax"
                                                class="w-11 shrink-0 border-r border-[#D9D9D9] text-xl text-slate-600 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-[var(--teal-brand)]">−</button><input
                                                id="children-pax" name="children_pax" type="number" min="0"
                                                max="50" value="0" aria-describedby="children-pax-error"
                                                class="h-full min-w-0 w-full border-0 bg-white px-3 text-center text-[16px] font-medium text-slate-700 outline-none focus:ring-2 focus:ring-inset focus:ring-[var(--teal-brand)]/10"><button
                                                type="button" data-pax-target="children-pax" data-step="1"
                                                aria-label="Increase children pax"
                                                class="w-11 shrink-0 border-l border-[#D9D9D9] text-xl text-slate-600 transition hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-[var(--teal-brand)]">+</button>
                                        </div>
                                        <p id="children-pax-error" class="mt-1 hidden text-sm font-medium text-red-500"
                                            role="alert"></p>
                                    </div>
                                </div>

                                <!-- ADDRESS / COUNTRY -->
                                <div class="mt-3.5 grid grid-cols-1 gap-3 sm:grid-cols-2">
                                    <div>
                                        <label for="address"
                                            class="mb-1.5 block sm:text-[18px] text-[20px] font-normal text-[#343434]">Address
                                            <span class="text-red-500 text-lg sm:text-xl md:text-[24px]" aria-hidden="true">*</span></label>
                                        <input id="address" name="address" type="text" autocomplete="street-address"
                                            required aria-describedby="address-error"
                                            class="h-10 w-full rounded-[2px] border border-[#D9D9D9] bg-white px-3 text-[17px] font-normal text-black outline-none transition placeholder:text-[#343434] focus:border-[var(--teal-brand)] focus:ring-2 focus:ring-[var(--teal-brand)]/10 sm:h-10 sm:text-base"
                                            placeholder="Enter your address">
                                        <p id="address-error" class="mt-1 hidden text-sm font-medium text-red-500"
                                            role="alert"></p>
                                    </div>
                                    <div>
                                        <label for="country"
                                            class="mb-1.5 block sm:text-[18px] text-[20px] font-normal text-[#343434]">Country
                                            <span class="text-red-500 text-lg sm:text-xl md:text-[24px]" aria-hidden="true">*</span></label>
                                        <select id="country" name="country" autocomplete="country-name" required
                                            aria-describedby="country-error"
                                            class="h-10 w-full rounded-[2px] border border-[#D9D9D9] bg-white px-3 text-[16px] font-medium text-slate-600 outline-none transition focus:border-[var(--teal-brand)] focus:ring-2 focus:ring-[var(--teal-brand)]/10">
                                            @include('themes.default.common.country')
                                        </select>
                                        <p id="country-error" class="mt-1 hidden text-sm font-medium text-red-500"
                                            role="alert"></p>
                                    </div>
                                </div>

                                <!-- WHATSAPP / VIBER CONTACT -->
                                <div class="mt-3.5 grid grid-cols-1 gap-3 sm:grid-cols-2">
                                    <div>
                                        <label for="whatsapp-viber"
                                            class="mb-1.5 block sm:text-[18px] text-[20px] font-normal text-[#343434]">WhatsApp
                                            / Viber Contact No.<span class="text-red-500 text-[24px]"
                                                aria-hidden="true"></span></label>
                                        <input id="whatsapp-viber" name="whatsapp_viber" type="tel" autocomplete="tel"
                                            aria-describedby="whatsapp-viber-error"
                                            class="h-10 w-full rounded-[2px] border border-[#D9D9D9] bg-white px-3 text-[17px] font-normal text-black outline-none transition placeholder:text-[#343434] focus:border-[var(--teal-brand)] focus:ring-2 focus:ring-[var(--teal-brand)]/10 sm:h-10 sm:text-base"
                                            placeholder="+977">
                                        <p id="whatsapp-viber-error" class="mt-1 hidden text-sm font-medium text-red-500"
                                            role="alert"></p>
                                    </div>
                                    <div>
                                        <span
                                            class="mb-1.5 block sm:text-[18px] text-[20px] font-normal text-[#343434]">Preferred
                                            Contact Method <span class="text-red-500 text-[24px]"
                                                aria-hidden="true">*</span></span>
                                        <div id="preferred-contact-method-group"
                                            class="flex min-h-10 flex-wrap items-center gap-x-4 gap-y-2 rounded-[2px] border border-[#D9D9D9] bg-white px-3 py-2"
                                            role="radiogroup" aria-describedby="preferred-contact-method-error"><label
                                                class="inline-flex cursor-pointer items-center gap-1.5 text-[15px] text-[#343434]"><input
                                                    type="radio" name="preferred_contact_method" value="whatsapp"
                                                    class="h-4 w-4 accent-[var(--teal-brand)]" required> WhatsApp</label><label
                                                class="inline-flex cursor-pointer items-center gap-1.5 text-[15px] text-[#343434]"><input
                                                    type="radio" name="preferred_contact_method" value="viber"
                                                    class="h-4 w-4 accent-[var(--teal-brand)]"> Viber</label><label
                                                class="inline-flex cursor-pointer items-center gap-1.5 text-[15px] text-[#343434]"><input
                                                    type="radio" name="preferred_contact_method" value="phone_call"
                                                    class="h-4 w-4 accent-[var(--teal-brand)]"> Phone Call</label><label
                                                class="inline-flex cursor-pointer items-center gap-1.5 text-[15px] text-[#343434]"><input
                                                    type="radio" name="preferred_contact_method" value="email"
                                                    class="h-4 w-4 accent-[var(--teal-brand)]"> Email</label></div>
                                        <p id="preferred-contact-method-error"
                                            class="mt-1 hidden text-sm font-medium text-red-500" role="alert"></p>
                                    </div>
                                </div>

                                <div class="mt-3.5">
                                    <label for="preferred-contact-detail"
                                        class="mb-1.5 block sm:text-[18px] text-[20px] font-normal text-[#343434]">Preferred
                                        Contact Detail</label>
                                    <input id="preferred-contact-detail" name="preferred_contact_detail" type="text"
                                        aria-describedby="preferred-contact-detail-error"
                                        class="h-10 w-full rounded-[2px] border border-[#D9D9D9] bg-white px-3 text-[17px] font-normal text-black outline-none transition placeholder:text-[#343434] focus:border-[var(--teal-brand)] focus:ring-2 focus:ring-[var(--teal-brand)]/10 sm:h-10 sm:text-base"
                                        placeholder="Enter phone number, WhatsApp/Viber number, or email">
                                    <p id="preferred-contact-detail-error"
                                        class="mt-1 hidden text-sm font-medium text-red-500" role="alert"></p>
                                </div>

                                <!-- PAYMENT METHOD / OPTIONS -->
                                <div class="mt-3.5 grid grid-cols-1 gap-3 sm:grid-cols-2">
                                    <div>
                                        <label for="payment-method"
                                            class="mb-1.5 block sm:text-[18px] text-[20px] font-normal text-[#343434]">Payment
                                            Method <span class="text-red-500 text-lg sm:text-xl md:text-[24px]" aria-hidden="true">*</span></label>
                                        <select id="payment-method" name="payment_method"
                                            aria-describedby="payment-method-error"
                                            class="h-10 w-full rounded-[2px] border border-[#D9D9D9] bg-white px-3 text-[16px] font-medium text-slate-600 outline-none transition focus:border-[var(--teal-brand)] focus:ring-2 focus:ring-[var(--teal-brand)]/10">
                                            <option value="" >Choose payment method</option>
                                            <option value="bank_transfer">Bank Transfer</option>
                                            <option value="credit_debit_card">Credit / Debit Card</option>
                                            <option value="cash">Cash</option>
                                            <option value="online_payment">Online Payment Gateway</option>
                                            <option value="other">Other</option>
                                        </select>
                                        <p id="payment-method-error" class="mt-1 hidden text-sm font-medium text-red-500"
                                            role="alert"></p>
                                    </div>
                                    <div>
                                        <label for="payment-option"
                                            class="mb-1.5 block sm:text-[18px] text-[20px] font-normal text-[#343434]">Payment
                                            Option <span class="text-red-500 text-lg sm:text-xl md:text-[24px]" aria-hidden="true">*</span></label>
                                        <select id="payment-option" name="payment_option" 
                                            aria-describedby="payment-option-error"
                                            class="h-10 w-full rounded-[2px] border border-[#D9D9D9] bg-white px-3 text-[16px] font-medium text-slate-600 outline-none transition focus:border-[var(--teal-brand)] focus:ring-2 focus:ring-[var(--teal-brand)]/10">
                                            <option value="">Choose payment option</option>
                                            <option value="full_payment">Full Payment</option>
                                            <option value="deposit">Advance Deposit</option>
                                            <option value="installments">Installments (if available)</option>
                                        </select>
                                        <p id="payment-option-error" class="mt-1 hidden text-sm font-medium text-red-500"
                                            role="alert"></p>
                                    </div>
                                </div>

                                <!-- ARRIVAL / DEPARTURE -->
                                <div class="mt-3.5 grid grid-cols-1 gap-3 sm:grid-cols-2">
                                    <div>
                                        <label for="arrival-date"
                                            class="mb-1.5 block sm:text-[18px] text-[20px] font-normal text-[#343434]">
                                            Arrival Date
                                            <span class="text-red-500 text-lg sm:text-xl md:text-[24px]" aria-hidden="true">*</span>
                                        </label>
                                        <input id="arrival-date" name="arrival_date" type="date" required
                                            aria-describedby="arrival-date-error"
                                            class="h-9 w-full rounded-[2px] border border-slate-200 bg-white px-3 text-[16px] font-medium text-slate-700 outline-none transition focus:border-[var(--teal-brand)] focus:ring-2 focus:ring-[var(--teal-brand)]/10 sm:h-10 sm:text-base" min="{{ date('Y-m-d') }}">
                                        <p id="arrival-date-error" class="mt-1 hidden text-sm font-medium text-red-500"
                                            role="alert"></p>
                                    </div>
                                    <div>
                                        <label for="departure-date"
                                            class="mb-1.5 block sm:text-[18px] text-[20px] font-normal text-[#343434]">
                                            Departure Date
                                            <span class="text-red-500 text-lg sm:text-xl md:text-[24px]" aria-hidden="true">*</span>
                                        </label>
                                        <input id="departure-date" name="departure_date" type="date" required
                                            aria-describedby="departure-date-error"
                                            class="h-9 w-full rounded-[2px] border border-slate-200 bg-white px-3 text-[16px] font-medium text-slate-700 outline-none transition focus:border-[var(--teal-brand)] focus:ring-2 focus:ring-[var(--teal-brand)]/10 sm:h-10 sm:text-base" min="{{ date('Y-m-d') }}">
                                        <p id="departure-date-error" class="mt-1 hidden text-sm font-medium text-red-500"
                                            role="alert"></p>
                                    </div>
                                </div>

                                <!-- REMARK -->
                                <div class="mt-3.5">
                                    <label for="remark"
                                        class="mb-1.5 block sm:text-[18px] text-[20px] font-normal text-[#343434]">
                                        Remark
                                    </label>
                                    <textarea id="remark" name="remark" rows="4"
                                        class="min-h-[90px] w-full resize-y rounded-[2px] border border-[#D9D9D9] bg-white px-3 py-2.5 text-[17px] font-normal leading-relaxed text-black outline-none transition placeholder:text-[#343434] focus:border-[var(--teal-brand)] focus:ring-2 focus:ring-[var(--teal-brand)]/10 sm:min-h-[100px] sm:text-base"
                                        placeholder="Tell us anything important about your trip..."></textarea>
                                </div>

                                <!-- TERMS -->
                                <div class="mt-3">
                                    <div class="flex items-start gap-2">
                                        <input id="terms" name="terms" type="checkbox" required
                                            aria-describedby="terms-error" value="1"
                                            class="mt-[2px] h-3.5 w-3.5 shrink-0 rounded border-slate-300 text-[var(--teal-brand)] focus:ring-[var(--teal-brand)]/20">
                                        <label for="terms"
                                            class="text-[17px] font-normal leading-relaxed text-black sm:text-base">
                                            I accept the 
                                            <a @if($terms) href="{{route('page.posttype_detail', $terms->uri) }}" target="_blank" @endif class="font-normal text-black underline-offset-2 hover:underline">
                                                terms and conditions
                                            </a>
                                        </label>
                                    </div>
                                    <p id="terms-error" class="ml-5 mt-1 hidden text-sm font-medium text-red-500"
                                        role="alert"></p>
                                </div>

                                <!-- BOTTOM ACTION AREA -->
                                <div
                                    class="mt-3.5 flex flex-col gap-3 border-t border-slate-100 pt-3.5 sm:flex-row sm:items-center sm:justify-between">
                                    <!-- Captcha placeholder -->
                                    <div>
                                        <div
                                            class="flex min-h-[38px] w-fit items-center gap-2 rounded-[2px] border border-slate-200 bg-white px-2.5 py-1.5">
                                            <input id="captcha-check" name="captcha_check" type="checkbox"
                                                aria-describedby="captcha-error" class="h-3.5 w-3.5 rounded border-slate-300" value="1" required>
                                            <label for="captcha-check" class="text-[17px] text-black">
                                                I'm not a robot
                                            </label>
                                            <div
                                                class="ml-2 flex flex-col items-center justify-center border-l border-slate-200 pl-2">
                                                <i class="fa-solid fa-rotate text-[17px] text-[#4285f4]"
                                                    aria-hidden="true"></i>
                                                <span class="mt-0.5 text-[15px] text-slate-400">
                                                    reCAPTCHA
                                                </span>
                                            </div>
                                        </div>
                                        <p id="captcha-error" class="mt-1 hidden text-sm font-medium text-red-500"
                                            role="alert"></p>
                                    </div>

                                    <button type="submit" class="inline-flex btn-join-group text-base">
                                        BOOK NOW
                                        <span
                                            class="flex h-6 w-6 items-center justify-center rounded-full border border-white/60">
                                            <i class="fa-solid fa-arrow-right text-base" aria-hidden="true"></i>
                                        </span>
                                    </button>
                                </div>

                                <!-- Form status -->
                                <p id="booking-form-message"
                                    class="mt-3 hidden rounded-[3px] px-3 py-2 text-base font-semibold" role="status"></p>
                            </form>
                        @endif

                    </div>

                </div>
            </div>
        </section>
    </main>

@stop
