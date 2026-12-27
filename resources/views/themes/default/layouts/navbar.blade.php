@php
    $currentUrl = url()->current();
    $isHomeActive = request()->routeIs('index.front');
    $isCompanyActive = request()->routeIs(
        'page.posttype_detail',
        'page.pagedetail',
        'page.blogs',
        'page.blogdetail',
        'page.team',
        'page.teamdetail',
    );
    $isDestinationActive = request()->routeIs('destination-list', 'activity-listpage');
    $isTrekkingActive = request()->routeIs('trekking-list');
    $isClimbingActive = request()->routeIs('expedition-list');
    if (request()->routeIs('trip.tripdetail') && isset($data)) {
        if ($trekking->contains(fn($cat) => $cat->trips->contains('id', $data->id))) {
            $isTrekkingActive = true;
        } elseif ($expedition->contains(fn($cat) => $cat->trips->contains('id', $data->id))) {
            $isClimbingActive = true;
        }
    }
    $isContactActive = isset($contact) && $contact && $currentUrl === route('page.posttype_detail', $contact->uri);
@endphp
<nav class="bg-white sticky top-0 z-[999]" aria-label="Main Navigation">
    <div class="w-full max-w-[1600px] mx-auto px-5 sm:px-8 lg:px-10 xl:px-12 2xl:px-16">
        <div class="flex items-center justify-between h-24">
            <!-- Brand Logo -->
            <a href="{{ url('/') }}" class="flex items-center group min-w-0">
                <img src="{{ asset('theme-assets/img/logo/logo.webp') }}" alt="SATzORI ADVENTURES" loading="lazy"
                    class="h-24 w-auto max-w-full object-contain">
            </a>
            <!-- Desktop Navigation Links -->
            <div
                class="hidden lg:flex items-center gap-1.5 xl:gap-2 text-lg font-medium uppercase tracking-wider text-[var(--text-primary)] flex-1 justify-center">
                <!-- HOME -->
                <a href="{{ url('/') }}"
                    class="nav-link py-2 hover:text-[var(--primary)] {{ $isHomeActive ? 'active text-[var(--teal-brand)] font-semibold' : '' }}">
                    HOME
                </a>
                <span class="text-[#607382]">
                    |
                </span>

                <!-- COMPANY MEGA MENU TRIGGER -->
                <div class="relative py-7">
                    <button data-mega-target="company"
                        class="nav-link flex items-center gap-1 py-2 uppercase hover:text-[var(--primary)] {{ $isCompanyActive ? 'active text-[var(--teal-brand)] font-semibold' : '' }}">
                        COMPANY
                    </button>
                    <!-- COMPANY MEGA MENU CONTAINER -->
                    <div data-mega-menu="company"
                        class="mega-menu-container fixed left-0 right-0 max-w-8xl mx-auto px-12 z-50">
                        <div
                            class="bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden mega-menu-content">
                            <div class="p-6">
                                <div class="grid grid-cols-5 gap-2">
                                    @foreach ($navigations as $nav)
                                        @php $navUrl = route('page.posttype_detail', $nav->uri); @endphp
                                        <a href="{{ $navUrl }}"
                                            class="flex items-center gap-2.5 p-2 rounded-lg hover:bg-slate-50 capitalize hover:text-[var(--primary)] font-meduim text-lg transition-all {{ $currentUrl === $navUrl ? 'bg-slate-100 text-[var(--teal-brand)] font-semibold' : 'text-[var(--text-primary)]' }}">
                                            <svg class="w-4 h-4 text-[var(--primary)]" fill="currentColor"
                                                viewBox="0 0 24 24">
                                                <path d="M14 6l-3.75 5 2.85 3.8-1.6 1.2L7.75 10 2 18h20L14 6z" />
                                            </svg>
                                            {{ $nav->post_type }}
                                        </a>
                                    @endforeach
                                    <a href="{{ route('page.blogs') }}"
                                        class="flex items-center gap-2.5 p-2 rounded-lg hover:bg-slate-50 capitalize hover:text-[var(--primary)] font-meduim text-lg transition-all {{ request()->routeIs('page.blogs', 'page.blogdetail') ? 'bg-slate-100 text-[var(--teal-brand)] font-semibold' : 'text-[var(--text-primary)]' }}">
                                        <svg class="w-4 h-4 text-[var(--primary)]" fill="currentColor"
                                            viewBox="0 0 24 24">
                                            <path d="M14 6l-3.75 5 2.85 3.8-1.6 1.2L7.75 10 2 18h20L14 6z" />
                                        </svg>
                                        News & Blogs
                                    </a>
                                    <a href="{{ route('page.team') }}"
                                        class="flex items-center gap-2.5 p-2 rounded-lg hover:bg-slate-50 capitalize hover:text-[var(--primary)] font-meduim text-lg transition-all {{ request()->routeIs('page.team', 'page.teamdetail') ? 'bg-slate-100 text-[var(--teal-brand)] font-semibold' : 'text-[var(--text-primary)]' }}">
                                        <svg class="w-4 h-4 text-[var(--primary)]" fill="currentColor"
                                            viewBox="0 0 24 24">
                                            <path d="M14 6l-3.75 5 2.85 3.8-1.6 1.2L7.75 10 2 18h20L14 6z" />
                                        </svg>
                                        Team Member
                                    </a>
                                    <a href="{{ route('review.get') }}"
                                        class="flex items-center gap-2.5 p-2 rounded-lg hover:bg-slate-50 capitalize hover:text-[var(--primary)] font-meduim text-lg transition-all {{ request()->routeIs('page.team', 'page.teamdetail') ? 'bg-slate-100 text-[var(--teal-brand)] font-semibold' : 'text-[var(--text-primary)]' }}">
                                        <svg class="w-4 h-4 text-[var(--primary)]" fill="currentColor"
                                            viewBox="0 0 24 24">
                                            <path d="M14 6l-3.75 5 2.85 3.8-1.6 1.2L7.75 10 2 18h20L14 6z" />
                                        </svg>
                                        Client Review
                                    </a>
                                </div>
                            </div>
                            @include('themes.default.layouts.features_banner')

                        </div>
                    </div>
                </div>

                <span class="text-[#607382]">
                    |
                </span>

                <!-- DESTINATION MEGA MENU TRIGGER -->
                <div class="relative py-7">
                    <button data-mega-target="destination"
                        class="nav-link flex items-center gap-1 py-2 uppercase hover:text-[var(--primary)] {{ $isDestinationActive ? 'active text-[var(--teal-brand)] font-semibold' : '' }}">
                        DESTINATION
                    </button>
                    <!-- DESTINATION MEGA MENU CONTAINER -->
                    <div data-mega-menu="destination"
                        class="mega-menu-container fixed left-0 right-0 max-w-8xl mx-auto px-12 z-50">
                        <div
                            class="bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden mega-menu-content">
                            <div class="flex min-h-[300px]">
                                <!-- Left Vertical Tabs -->
                                <div class="w-1/4 bg-white border-r border-slate-200 py-3">
                                    @foreach ($destinations as $index => $des)
                                        <button data-tab-group="dest" data-tab-target="{{ $des->uri }}"
                                            class="tab-btn {{ $index === 0 ? 'active' : '' }} w-full text-left px-6 py-2.5 flex items-center justify-between font-medium text-[19px] text-[var(--text-primary)]">
                                            {{ strtoupper($des->title) }}
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 5l7 7-7 7" />
                                            </svg>
                                        </button>
                                    @endforeach
                                </div>

                                <!-- Right Content Panels -->
                                <div class="w-3/4 p-6 flex flex-col justify-between">
                                    @foreach ($destinations as $index => $des)
                                        <div data-content-group="dest" data-content-id="{{ $des->uri }}"
                                            class="{{ $index === 0 ? '' : 'hidden' }} space-y-6">
                                            <!-- Destination Trips -->
                                            <div class="grid grid-cols-3 gap-y-4 gap-x-6 capitalize">
                                                @foreach ($des->categories->take(9) as $cat)
                                                    <a href="{{ route('activity-listpage', $cat->uri) }}"
                                                        class="flex items-center gap-2 text-[19px] font-medium text-black hover:text-[var(--primary)]">
                                                        <span class="text-[var(--teal-brand)] font-bold">
                                                            <i class="fa-solid fa-arrow-right"></i>
                                                        </span>
                                                        {{ $cat->title }}
                                                    </a>
                                                @endforeach
                                                @if ($des->categories->isEmpty())
                                                    <p class="text-gray-500 col-span-3">
                                                        No data available for this destination.
                                                    </p>
                                                @endif
                                            </div>
                                            <!-- EXPLORE ALL BUTTON -->
                                            <div class="pt-6">
                                                <a href="{{ route('destination-list', $des->uri) }}"
                                                    class="btn-join-group hidden sm:inline-flex">
                                                    <span>EXPLORE ALL</span>
                                                    <span
                                                        class="w-5 h-5 rounded-full border border-white/40 flex items-center justify-center text-[16px]">
                                                        <i class="fa-solid fa-arrow-right"></i>
                                                    </span>
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            @include('themes.default.layouts.features_banner')
                        </div>
                    </div>
                </div>

                <span class="text-[#607382]">
                    |
                </span>

                <!-- TREKKING MEGA MENU TRIGGER -->
                <div class="relative py-7">
                    <button data-mega-target="trekking"
                        class="nav-link flex items-center gap-1 py-2 uppercase hover:text-[var(--primary)] {{ $isTrekkingActive ? 'active text-[var(--teal-brand)] font-semibold' : '' }}">
                        TREKKING
                    </button>
                    <!-- TREKKING MEGA MENU CONTAINER -->
                    <div data-mega-menu="trekking"
                        class="mega-menu-container fixed left-0 right-0 max-w-8xl mx-auto px-12 z-50">
                        <div
                            class="bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden mega-menu-content">
                            <div class="flex min-h-[340px]">
                                <!-- Left Side Tabs -->
                                <div class="w-1/4 bg-white border-r border-slate-200 py-3">
                                    @foreach ($trekking as $row)
                                        <button data-tab-group="trek" data-tab-target="{{ $row->uri }}"
                                            class="tab-btn {{ $loop->first ? 'active' : '' }} w-full text-left px-6 py-3.5 flex items-center justify-between font-medium text-[19px] text-[var(--text-primary)]">
                                            {{ $row->title }}
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 5l7 7-7 7" />
                                            </svg>
                                        </button>
                                    @endforeach
                                </div>
                                <!-- Right Content Panels -->
                                <div class="w-3/4 p-6 flex flex-col justify-between">
                                    @foreach ($trekking as $row)
                                        <div data-content-group="trek" data-content-id="{{ $row->uri }}"
                                            class="{{ $loop->first ? '' : 'hidden' }} space-y-6">
                                            <div class="grid grid-cols-3 gap-y-3.5 gap-x-6 capitalize">
                                                @forelse ($row->trips->take(9) as $trip)
                                                    <a href="{{ route('trip.tripdetail', $trip->uri) }}"
                                                        class="flex items-center gap-2 text-[19px] font-medium text-black hover:text-[var(--primary)]">
                                                        <span class="text-[var(--teal-brand)] font-bold">
                                                            <i class="fa-solid fa-arrow-right">
                                                            </i>
                                                        </span>
                                                        {{ $trip->trip_title }}
                                                    </a>
                                                @empty
                                                    <p class="text-gray-500 col-span-3">No trips available.</p>
                                                @endforelse
                                            </div>
                                            <!-- EXPLORE ALL BUTTON -->
                                            <div class="pt-6">
                                                <a href="{{ route('trekking-list', $row->uri) }}"
                                                    class="btn-join-group hidden sm:inline-flex">
                                                    <span> EXPLORE ALL </span>
                                                    <span
                                                        class="w-5 h-5 rounded-full border border-white/40 flex items-center justify-center text-[16px]">
                                                        <i class="fa-solid fa-arrow-right"></i>
                                                    </span>
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            @include('themes.default.layouts.features_banner')
                        </div>
                    </div>
                </div>

                <span class="text-[#607382]">
                    |
                </span>

                <!-- CLIMBING MEGA MENU TRIGGER -->
                <div class="relative py-7">
                    <button data-mega-target="climbing"
                        class="nav-link flex items-center gap-1 py-2 uppercase hover:text-[var(--primary)] {{ $isClimbingActive ? 'active text-[var(--teal-brand)] font-semibold' : '' }}">
                        CLIMBING
                    </button>
                    <!-- CLIMBING MEGA MENU CONTAINER -->
                    <div data-mega-menu="climbing"
                        class="mega-menu-container fixed left-0 right-0 max-w-8xl mx-auto px-12 z-50">
                        <div
                            class="bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden mega-menu-content">
                            <div class="flex min-h-[300px]">
                                <!-- Left Side Tabs -->
                                <div class="w-1/4 bg-white border-r border-slate-200 py-3">
                                    @foreach ($expedition as $row)
                                        <button data-tab-group="climb" data-tab-target="{{ $row->uri }}"
                                            class="tab-btn {{ $loop->first ? 'active' : '' }} w-full text-left px-6 py-3.5 flex items-center justify-between font-normal text-[19px] text-[var(--text-primary)]">
                                            {{ $row->title }}
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 5l7 7-7 7" />
                                            </svg>
                                        </button>
                                    @endforeach
                                </div>
                                <!-- Right Content Panels -->
                                <div class="w-3/4 p-6 flex flex-col justify-between">
                                    @foreach ($expedition as $row)
                                        <div data-content-group="climb" data-content-id="{{ $row->uri }}"
                                            class="{{ $loop->first ? '' : 'hidden' }} space-y-6">
                                            <div class="grid grid-cols-3 gap-y-3.5 gap-x-6 capitalize">
                                                @forelse ($row->trips->take(9) as $trip)
                                                    <a href="{{ route('trip.tripdetail', $trip->uri) }}"
                                                        class="flex items-center gap-2 text-[19px] font-medium text-black hover:text-[var(--primary)]">
                                                        <span class="text-[var(--teal-brand)] font-bold">
                                                            <i class="fa-solid fa-arrow-right"></i>
                                                        </span>
                                                        {{ $trip->trip_title }}
                                                    </a>
                                                @empty
                                                    <p class="text-gray-500 col-span-3">No trips available.</p>
                                                @endforelse
                                            </div>
                                            <!-- EXPLORE ALL BUTTON -->
                                            <div class="pt-6">
                                                <a href="{{ route('expedition-list', $row->uri) }}"
                                                    class="btn-join-group hidden sm:inline-flex">
                                                    <span> EXPLORE ALL </span>
                                                    <span
                                                        class="w-5 h-5 rounded-full border border-white/40 flex items-center justify-center text-[16px]">
                                                        <i class="fa-solid fa-arrow-right"></i>
                                                    </span>
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            @include('themes.default.layouts.features_banner')
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Navbar CTA & Icons -->
            <div class="flex items-center gap-2 xl:gap-2 shrink-0 ml-4">
                <a href="{{ route('customize-trip') }}" class="btn-customize-trip-group hidden sm:inline-flex">
                    Customize Your Trip
                </a>
                <a href="{{ route('page.join-group') }}" class="btn-join-group hidden sm:inline-flex">
                    <span>
                        JOIN A GROUP
                    </span>
                    <span
                        class="w-5 h-5 rounded-full border border-white/40 flex items-center justify-center text-[16px]">
                        <i class="fa-solid fa-arrow-right"></i>
                    </span>
                </a>
                <!-- Search Button Trigger -->
                <button data-search-toggle
                    class="p-2 hover:text-slate-700 text-[var(--primary)] transition-colors rounded-full hover:bg-slate-100"
                    aria-label="Open Search">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </button>

                <!-- Language Switcher -->
                <div class="relative" id="language-container">
                    <!-- Language Trigger -->
                    <button id="language-toggle" type="button"
                        class="flex items-center gap-1.5 hover:text-slate-700 text-black cursor-pointer font-normal text-[17px] uppercase pl-3 border-l border-slate-200 transition-colors"
                        aria-expanded="false" aria-haspopup="true">
                        <!-- Globe Icon -->
                        <svg class="w-7 h-7 text-[var(--primary)]" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 002 2h1.5a2.5 2.5 0 002.5-2.5V7a2 2 0 00-2-2h-1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                         <span id="active-language">EN</span>
                        <!-- <i id="language-arrow" class="fa-solid fa-chevron-down text-xs ml-0.5 transition-transform duration-200"></i> -->
                    </button>
                    <!-- Language Dropdown -->
             
                    <div id="language-dropdown"
                        class="hidden absolute right-0 top-full mt-3 w-24 bg-white rounded-xl border border-slate-200 shadow-xl overflow-hidden z-50">
                        <!-- English -->
                        <a href="#" onclick="changeLanguage('en'); return false;"
                            class="flex items-center justify-between px-2 py-2 text-sm font-normal text-black hover:bg-slate-50 hover:text-[var(--primary)] transition-colors">
                            <span>ENGLISH</span>
                            <i class="fa-solid fa-check text-[var(--primary)] text-xs"></i>
                        </a>

                        <div class="mx-3 border-t border-slate-100"></div>

                        <!-- French -->
                        <a href="#" onclick="changeLanguage('fr'); return false;"
                            class="block px-2 py-2 text-sm font-normal text-black hover:bg-slate-50 hover:text-[var(--primary)] transition-colors">
                            FRANCE
                        </a>

                        <div class="mx-3 border-t border-slate-100"></div>

                        <!-- German -->
                        <a href="#" onclick="changeLanguage('de'); return false;"
                            class="block px-2 py-2 text-sm font-normal text-black hover:bg-slate-50 hover:text-[var(--primary)] transition-colors">
                            GERMAN
                        </a>

                        <div class="mx-3 border-t border-slate-100"></div>

                        <!-- Italian -->
                        <a href="#" onclick="changeLanguage('it'); return false;"
                            class="block px-2 py-2 text-sm font-normal text-black hover:bg-slate-50 hover:text-[var(--primary)] transition-colors">
                            ITALIAN
                        </a>

                        <div class="mx-3 border-t border-slate-100"></div>

                        <!-- Spanish -->
                        <a href="#" onclick="changeLanguage('es'); return false;"
                            class="block px-2 py-2 text-sm font-normal text-black hover:bg-slate-50 hover:text-[var(--primary)] transition-colors">
                            SPANISH
                        </a>
                    </div>

                </div>
                <!-- Mobile Menu Button -->
                <button id="mobile-menu-toggle"
                    class="lg:hidden p-2 text-[var(--text-primary)] hover:bg-slate-100 rounded-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</nav>

<!-- MOBILE NAVIGATION DRAWER -->
<div id="mobile-menu-drawer" class="hidden fixed inset-0 z-[1000] bg-slate-900/60 backdrop-blur-sm lg:hidden">
    <div class="flex h-full w-[88%] max-w-md flex-col bg-white shadow-2xl">
        <!-- MOBILE MENU HEADER -->
        <div class="flex items-center justify-between border-b border-slate-200 px-5">
            <a href="{{ url('/') }}" class="flex flex-1 min-w-0 items-center lg:ml-0">
                <!-- make here width auto i.e w-auto to keep the image in it's original aspect ratio but as per the client request it is made w-full for now -->
                <img src="{{ asset('theme-assets/img/logo/logo.webp') }}" alt="{{ $setting->site_name }}"
                    class="h-18 w-full max-w-full">
            </a>
            <button id="mobile-menu-close" type="button"
                class="ml-4 flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-[#607382] transition-transform duration-300 hover:rotate-90 hover:bg-slate-100 hover:text-[var(--text-primary)]"
                aria-label="Close menu">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>
        <!-- MOBILE MENU CONTENT -->
        <div class="flex-1 overflow-y-auto px-5 py-5">
            <div class="space-y-1">
                <!-- HOME -->
                <a href="{{ url('/') }}"
                    class="flex items-center justify-between border-b border-slate-100 py-4 text-base font-semibold uppercase tracking-wide {{ $isHomeActive ? 'text-[var(--teal-brand)]' : 'text-[var(--text-primary)]' }}">
                    <span>
                        HOME
                    </span>
                    <i class="fa-solid fa-house text-sm"></i>
                </a>

                <!-- COMPANY  -->
                <div class="mobile-nav-accordion border-b border-slate-100">
                    <button type="button"
                        class="mobile-nav-accordion-toggle flex w-full items-center justify-between py-4 text-base font-semibold uppercase tracking-wide {{ $isCompanyActive ? 'text-[var(--teal-brand)]' : 'text-[var(--text-primary)]' }}">
                        <span>
                            COMPANY
                        </span>
                        <i class="fa-solid fa-chevron-down text-sm transition-transform duration-300"></i>
                    </button>
                    <div class="mobile-nav-accordion-content hidden pb-3">
                        <div class="space-y-1 rounded-xl bg-slate-50 p-2">
                            @foreach ($navigations as $nav)
                                @php $navUrl = route('page.posttype_detail', $nav->uri); @endphp
                                <a href="{{ $navUrl }}"
                                    class="mobile-nav-sub-link {{ $currentUrl === $navUrl ? 'active' : '' }}">
                                    <i class="fa-solid fa-arrow-right"></i>
                                    {{ $nav->post_type }}
                                </a>
                            @endforeach
                            <a href="{{ route('page.blogs') }}"
                                class="mobile-nav-sub-link {{ request()->routeIs('page.blogs', 'page.blogdetail') ? 'active' : '' }}">
                                <i class="fa-solid fa-arrow-right"></i>
                                News & Blogs
                            </a>
                            <a href="{{ route('page.team') }}"
                                class="mobile-nav-sub-link {{ request()->routeIs('page.team', 'page.teamdetail') ? 'active' : '' }}">
                                <i class="fa-solid fa-arrow-right"></i>
                                Team Member
                            </a>
                        </div>
                    </div>
                </div>

                <!-- DESTINATION -->
                <div class="mobile-nav-accordion border-b border-slate-100">
                    <button type="button"
                        class="mobile-nav-accordion-toggle flex w-full items-center justify-between py-4 text-base font-semibold uppercase tracking-wide {{ $isDestinationActive ? 'text-[var(--teal-brand)]' : 'text-[var(--text-primary)]' }}">
                        <span>
                            DESTINATION
                        </span>
                        <i class="fa-solid fa-chevron-down text-sm transition-transform duration-300"></i>
                    </button>
                    <div class="mobile-nav-accordion-content hidden pb-3">
                        <div class="space-y-1 rounded-xl bg-slate-50 p-2">
                            <!-- NEPAL -->
                            @foreach ($destinations as $index => $des)
                                <div class="mobile-nav-nested-accordion">
                                    <button type="button"
                                        class="mobile-nav-nested-toggle flex w-full items-center justify-between rounded-lg px-3 py-3 text-left text-[17px] font-semibold uppercase text-slate-800">
                                        <span>
                                            {{ strtoupper($des->title) }}
                                        </span>
                                        <i
                                            class="fa-solid fa-chevron-down text-[16px] transition-transform duration-300"></i>
                                    </button>
                                    <div class="mobile-nav-nested-content hidden px-2 pb-2">
                                        @foreach ($des->categories->take(5) as $cat)
                                            @php $catUrl = route('activity-listpage', $cat->uri); @endphp
                                            <a href="{{ $catUrl }}"
                                                class="mobile-nav-sub-link {{ $currentUrl === $catUrl ? 'active' : '' }}">
                                                <i class="fa-solid fa-arrow-right"></i>
                                                {{ $cat->title }}
                                            </a>
                                        @endforeach
                                        <a href="{{ route('destination-list', $des->uri) }}"
                                            class="btn-join-group flex w-full items-center justify-center gap-3">
                                            <span> EXPLORE ALL </span>
                                            <span
                                                class="w-5 h-5 rounded-full border border-white/40 flex items-center justify-center text-[16px]">
                                                <i class="fa-solid fa-arrow-right"></i>
                                            </span>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- TREKKING -->
                <div class="mobile-nav-accordion border-b border-slate-100">
                    <button type="button"
                        class="mobile-nav-accordion-toggle flex w-full items-center justify-between py-4 text-base font-semibold uppercase tracking-wide {{ $isTrekkingActive ? 'text-[var(--teal-brand)]' : 'text-[var(--text-primary)]' }}">
                        <span>
                            TREKKING
                        </span>
                        <i class="fa-solid fa-chevron-down text-sm transition-transform duration-300"></i>
                    </button>
                    <div class="mobile-nav-accordion-content hidden pb-3">
                        <div class="space-y-1 rounded-xl bg-slate-50 p-2">
                            <!-- ANNAPURNA -->
                            @foreach ($trekking as $row)
                                <div class="mobile-nav-nested-accordion">
                                    <button type="button"
                                        class="mobile-nav-nested-toggle flex w-full items-center justify-between rounded-lg px-3 py-3 text-left text-[17px] font-semibold uppercase text-slate-800">
                                        <span>
                                            {{ $row->title }}
                                        </span>
                                        <i
                                            class="fa-solid fa-chevron-down text-[16px] transition-transform duration-300"></i>
                                    </button>
                                    <div class="mobile-nav-nested-content hidden px-2 pb-2">
                                        @forelse ($row->trips->take(5) as $trip)
                                            @php $tripUrl = route('trip.tripdetail', $trip->uri); @endphp
                                            <a href="{{ $tripUrl }}"
                                                class="mobile-nav-sub-link {{ $currentUrl === $tripUrl ? 'active' : '' }}">
                                                <i class="fa-solid fa-arrow-right"></i>
                                                {{ $trip->trip_title }}
                                            </a>
                                        @endforeach
                                        <a href="{{ route('trekking-list', $row->uri) }}"
                                            class="btn-join-group flex w-full items-center justify-center gap-3">
                                            <span>EXPLORE ALL</span>
                                            <span
                                                class="w-5 h-5 rounded-full border border-white/40 flex items-center justify-center text-[16px]">
                                                <i class="fa-solid fa-arrow-right"></i>
                                            </span>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- CLIMBING -->
                <div class="mobile-nav-accordion border-b border-slate-100">
                    <button type="button"
                        class="mobile-nav-accordion-toggle flex w-full items-center justify-between py-4 text-base font-semibold uppercase tracking-wide {{ $isClimbingActive ? 'text-[var(--teal-brand)]' : 'text-[var(--text-primary)]' }}">
                        <span>
                            CLIMBING
                        </span>
                        <i class="fa-solid fa-chevron-down text-sm transition-transform duration-300"></i>
                    </button>
                    <div class="mobile-nav-accordion-content hidden pb-3">
                        <div class="space-y-1 rounded-xl bg-slate-50 p-2">
                            <!-- 8000M -->
                            @foreach ($expedition as $row)
                                <div class="mobile-nav-nested-accordion">
                                    <button type="button"
                                        class="mobile-nav-nested-toggle flex w-full items-center justify-between rounded-lg px-3 py-3 text-left text-[17px] font-semibold uppercase text-slate-800">
                                        <span>
                                            {{ $row->title }}
                                        </span>
                                        <i
                                            class="fa-solid fa-chevron-down text-[16px] transition-transform duration-300"></i>
                                    </button>
                                    <div class="mobile-nav-nested-content hidden px-2 pb-2">
                                        @forelse ($row->trips->take(5) as $trip)
                                            @php $tripUrl = route('trip.tripdetail', $trip->uri); @endphp
                                            <a href="{{ $tripUrl }}"
                                                class="mobile-nav-sub-link {{ $currentUrl === $tripUrl ? 'active' : '' }}">
                                                <i class="fa-solid fa-arrow-right"></i>
                                                {{ $trip->trip_title }}
                                            </a>
                                        @endforeach
                                        <a href="{{ route('expedition-list', $row->uri) }}"
                                            class="btn-join-group flex w-full items-center justify-center gap-3">
                                            <span>EXPLORE ALL</span>
                                            <span
                                                class="w-5 h-5 rounded-full border border-white/40 flex items-center justify-center text-[16px]">
                                                <i class="fa-solid fa-arrow-right"></i>
                                            </span>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- EQUIPMENT -->
                <a href=""
                    class="flex items-center justify-between border-b border-slate-100 py-4 text-base font-semibold uppercase tracking-wide text-[var(--text-primary)]">
                    <span>
                        EQUIPMENT
                    </span>
                    <i class="fa-solid fa-arrow-right text-base"></i>
                </a>
                <!-- CONTACT  -->
                @if ($contact)
                    <a href="{{ route('page.posttype_detail', $contact->uri) }}"
                        class="flex items-center justify-between border-b border-slate-100 py-4 text-base font-semibold uppercase tracking-wide {{ $isContactActive ? 'text-[var(--teal-brand)]' : 'text-[var(--text-primary)]' }}">
                        <span>
                            {{ $contact->post_type }}
                        </span>
                        <i class="fa-solid fa-arrow-right text-base"></i>
                    </a>
                @endif

                <!-- MOBILE SUPPORT + SOCIAL -->
                <div class="mt-5 rounded-lg border border-slate-200 bg-slate-50 p-4">
                    <!-- SUPPORT -->
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <span
                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[var(--primary)]/10 text-[var(--primary)]">
                                <i class="fa-solid fa-headset text-sm"></i>
                            </span>
                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                                    Need Assistance?
                                </p>
                                <p class="mt-0.5 text-sm font-semibold text-[var(--text-primary)]">
                                    24hrs Support
                                </p>
                            </div>
                        </div>
                    </div>
                    <!-- PHONE -->
                    <a href="tel:{{ $setting->whatsapp }}"
                        class="mt-3 flex items-center gap-2 border-t border-slate-200 pt-3 text-sm font-medium text-slate-700 transition hover:text-[var(--primary)]">
                        <i class="fa-solid fa-phone text-xs text-[var(--primary)]"></i>
                        <span>{{ $setting->whatsapp }}</span>
                    </a>
                    <!-- SOCIAL -->
                    <div class="mt-4 flex items-center justify-between border-t border-slate-200 pt-3">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                            Follow Us
                        </span>
                        <div class="flex items-center gap-2">
                            <a href="{{ $setting->facebook_link }}" aria-label="Facebook"
                                class="flex h-8 w-8 items-center justify-center rounded-full bg-white text-[var(--primary)] shadow-sm ring-1 ring-slate-200 transition hover:bg-[var(--primary)] hover:text-white">
                                <i class="fa-brands fa-facebook-f text-sm"></i>
                            </a>
                            <a href="{{ $setting->linkedin_link }}" aria-label="LinkedIn"
                                class="flex h-8 w-8 items-center justify-center rounded-full bg-white text-[var(--primary)] shadow-sm ring-1 ring-slate-200 transition hover:bg-[var(--primary)] hover:text-white">
                                <i class="fa-brands fa-linkedin-in text-sm"></i>
                            </a>
                            <a href="{{ $setting->youtube_link }}" aria-label="YouTube"
                                class="flex h-8 w-8 items-center justify-center rounded-full bg-white text-[var(--primary)] shadow-sm ring-1 ring-slate-200 transition hover:bg-red-600 hover:text-white">
                                <i class="fa-brands fa-youtube text-sm"></i>
                            </a>
                            <a href="{{ $setting->instagram_link }}" aria-label="Instagram"
                                class="flex h-8 w-8 items-center justify-center rounded-full bg-white text-[var(--primary)] shadow-sm ring-1 ring-slate-200 transition hover:bg-pink-600 hover:text-white">
                                <i class="fa-brands fa-instagram text-sm"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--  MOBILE CTA -->
        <div class="border-t border-slate-200 bg-white p-5">
            <a href="{{ route('page.join-group') }}"
                class="btn-join-group flex w-full items-center justify-center gap-3">
                <span>
                    JOIN A GROUP
                </span>
                <span class="flex h-5 w-5 items-center justify-center rounded-full border border-white/40 text-[16px]">
                    <i class="fa-solid fa-arrow-right"></i>
                </span>
            </a>
        </div>
    </div>
</div>
