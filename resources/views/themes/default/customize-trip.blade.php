@extends('themes.default.common.master')
@section('title', 'Plan Your Custom Trip')
@section('meta_keyword', '')
@section('meta_description',
    'SATORI ADVENTURES FIRMLY BELIEVES IN PROVIDING THE HIGHEST QUALITY OF SERVICE IN
    TREKKING')
@section('content')
    <style>
        html {
            scroll-behavior: auto !important;
        }
    </style>

    <main id="main-content" class="bg-white" aria-label="Customize Your Trip">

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
                            Plan Your Custom Trip </h1>
                        <p class="mt-2 text-white text-xs sm:text-sm md:text-[15px] lg:text-[17px] font-semibold capitalize tracking-wide leading-snug break-words"
                            style="color:white !important;">SATORI ADVENTURES FIRMLY BELIEVES IN PROVIDING THE HIGHEST
                            QUALITY OF SERVICE IN TREKKING</p>
                    </div>
                    <!-- Breadcrumb -->
                    <nav aria-label="Breadcrumb"
                        class="flex shrink-0 items-center gap-2 bg-[var(--text-primary)] text-sm md:text-[16px] lg:text-[17px] capitalize font-medium text-white backdrop-blur-sm px-3 sm:px-4 py-2 rounded-md whitespace-nowrap max-w-fit overflow-hidden">
                        <a href="{{ url('/') }}" class="transition-colors hover:text-white/80 shrink-0">
                            Home
                        </a>
                        <span class="shrink-0">/</span>
                        <span class="hover:text-white/80 truncate">
                            Plan Your Custom Trip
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
                            Plan Your Custom Trip </h1>
                        <p class="mt-2 text-white text-xs sm:text-sm md:text-[15px] lg:text-[17px] font-semibold capitalize tracking-wide leading-snug break-words"
                            style="color:white !important;">SATORI ADVENTURES FIRMLY BELIEVES IN PROVIDING THE HIGHEST
                            QUALITY OF SERVICE IN TREKKING</p>
                    </div>
                    <!-- Breadcrumb -->
                    <nav aria-label="Breadcrumb"
                        class="flex shrink-0 items-center gap-2 bg-[var(--text-primary)] text-sm md:text-[16px] lg:text-[17px] capitalize font-medium text-white backdrop-blur-sm px-3 sm:px-4 py-2 rounded-md whitespace-nowrap max-w-fit overflow-hidden">
                        <a href="{{ url('/') }}" class="transition-colors hover:text-white/80 shrink-0">
                            Home
                        </a>
                        <span class="shrink-0">/</span>
                        <span class="hover:text-white/80 truncate">
                            Plan Your Custom Trip
                        </span>
                    </nav>
                </div>
            </div>
        </section>

        <div id="custom-trip-page" class="mx-auto w-full max-w-6xl px-5 sm:px-8 lg:px-12 xl:px-16 py-8 sm:py-10 lg:py-12">

            @if (session('success'))
                <div id="confirmationContainer"
                    class=" bg-white border border-slate-200 rounded-lg shadow-sm p-5 sm:p-8 space-y-4">
                    <div class="text-center pb-4 border-b border-slate-100">
                        <div
                            class="w-12 h-12 bg-emerald-100 text-emerald-700 rounded-full flex items-center justify-center mx-auto mb-2 font-bold text-xl">
                            ✓</div>
                        <h2 class="text-lg sm:text-xl font-bold text-slate-900">Custom Trip Request Received!</h2>
                        <p class="text-xs text-slate-500 mt-1">Thank you for submitting your plan. Our travel experts will
                            tailor an itinerary and contact you shortly.</p>
                    </div>
                    {{-- Company Information --}}
                    <div class="text-center border-t border-slate-100 pt-7">
                        <h3 class="text-lg font-bold text-slate-900">
                            {{ $setting->site_name }}
                        </h3>

                        <p class="text-sm text-slate-500 mt-2">
                            Have questions? We're happy to help!
                        </p>

                        <a class="inline-block text-sm font-medium text-emerald-700 hover:text-emerald-800 mt-1">
                            {{ $setting->email_primary }}
                        </a>
                    </div>

                    {{-- Action --}}
                    <div class="flex flex-col items-center pt-2">
                        <a href="{{ route('customize-trip') }}"
                            class="inline-flex items-center justify-center px-6 py-2.5 bg-slate-900 text-white text-sm font-semibold rounded-lg hover:bg-slate-800 transition-colors">
                            Submit Another Request
                        </a>

                        <a href="{{ url('/') }}"
                            class="inline-block mt-3 text-sm underline text-slate-500 hover:text-slate-800">
                            Back to Homepage
                        </a>
                    </div>
                </div>
            @else
                <!-- Header -->
                <header
                    class="mb-3 border-b border-slate-200 pb-2.5 flex justify-between items-center bg-white p-3.5 rounded-lg shadow-sm">
                    <div>
                        <span class="text-[10px] uppercase font-bold text-slate-400 tracking-wider">Tailored Journey
                            Planner</span>
                        <h2 class="text-base sm:text-lg font-bold text-slate-900 leading-tight">Plan Your Custom Trip</h2>
                    </div>
                    <p class="text-[11px] text-slate-500 hidden sm:block text-right">Fill out your travel preferences below.
                    </p>
                </header>

                <!-- Main Form Container - Sequential Vertical Flow -->
                <div id="formContainer" class="bg-white border border-slate-200 rounded-lg shadow-sm p-3.5 sm:p-5">
                    @if ($errors->any())
                        <div class="mb-3 rounded border border-rose-200 bg-rose-50 p-3 text-rose-700 text-sm">
                            <ul class="list-disc pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form id="tripForm" class="space-y-3.5" action="{{ route('customize-trip.submit') }}" method="POST" data-recaptcha data-recaptcha-action="customize" >
                        @csrf
                        <input type="hidden" name="g_recaptcha_response" />

                        <section class="border border-slate-200 rounded-md p-3 bg-slate-50/50">
                            <div class="flex items-center justify-between pb-1.5 border-b border-slate-200 mb-2">
                                <h2 class="font-bold text-slate-900 text-xs sm:text-sm flex items-center gap-1.5">
                                    <span
                                        class="w-4 h-4 rounded-full bg-slate-900 text-white text-[10px] flex items-center justify-center">1</span>
                                    Where would you like to go?
                                </h2>
                                <span class="text-[10px] text-slate-400 font-normal">Required</span>
                            </div>

                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-1.5 text-xs">
                                @foreach ($destination as $dest)
                                    <label
                                        class="flex items-center p-1.5 bg-white border border-slate-200 rounded cursor-pointer hover:border-slate-400">
                                        <input type="radio" name="destination" value="{{ $dest->title }}"
                                            class="w-3.5 h-3.5" onchange="toggleOtherDestination(false)" required>
                                        <span class="ml-1.5 text-slate-800 font-medium">{{ $dest->title }}</span>
                                    </label>
                                @endforeach
                                <label
                                    class="flex items-center p-1.5 bg-white border border-slate-200 rounded cursor-pointer hover:border-slate-400">
                                    <input type="radio" name="destination" value="Other" id="destOtherRadio"
                                        class="w-3.5 h-3.5" onchange="toggleOtherDestination(true)" required>
                                    <span class="ml-1.5 text-slate-800 font-medium">Or another...</span>
                                </label>
                            </div>
                            <div id="otherDestinationWrapper" class="hidden mt-2">
                                <input type="text" id="destinationOther" name="destinationOther"
                                    placeholder="Specify country or region..."
                                    class="w-full text-xs p-1.5 border border-slate-300 rounded focus:outline-none focus:border-slate-800 bg-white">
                            </div>
                        </section>

                        <section class="border border-slate-200 rounded-md p-3 bg-slate-50/50">
                            <div class="flex items-center justify-between pb-1.5 border-b border-slate-200 mb-2">
                                <h2 class="font-bold text-slate-900 text-xs sm:text-sm flex items-center gap-1.5">
                                    <span
                                        class="w-4 h-4 rounded-full bg-slate-900 text-white text-[10px] flex items-center justify-center">2</span>
                                    What type of trip are you interested in?
                                </h2>
                                <span class="text-[10px] text-slate-400 font-normal">Select all that apply</span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-1.5 text-xs">
                                <label
                                    class="flex items-center p-1.5 bg-white border border-slate-200 rounded cursor-pointer hover:border-slate-400">
                                    <input type="checkbox" name="tripType[]" value="8000m Mountain Expeditions"
                                        class="w-3.5 h-3.5">
                                    <span class="ml-1.5 text-slate-800 font-medium truncate">8000m Mountain
                                        Expeditions</span>
                                </label>

                                <label
                                    class="flex items-center p-1.5 bg-white border border-slate-200 rounded cursor-pointer hover:border-slate-400">
                                    <input type="checkbox" name="tripType[]" value="7000m Mountain Expeditions"
                                        class="w-3.5 h-3.5">
                                    <span class="ml-1.5 text-slate-800 font-medium truncate">7000m Mountain
                                        Expeditions</span>
                                </label>

                                <label
                                    class="flex items-center p-1.5 bg-white border border-slate-200 rounded cursor-pointer hover:border-slate-400">
                                    <input type="checkbox" name="tripType[]" value="6000m Peak Climbing"
                                        class="w-3.5 h-3.5">
                                    <span class="ml-1.5 text-slate-800 font-medium truncate">6000m Peak Climbing</span>
                                </label>

                                <label
                                    class="flex items-center p-1.5 bg-white border border-slate-200 rounded cursor-pointer hover:border-slate-400">
                                    <input type="checkbox" name="tripType[]" value="Challenging Trekking"
                                        class="w-3.5 h-3.5">
                                    <span class="ml-1.5 text-slate-800 font-medium truncate">Challenging Trekking</span>
                                </label>

                                <label
                                    class="flex items-center p-1.5 bg-white border border-slate-200 rounded cursor-pointer hover:border-slate-400">
                                    <input type="checkbox" name="tripType[]" value="Moderate Trekking"
                                        class="w-3.5 h-3.5">
                                    <span class="ml-1.5 text-slate-800 font-medium truncate">Moderate Trekking</span>
                                </label>

                                <label
                                    class="flex items-center p-1.5 bg-white border border-slate-200 rounded cursor-pointer hover:border-slate-400">
                                    <input type="checkbox" name="tripType[]" value="Easy Trekking" class="w-3.5 h-3.5">
                                    <span class="ml-1.5 text-slate-800 font-medium truncate">Easy Trekking</span>
                                </label>

                                <label
                                    class="flex items-center p-1.5 bg-white border border-slate-200 rounded cursor-pointer hover:border-slate-400">
                                    <input type="checkbox" name="tripType[]" value="Hiking & Short Walks"
                                        class="w-3.5 h-3.5">
                                    <span class="ml-1.5 text-slate-800 font-medium truncate">Hiking & Short Walks</span>
                                </label>

                                <label
                                    class="flex items-center p-1.5 bg-white border border-slate-200 rounded cursor-pointer hover:border-slate-400">
                                    <input type="checkbox" name="tripType[]" value="Cultural & Heritage"
                                        class="w-3.5 h-3.5">
                                    <span class="ml-1.5 text-slate-800 font-medium truncate">Cultural & Heritage</span>
                                </label>

                                <label
                                    class="flex items-center p-1.5 bg-white border border-slate-200 rounded cursor-pointer hover:border-slate-400">
                                    <input type="checkbox" name="tripType[]" value="Spiritual & Pilgrimage"
                                        class="w-3.5 h-3.5">
                                    <span class="ml-1.5 text-slate-800 font-medium truncate">Spiritual & Pilgrimage</span>
                                </label>

                                <label
                                    class="flex items-center p-1.5 bg-white border border-slate-200 rounded cursor-pointer hover:border-slate-400">
                                    <input type="checkbox" name="tripType[]" value="Scenic & Leisure"
                                        class="w-3.5 h-3.5">
                                    <span class="ml-1.5 text-slate-800 font-medium truncate">Scenic & Leisure</span>
                                </label>

                                <label
                                    class="flex items-center p-1.5 bg-white border border-slate-200 rounded cursor-pointer hover:border-slate-400">
                                    <input type="checkbox" name="tripType[]" value="Adventure Activities"
                                        class="w-3.5 h-3.5">
                                    <span class="ml-1.5 text-slate-800 font-medium truncate">Adventure Activities</span>
                                </label>

                                <label
                                    class="flex items-center p-1.5 bg-white border border-slate-200 rounded cursor-pointer hover:border-slate-400">
                                    <input type="checkbox" name="tripType[]" value="Wildlife & Safari"
                                        class="w-3.5 h-3.5">
                                    <span class="ml-1.5 text-slate-800 font-medium truncate">Wildlife & Safari</span>
                                </label>

                                <label
                                    class="flex items-center p-1.5 bg-white border border-slate-200 rounded cursor-pointer hover:border-slate-400 sm:col-span-2 md:col-span-3">
                                    <input type="checkbox" name="tripType[]" value="Other" id="tripTypeOtherCheckbox"
                                        class="w-3.5 h-3.5" onchange="toggleOtherTripType(this.checked)">
                                    <span class="ml-1.5 text-slate-800 font-medium">Or suggest another...</span>
                                </label>
                            </div>

                            <!-- Hidden by default: Takes NO space until checked -->
                            <div id="otherTripTypeWrapper" class="hidden mt-2">
                                <input type="text" id="tripTypeOther" name="tripTypeOther"
                                    placeholder="Describe your suggested trip type..."
                                    class="w-full text-xs p-1.5 border border-slate-300 rounded focus:outline-none focus:border-slate-800 bg-white">
                            </div>

                            <!-- Specific route / place in mind -->
                            <div class="mt-2.5 pt-2 border-t border-slate-200/60">
                                <label for="specificPlace"
                                    class="block text-[11px] font-medium text-slate-600 mb-0.5">Specific trip or route in
                                    mind?</label>
                                <input type="text" id="specificPlace" name="specificPlace"
                                    placeholder="e.g. Everest Base Camp, Annapurna Circuit, K2 Base Camp, Island Peak..."
                                    class="w-full text-xs p-1.5 border border-slate-200 rounded bg-white focus:outline-none focus:border-slate-800">
                            </div>
                        </section>

                        <section class="border border-slate-200 rounded-md p-3 bg-slate-50/50">
                            <div class="flex items-center justify-between pb-1.5 border-b border-slate-200 mb-2">
                                <h2 class="font-bold text-slate-900 text-xs sm:text-sm flex items-center gap-1.5">
                                    <span
                                        class="w-4 h-4 rounded-full bg-slate-900 text-white text-[10px] flex items-center justify-center">3</span>
                                    When would you like to travel?
                                </h2>
                                <span class="text-[10px] text-slate-400 font-normal">Required</span>
                            </div>

                            <div class="space-y-1.5 text-xs">
                                <!-- Roughly Month -->
                                <div class="bg-white border border-slate-200 rounded p-2">
                                    <label class="flex items-center cursor-pointer">
                                        <input type="radio" name="timeOption" value="roughly"
                                            onchange="handleTimingToggle('roughly')" class="w-3.5 h-3.5" required>
                                        <span class="ml-2 font-medium text-slate-800">I know roughly (Choose preferred
                                            travel
                                            month)</span>
                                    </label>
                                    <div id="timingRoughlyWrapper" class="hidden mt-2 pl-5">
                                        <select id="travelMonth" name="travelMonth"
                                            class="w-full sm:w-64 text-xs p-1.5 border border-slate-300 rounded bg-white">
                                            <option value="" disabled selected hidden>Select month...</option>
                                            <option value="January">January</option>
                                            <option value="February">February</option>
                                            <option value="March">March</option>
                                            <option value="April">April</option>
                                            <option value="May">May</option>
                                            <option value="June">June</option>
                                            <option value="July">July</option>
                                            <option value="August">August</option>
                                            <option value="September">September</option>
                                            <option value="October">October</option>
                                            <option value="November">November</option>
                                            <option value="December">December</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Exact Dates -->
                                <div class="bg-white border border-slate-200 rounded p-2">
                                    <label class="flex items-center cursor-pointer">
                                        <input type="radio" name="timeOption" value="exact"
                                            onchange="handleTimingToggle('exact')" class="w-3.5 h-3.5">
                                        <span class="ml-2 font-medium text-slate-800">I know my dates (Approximate arrival
                                            &
                                            departure)</span>
                                    </label>
                                    <div id="timingExactWrapper"
                                        class="hidden mt-2 pl-5 grid grid-cols-1 sm:grid-cols-2 gap-2 max-w-md">
                                        <div>
                                            <label class="block text-[10px] text-slate-500 font-medium mb-0.5">Arrival
                                                Date</label>
                                            <input type="date" id="arrivalDate" name="arrivalDate"
                                                class="w-full text-xs p-1 border border-slate-300 rounded">
                                        </div>
                                        <div>
                                            <label class="block text-[10px] text-slate-500 font-medium mb-0.5">Departure
                                                Date</label>
                                            <input type="date" id="departureDate" name="departureDate"
                                                class="w-full text-xs p-1 border border-slate-300 rounded">
                                        </div>
                                    </div>
                                </div>

                                <!-- Flexible -->
                                <div class="bg-white border border-slate-200 rounded p-2">
                                    <label class="flex items-center cursor-pointer">
                                        <input type="radio" name="timeOption" value="flexible"
                                            onchange="handleTimingToggle('flexible')" class="w-3.5 h-3.5">
                                        <span class="ml-2 font-medium text-slate-800">I'm flexible (Let us recommend the
                                            best
                                            time)</span>
                                    </label>
                                    <div id="timingFlexibleWrapper" class="hidden mt-2 pl-5 flex flex-wrap gap-1.5">
                                        <label
                                            class="px-2.5 py-1 bg-slate-50 border border-slate-200 rounded text-xs cursor-pointer hover:bg-slate-100">
                                            <input type="radio" name="flexibleDuration" value="1-4 Days"
                                                class="mr-1">1–4 Days
                                        </label>
                                        <label
                                            class="px-2.5 py-1 bg-slate-50 border border-slate-200 rounded text-xs cursor-pointer hover:bg-slate-100">
                                            <input type="radio" name="flexibleDuration" value="5-7 Days"
                                                class="mr-1">5–7 Days
                                        </label>
                                        <label
                                            class="px-2.5 py-1 bg-slate-50 border border-slate-200 rounded text-xs cursor-pointer hover:bg-slate-100">
                                            <input type="radio" name="flexibleDuration" value="8-14 Days"
                                                class="mr-1">8–14 Days
                                        </label>
                                        <label
                                            class="px-2.5 py-1 bg-slate-50 border border-slate-200 rounded text-xs cursor-pointer hover:bg-slate-100">
                                            <input type="radio" name="flexibleDuration" value="15-21 Days"
                                                class="mr-1">15–21 Days
                                        </label>
                                        <label
                                            class="px-2.5 py-1 bg-slate-50 border border-slate-200 rounded text-xs cursor-pointer hover:bg-slate-100">
                                            <input type="radio" name="flexibleDuration" value="3+ Weeks"
                                                class="mr-1">3+
                                            Weeks
                                        </label>
                                    </div>
                                </div>

                                <!-- Not Sure -->
                                <div class="bg-white border border-slate-200 rounded p-2">
                                    <label class="flex items-center cursor-pointer">
                                        <input type="radio" name="timeOption" value="not_sure"
                                            onchange="handleTimingToggle('not_sure')" class="w-3.5 h-3.5">
                                        <span class="ml-2 font-medium text-slate-800">I'm not sure (We'll help you
                                            decide)</span>
                                    </label>
                                </div>
                            </div>
                        </section>

                        <section class="border border-slate-200 rounded-md p-3 bg-slate-50/50">
                            <div class="flex items-center justify-between pb-1.5 border-b border-slate-200 mb-2">
                                <h2 class="font-bold text-slate-900 text-xs sm:text-sm flex items-center gap-1.5">
                                    <span
                                        class="w-4 h-4 rounded-full bg-slate-900 text-white text-[10px] flex items-center justify-center">4</span>
                                    Who are you traveling with?
                                </h2>
                                <span class="text-[10px] text-slate-400 font-normal">Required</span>
                            </div>

                            <!-- Party Selection Radio Grid -->
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-1.5 text-xs mb-2.5">
                                <label
                                    class="flex items-center p-1.5 bg-white border border-slate-200 rounded cursor-pointer hover:border-slate-400">
                                    <input type="radio" name="travelParty" value="Solo" class="w-3.5 h-3.5"
                                        onchange="handleTravelerPartyChange('Solo')" required>
                                    <span class="ml-1.5 text-slate-800 font-medium">Solo</span>
                                </label>
                                <label
                                    class="flex items-center p-1.5 bg-white border border-slate-200 rounded cursor-pointer hover:border-slate-400">
                                    <input type="radio" name="travelParty" value="Couple" class="w-3.5 h-3.5"
                                        onchange="handleTravelerPartyChange('Couple')">
                                    <span class="ml-1.5 text-slate-800 font-medium">Couple</span>
                                </label>
                                <label
                                    class="flex items-center p-1.5 bg-white border border-slate-200 rounded cursor-pointer hover:border-slate-400">
                                    <input type="radio" name="travelParty" value="Family" class="w-3.5 h-3.5"
                                        onchange="handleTravelerPartyChange('Family')">
                                    <span class="ml-1.5 text-slate-800 font-medium">Family</span>
                                </label>
                                <label
                                    class="flex items-center p-1.5 bg-white border border-slate-200 rounded cursor-pointer hover:border-slate-400">
                                    <input type="radio" name="travelParty" value="Friends" class="w-3.5 h-3.5"
                                        onchange="handleTravelerPartyChange('Friends')">
                                    <span class="ml-1.5 text-slate-800 font-medium truncate">Friends / Travel
                                        Buddies</span>
                                </label>
                                <label
                                    class="flex items-center p-1.5 bg-white border border-slate-200 rounded cursor-pointer hover:border-slate-400">
                                    <input type="radio" name="travelParty" value="Group" class="w-3.5 h-3.5"
                                        onchange="handleTravelerPartyChange('Group')">
                                    <span class="ml-1.5 text-slate-800 font-medium truncate">Group / Organization</span>
                                </label>
                                <label
                                    class="flex items-center p-1.5 bg-white border border-slate-200 rounded cursor-pointer hover:border-slate-400">
                                    <input type="radio" name="travelParty" value="Not Sure" class="w-3.5 h-3.5"
                                        onchange="handleTravelerPartyChange('Not Sure')">
                                    <span class="ml-1.5 text-slate-800 font-medium">Not Sure</span>
                                </label>
                            </div>

                            <!-- Custom Stepper Box (+ / - Buttons) -->
                            <div id="stepperContainer" class="bg-white border border-slate-200 p-2 rounded-md max-w-sm">

                                <!-- Generic Counter -->
                                <div id="genericStepper" class="flex items-center justify-between">
                                    <span class="text-xs font-semibold text-slate-700" id="genericStepperLabel">Total
                                        Number
                                        of Travelers:</span>
                                    <div class="flex items-center space-x-1.5">
                                        <button type="button" id="btnMinusGeneric" onclick="updateGenericStepper(-1)"
                                            class="w-7 h-7 bg-slate-100 hover:bg-slate-200 active:bg-slate-300 border border-slate-300 rounded font-bold text-slate-800 flex items-center justify-center transition-colors text-base select-none">-</button>
                                        <span id="genericCountDisplay"
                                            class="w-8 text-center font-bold text-slate-900 text-sm">1</span>
                                        <button type="button" id="btnPlusGeneric" onclick="updateGenericStepper(1)"
                                            class="w-7 h-7 bg-slate-100 hover:bg-slate-200 active:bg-slate-300 border border-slate-300 rounded font-bold text-slate-800 flex items-center justify-center transition-colors text-base select-none">+</button>
                                    </div>
                                </div>

                                <!-- Family Dual Counter -->
                                <div id="familyStepper" class="hidden space-y-2">
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="font-medium text-slate-700">Adults:</span>
                                        <div class="flex items-center space-x-1.5">
                                            <button type="button" onclick="updateAdultsStepper(-1)"
                                                class="w-6 h-6 bg-slate-100 hover:bg-slate-200 border border-slate-300 rounded font-bold text-slate-800 flex items-center justify-center text-sm select-none">-</button>
                                            <span id="adultsCountDisplay"
                                                class="w-6 text-center font-bold text-slate-900">2</span>
                                            <button type="button" onclick="updateAdultsStepper(1)"
                                                class="w-6 h-6 bg-slate-100 hover:bg-slate-200 border border-slate-300 rounded font-bold text-slate-800 flex items-center justify-center text-sm select-none">+</button>
                                        </div>
                                    </div>
                                    <div
                                        class="flex items-center justify-between text-xs border-t border-slate-100 pt-1.5">
                                        <span class="font-medium text-slate-700">Kids / Children:</span>
                                        <div class="flex items-center space-x-1.5">
                                            <button type="button" onclick="updateKidsStepper(-1)"
                                                class="w-6 h-6 bg-slate-100 hover:bg-slate-200 border border-slate-300 rounded font-bold text-slate-800 flex items-center justify-center text-sm select-none">-</button>
                                            <span id="kidsCountDisplay"
                                                class="w-6 text-center font-bold text-slate-900">0</span>
                                            <button type="button" onclick="updateKidsStepper(1)"
                                                class="w-6 h-6 bg-slate-100 hover:bg-slate-200 border border-slate-300 rounded font-bold text-slate-800 flex items-center justify-center text-sm select-none">+</button>
                                        </div>
                                    </div>
                                    <div
                                        class="text-[11px] text-right font-semibold text-slate-500 pt-1 border-t border-slate-100">
                                        Total Family Travelers: <span id="familyTotalDisplay"
                                            class="text-slate-900 font-bold">2</span>
                                    </div>
                                </div>
                                <input type="hidden" name="travelerCount" id="travelerCount" value="1">
                                <input type="hidden" name="adults" id="adultsInput" value="">
                                <input type="hidden" name="kids" id="kidsInput" value="">
                            </div>
                        </section>

                        <section class="border border-slate-200 rounded-md p-3 bg-slate-50/50">
                            <div class="flex items-center justify-between pb-1.5 border-b border-slate-200 mb-2">
                                <h2 class="font-bold text-slate-900 text-xs sm:text-sm flex items-center gap-1.5">
                                    <span
                                        class="w-4 h-4 rounded-full bg-slate-900 text-white text-[10px] flex items-center justify-center">5</span>
                                    What is your experience level?
                                </h2>
                                <span class="text-[10px] text-slate-400 font-normal">Optional</span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-1.5 text-xs">
                                <label
                                    class="flex items-center p-1.5 bg-white border border-slate-200 rounded cursor-pointer hover:border-slate-400">
                                    <input type="radio" name="experience" value="First Himalayan trip"
                                        class="w-3.5 h-3.5" required>
                                    <span class="ml-1.5 text-slate-800">First time in the Himalayas</span>
                                </label>
                                <label
                                    class="flex items-center p-1.5 bg-white border border-slate-200 rounded cursor-pointer hover:border-slate-400">
                                    <input type="radio" name="experience" value="Some trekking experience"
                                        class="w-3.5 h-3.5">
                                    <span class="ml-1.5 text-slate-800">Some trekking / hiking experience</span>
                                </label>
                                <label
                                    class="flex items-center p-1.5 bg-white border border-slate-200 rounded cursor-pointer hover:border-slate-400">
                                    <input type="radio" name="experience" value="Experienced trekker"
                                        class="w-3.5 h-3.5">
                                    <span class="ml-1.5 text-slate-800">Experienced trekker</span>
                                </label>
                                <label
                                    class="flex items-center p-1.5 bg-white border border-slate-200 rounded cursor-pointer hover:border-slate-400">
                                    <input type="radio" name="experience" value="Experienced climber / mountaineer"
                                        class="w-3.5 h-3.5">
                                    <span class="ml-1.5 text-slate-800">Experienced climber / mountaineer</span>
                                </label>
                            </div>
                        </section>

                        <section class="border border-slate-200 rounded-md p-3 bg-slate-50/50">
                            <div class="flex items-center justify-between pb-1.5 border-b border-slate-200 mb-2">
                                <h2 class="font-bold text-slate-900 text-xs sm:text-sm flex items-center gap-1.5">
                                    <span
                                        class="w-4 h-4 rounded-full bg-slate-900 text-white text-[10px] flex items-center justify-center">6</span>
                                    Preferences
                                </h2>
                                <span class="text-[10px] text-slate-400 font-normal">Optional</span>
                            </div>

                            <!-- Travel Style Radios -->
                            <div class="mb-3">
                                <label class="block font-semibold text-slate-700 mb-1 text-[11px]">Travel Style</label>
                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-1.5 text-xs">
                                    <label
                                        class="flex items-center p-1.5 bg-white border border-slate-200 rounded cursor-pointer hover:border-slate-400">
                                        <input type="radio" name="travelStyle" value="Easy & Comfortable"
                                            class="w-3 h-3" required>
                                        <span class="ml-1.5 truncate">Easy & Comfortable</span>
                                    </label>
                                    <label
                                        class="flex items-center p-1.5 bg-white border border-slate-200 rounded cursor-pointer hover:border-slate-400">
                                        <input type="radio" name="travelStyle" value="Moderate Adventure"
                                            class="w-3 h-3">
                                        <span class="ml-1.5 truncate">Moderate Adventure</span>
                                    </label>
                                    <label
                                        class="flex items-center p-1.5 bg-white border border-slate-200 rounded cursor-pointer hover:border-slate-400">
                                        <input type="radio" name="travelStyle" value="Challenging Adventure"
                                            class="w-3 h-3">
                                        <span class="ml-1.5 truncate">Challenging Adventure</span>
                                    </label>
                                    <label
                                        class="flex items-center p-1.5 bg-white border border-slate-200 rounded cursor-pointer hover:border-slate-400">
                                        <input type="radio" name="travelStyle" value="High-Altitude Adventure"
                                            class="w-3 h-3">
                                        <span class="ml-1.5 truncate">High-Altitude</span>
                                    </label>
                                    <label
                                        class="flex items-center p-1.5 bg-white border border-slate-200 rounded cursor-pointer hover:border-slate-400">
                                        <input type="radio" name="travelStyle" value="Not Sure" class="w-3 h-3">
                                        <span class="ml-1.5 truncate">Not Sure</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Dropdowns Grid -->
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2 text-xs mb-3">
                                <div>
                                    <label class="block font-semibold text-slate-700 mb-1 text-[11px]">Travel
                                        Arrangement</label>
                                    <select name="arrangement" required
                                        class="w-full text-xs p-1.5 border border-slate-300 rounded bg-white">
                                        <option value="" selected disabled hidden>Select arrangement...</option>
                                        <option value="Private Trip">Private Trip</option>
                                        <option value="Group Joining">Group Joining</option>
                                        <option value="Either Is Fine">Either Is Fine</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block font-semibold text-slate-700 mb-1 text-[11px]">Travel Pace</label>
                                    <select name="pace" required
                                        class="w-full text-xs p-1.5 border border-slate-300 rounded bg-white">
                                        <option value="" selected disabled hidden>Select pace...</option>
                                        <option value="Relaxed Pace">Relaxed Pace</option>
                                        <option value="Moderate Pace">Moderate Pace</option>
                                        <option value="Active Pace">Active Pace</option>
                                    </select>
                                </div>

                                <div>
                                    <label
                                        class="block font-semibold text-slate-700 mb-1 text-[11px]">Accommodation</label>
                                    <select name="accommodation" required
                                        class="w-full text-xs p-1.5 border border-slate-300 rounded bg-white">
                                        <option value="" selected disabled hidden>Select tier...</option>
                                        <option value="Standard Teahouse / Basic">Basic / Below 3-Star</option>
                                        <option value="3-Star / Standard">3-Star / Standard</option>
                                        <option value="4-Star">4-Star</option>
                                        <option value="5-Star / Luxury">5-Star / Luxury</option>
                                        <option value="Mix of Teahouse & Hotel">Mix of Teahouse & Hotel</option>
                                    </select>
                                </div>
                            </div>

                            <!-- What matters to you checkboxes -->
                            <div>
                                <label class="block font-semibold text-slate-700 text-[11px] mb-1">What matters to you?
                                    <span class="font-normal text-slate-400">(Select all that apply)</span></label>
                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-1.5 text-[11px]">
                                    <label
                                        class="flex items-center p-1 bg-white border border-slate-200 rounded cursor-pointer">
                                        <input type="checkbox" name="matters[]" value="Scenic Routes & Landscapes"
                                            class="w-3 h-3 mr-1.5"> Scenic Routes & Landscapes
                                    </label>
                                    <label
                                        class="flex items-center p-1 bg-white border border-slate-200 rounded cursor-pointer">
                                        <input type="checkbox" name="matters[]" value="Less-Crowded Routes"
                                            class="w-3 h-3 mr-1.5"> Less-Crowded Routes
                                    </label>
                                    <label
                                        class="flex items-center p-1 bg-white border border-slate-200 rounded cursor-pointer">
                                        <input type="checkbox" name="matters[]" value="Photography Opportunities"
                                            class="w-3 h-3 mr-1.5"> Photography
                                    </label>
                                    <label
                                        class="flex items-center p-1 bg-white border border-slate-200 rounded cursor-pointer">
                                        <input type="checkbox" name="matters[]" value="Flexible Itinerary"
                                            class="w-3 h-3 mr-1.5"> Flexible Itinerary
                                    </label>
                                    <label
                                        class="flex items-center p-1 bg-white border border-slate-200 rounded cursor-pointer">
                                        <input type="checkbox" name="matters[]" value="Vegan / Dietary Requirements"
                                            class="w-3 h-3 mr-1.5"> Dietary Needs
                                    </label>
                                    <label
                                        class="flex items-center p-1 bg-white border border-slate-200 rounded cursor-pointer">
                                        <input type="checkbox" name="matters[]" value="Accessibility / Mobility"
                                            class="w-3 h-3 mr-1.5"> Mobility Considerations
                                    </label>
                                </div>
                            </div>
                        </section>

                        <section class="border border-slate-200 rounded-md p-3 bg-slate-50/50">
                            <div class="flex items-center justify-between pb-1.5 border-b border-slate-200 mb-2">
                                <h2 class="font-bold text-slate-900 text-xs sm:text-sm flex items-center gap-1.5">
                                    <span
                                        class="w-4 h-4 rounded-full bg-slate-900 text-white text-[10px] flex items-center justify-center">7</span>
                                    Anything else you'd like us to know?
                                </h2>
                                <span class="text-[10px] text-slate-400 font-normal">Optional</span>
                            </div>
                            <textarea id="additionalNotes" name="additionalNotes" rows="7"
                                placeholder="Tell us about your interests, preferred route, special requirements, previous experience, or anything else you'd like us to consider..."
                                class="w-full text-xs p-2.5 border border-slate-200 rounded bg-white focus:outline-none focus:border-slate-800 leading-relaxed"></textarea>
                        </section>

                        <section class="border border-slate-200 rounded-md p-3 bg-slate-50/50">
                            <div class="flex items-center justify-between pb-1.5 border-b border-slate-200 mb-2">
                                <h2 class="font-bold text-slate-900 text-xs sm:text-sm flex items-center gap-1.5">
                                    <span
                                        class="w-4 h-4 rounded-full bg-slate-900 text-white text-[10px] flex items-center justify-center">8</span>
                                    Your Contact Details
                                </h2>
                                <span class="text-[10px] text-rose-500 font-semibold">*Required fields</span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs mb-3">
                                <div>
                                    <label for="fullName" class="block font-medium text-slate-700 mb-0.5">Full Name <span
                                            class="text-rose-500">*</span></label>
                                    <input type="text" id="fullName" name="fullName" required
                                        placeholder="e.g. John Smith"
                                        class="w-full text-xs p-2 border border-slate-300 rounded bg-white focus:outline-none focus:border-slate-800">
                                </div>
                                <div>
                                    <label for="emailAddress" class="block font-medium text-slate-700 mb-0.5">Email
                                        Address
                                        <span class="text-rose-500">*</span></label>
                                    <input type="email" id="emailAddress" name="emailAddress" required
                                        placeholder="name@example.com"
                                        class="w-full text-xs p-2 border border-slate-300 rounded bg-white focus:outline-none focus:border-slate-800">
                                </div>
                                <div>
                                    <label for="phoneWhatsApp" class="block font-medium text-slate-700 mb-0.5">WhatsApp /
                                        Phone <span class="text-rose-500">*</span></label>
                                    <input type="tel" id="phoneWhatsApp" name="phoneWhatsApp" required
                                        placeholder="+1 555 000 0000"
                                        class="w-full text-xs p-2 border border-slate-300 rounded bg-white focus:outline-none focus:border-slate-800">
                                </div>
                                <div>
                                    <label for="country" class="block font-medium text-slate-700 mb-0.5">Country of
                                        Residence
                                        <span class="text-rose-500">*</span></label>
                                    <input type="text" id="country" name="country" required
                                        placeholder="e.g. United States, Australia, UK"
                                        class="w-full text-xs p-2 border border-slate-300 rounded bg-white focus:outline-none focus:border-slate-800">
                                </div>
                            </div>

                            <!-- Google reCAPTCHA v2 Checkbox Container -->
                            <div class="mb-3 flex justify-start">
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" id="submitBtn"
                                class="w-full bg-slate-900 hover:bg-slate-800 active:bg-slate-950 text-white font-bold py-3 px-4 rounded transition-all text-xs tracking-wider uppercase shadow flex items-center justify-center gap-2">
                                <span>PLAN MY TRIP</span>
                            </button>
                        </section>

                    </form>
                </div>
            @endif
        </div>


        <script>
            // Everything below only runs when the form exists (not on the success screen)
            const tripForm = document.getElementById('tripForm');

            if (tripForm) {
                // ---------- Traveler state ----------
                let currentParty = 'Solo';
                let genericCount = 1;
                let adultCount = 2;
                let kidCount = 0;

                // Copies the counts into the hidden inputs so they are submitted
                function syncTravelerInputs() {
                    const isFamily = currentParty === 'Family';
                    document.getElementById('travelerCount').value = isFamily ? adultCount + kidCount : genericCount;
                    document.getElementById('adultsInput').value = isFamily ? adultCount : '';
                    document.getElementById('kidsInput').value = isFamily ? kidCount : '';
                }

                function handleTravelerPartyChange(partyType) {
                    currentParty = partyType;
                    const genericStepper = document.getElementById('genericStepper');
                    const familyStepper = document.getElementById('familyStepper');
                    const btnMinus = document.getElementById('btnMinusGeneric');
                    const btnPlus = document.getElementById('btnPlusGeneric');
                    const label = document.getElementById('genericStepperLabel');

                    genericStepper.classList.remove('hidden');
                    familyStepper.classList.add('hidden');

                    if (partyType === 'Solo') {
                        genericCount = 1;
                        btnMinus.disabled = true;
                        btnPlus.disabled = true;
                        btnMinus.classList.add('opacity-40');
                        btnPlus.classList.add('opacity-40');
                        label.textContent = 'Solo Traveler:';
                    } else if (partyType === 'Couple') {
                        genericCount = 2;
                        btnMinus.disabled = true;
                        btnPlus.disabled = true;
                        btnMinus.classList.add('opacity-40');
                        btnPlus.classList.add('opacity-40');
                        label.textContent = 'Couple Count:';
                    } else if (partyType === 'Family') {
                        genericStepper.classList.add('hidden');
                        familyStepper.classList.remove('hidden');
                    } else if (partyType === 'Friends') {
                        genericCount = 3;
                        btnMinus.disabled = false;
                        btnPlus.disabled = false;
                        btnMinus.classList.remove('opacity-40');
                        btnPlus.classList.remove('opacity-40');
                        label.textContent = 'Friends / Buddies Count:';
                    } else if (partyType === 'Group') {
                        genericCount = 6;
                        btnMinus.disabled = false;
                        btnPlus.disabled = false;
                        btnMinus.classList.remove('opacity-40');
                        btnPlus.classList.remove('opacity-40');
                        label.textContent = 'Group / Organization Size:';
                    } else {
                        genericCount = 1;
                        btnMinus.disabled = false;
                        btnPlus.disabled = false;
                        btnMinus.classList.remove('opacity-40');
                        btnPlus.classList.remove('opacity-40');
                        label.textContent = 'Estimated Count:';
                    }

                    document.getElementById('genericCountDisplay').textContent = genericCount;
                    syncTravelerInputs();                       // <-- added
                }

                function updateGenericStepper(delta) {
                    if (currentParty === 'Solo' || currentParty === 'Couple') return;
                    genericCount = Math.max(1, genericCount + delta);
                    document.getElementById('genericCountDisplay').textContent = genericCount;
                    syncTravelerInputs();                       // <-- added
                }

                function updateAdultsStepper(delta) {
                    adultCount = Math.max(1, adultCount + delta);
                    document.getElementById('adultsCountDisplay').textContent = adultCount;
                    document.getElementById('familyTotalDisplay').textContent = adultCount + kidCount;
                    syncTravelerInputs();                       // <-- added
                }

                function updateKidsStepper(delta) {
                    kidCount = Math.max(0, kidCount + delta);
                    document.getElementById('kidsCountDisplay').textContent = kidCount;
                    document.getElementById('familyTotalDisplay').textContent = adultCount + kidCount;
                    syncTravelerInputs();                       // <-- added
                }

                // ---------- "Other" text fields ----------
                function toggleOtherDestination(isOther) {
                    const wrapper = document.getElementById('otherDestinationWrapper');
                    const input = document.getElementById('destinationOther');
                    if (isOther) {
                        wrapper.classList.remove('hidden');
                        input.required = true;
                        input.focus();
                    } else {
                        wrapper.classList.add('hidden');
                        input.required = false;
                        input.value = '';
                    }
                }

                function toggleOtherTripType(isOther) {
                    const wrapper = document.getElementById('otherTripTypeWrapper');
                    const input = document.getElementById('tripTypeOther');
                    if (isOther) {
                        wrapper.classList.remove('hidden');
                        input.required = true;
                        input.focus();
                    } else {
                        wrapper.classList.add('hidden');
                        input.required = false;
                        input.value = '';
                    }
                }

                // ---------- "Select at least one" checkbox groups ----------
                const tripTypeBoxes = document.querySelectorAll('input[name="tripType[]"]');
                function validateTripType() {
                    const anyChecked = [...tripTypeBoxes].some(c => c.checked);
                    tripTypeBoxes[0].setCustomValidity(anyChecked ? '' : 'Please select at least one trip type.');
                }
                tripTypeBoxes.forEach(c => c.addEventListener('change', validateTripType));
                validateTripType();

                const mattersBoxes = document.querySelectorAll('input[name="matters[]"]');
                function validateMatters() {
                    const anyChecked = [...mattersBoxes].some(c => c.checked);
                    mattersBoxes[0].setCustomValidity(anyChecked ? '' : 'Please select at least one option.');
                }
                mattersBoxes.forEach(c => c.addEventListener('change', validateMatters));
                validateMatters();

                // ---------- Timing options ----------
                function handleTimingToggle(option) {
                    const wrappers = {
                        roughly: 'timingRoughlyWrapper',
                        exact: 'timingExactWrapper',
                        flexible: 'timingFlexibleWrapper'
                    };

                    Object.entries(wrappers).forEach(([key, id]) => {
                        const wrapper = document.getElementById(id);
                        const show = key === option;
                        wrapper.classList.toggle('hidden', !show);
                        wrapper.querySelectorAll('input, select').forEach(el => el.required = show);
                    });
                }

                // ---------- Initial setup ----------
                window.addEventListener('load', function () {
                    handleTravelerPartyChange('Solo');
                });
            }
        </script>

    </main>

@stop
