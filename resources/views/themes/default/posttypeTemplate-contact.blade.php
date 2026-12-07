@extends('themes.default.common.master')
@section('title', $data->post_type)
@section('meta_keyword', $data->meta_keyword)
@section('meta_description', $data->meta_description)
@section('thumbnail', $data->banner)
@section('content')
    <style>
        /* CONTACT GOOGLE MAP */
        .contact-map {
            width: 100%;
            height: 380px;
            overflow: hidden;
        }

        .contact-map iframe {
            display: block;
            width: 100% !important;
            height: 100% !important;
            border: 0;
        }

        /* Tablet */
        @media (max-width: 1023px) {
            .contact-map {
                height: 350px;
            }
        }

        /* Mobile */
        @media (max-width: 640px) {
            .contact-map {
                height: 280px;
            }
        }
    </style>

    <main id="main-content" class="satori-contact-page bg-white" aria-label="Contact Satori Adventures">

        <section class="relative h-[220px] sm:h-[260px] lg:h-[285px] overflow-hidden"
            aria-labelledby="{{ $data->post_type }}-page-title">
            <img src="{{ $data->banner ? asset('uploads/original/' . $data->banner) : asset('theme-assets/about-banner.jpg') }}"
                alt="{{ $data->post_type }}" width="1920" height="600" fetchpriority="high" decoding="async"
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
                            {{ $data->post_type }}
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
                            {{ $data->post_type }}
                        </span>
                    </nav>
                </div>
            </div>
        </section>

        <!-- 02. CONTACT CONTENT -->
        <section class="bg-white py-7 sm:py-9 lg:py-10" aria-labelledby="contact-information-title">
            <div class="max-w-8xl mx-auto px-5 sm:px-8 lg:px-12 xl:px-16">
                <!-- MAIN GRID -->
                <div
                    class="grid grid-cols-1 lg:grid-cols-[300px_minmax(0,1fr)] xl:grid-cols-[380px_minmax(0,1fr)] gap-7 lg:gap-9">
                    <!-- LEFT COLUMN -->
                    <aside aria-labelledby="company-contact-title">
                        <div class="flex items-center gap-2 mb-5">
                            <span class="w-1.5 h-9 bg-[var(--teal-brand)]" aria-hidden="true"></span>
                            <h2 id="company-contact-title"
                                class="pt-1 text-[var(--text-primary)] text-[28px] sm:text-[30px] font-bold uppercase tracking-tight">
                                {{ $setting->site_name }}
                            </h2>
                        </div>

                        <!-- CONTACT INFORMATION -->
                        <div class="space-y-4">
                            <!-- ADDRESS -->
                            <div class="flex items-center gap-3">
                                <div
                                    class="shrink-0 w-12 h-12 rounded-full bg-[var(--text-primary)] text-white flex items-center justify-center">
                                    <i class="fa-solid fa-location-dot text-[24px]" aria-hidden="true"></i>
                                </div>
                                <div>
                                    <h3
                                        class="text-[var(--teal-brand)] text-xl sm:text-[22px] font-bold uppercase tracking-wide">
                                        ADDRESS
                                    </h3>
                                    <address
                                        class="not-italic text-black text-base sm:text-[17px] font-normal leading-[1.5]">
                                        {{ $setting->address }}
                                    </address>
                                </div>
                            </div>
                            <!-- P.O. BOX -->
                            <div class="flex items-start gap-3">
                                <div
                                    class="shrink-0 w-12 h-12 rounded-full bg-[var(--text-primary)] text-white flex items-center justify-center">
                                    <i class="fa-solid fa-envelope-open-text text-[24px]" aria-hidden="true"></i>
                                </div>
                                <div>
                                    <h3
                                        class="text-[var(--teal-brand)] text-xl sm:text-[22px] font-bold uppercase tracking-wide">
                                        P.O. BOX
                                    </h3>
                                    <p class="not-italic text-black text-base sm:text-[17px] font-normal leading-[1.5]">
                                        {{ $setting->po_box }}
                                    </p>
                                </div>
                            </div>
                            <!-- PHONE -->
                            <div class="flex items-start gap-3">
                                <div
                                    class="shrink-0 w-12 h-12 rounded-full bg-[var(--text-primary)] text-white flex items-center justify-center">
                                    <i class="fa-solid fa-phone text-[24px]" aria-hidden="true"></i>
                                </div>
                                <div>
                                    <h3
                                        class="text-[var(--teal-brand)] text-xl sm:text-[22px] font-bold uppercase tracking-wide">
                                        PHONE NUMBER
                                    </h3>
                                    <div class="mt-1 space-y-0.5">
                                        <a
                                            class="not-italic text-black text-base sm:text-[17px] font-normal leading-[1.5] hover:text-[var(--teal-brand)] transition-colors">
                                            {{ $setting->mobile }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <!-- WHATSAPP -->
                            <div class="flex items-start gap-3">
                                <div
                                    class="shrink-0 w-12 h-12 rounded-full bg-[var(--text-primary)] text-white flex items-center justify-center">
                                    <i class="fa-brands fa-whatsapp text-[24px]" aria-hidden="true"></i>
                                </div>
                                <div>
                                    <h3
                                        class="text-[var(--teal-brand)] text-xl sm:text-[22px] font-bold uppercase tracking-wide">
                                        WHATSAPP
                                    </h3>
                                    <a
                                        class="not-italic text-black text-base sm:text-[17px] font-normal leading-[1.5] hover:text-[var(--teal-brand)] transition-colors">
                                        {{ $setting->whatsapp }}
                                    </a>
                                </div>
                            </div>
                            <!-- FAX -->
                            <div class="flex items-start gap-3">
                                <div
                                    class="shrink-0 w-12 h-12 rounded-full bg-[var(--text-primary)] text-white flex items-center justify-center">
                                    <i class="fa-solid fa-fax text-[24px]" aria-hidden="true"></i>
                                </div>
                                <div>
                                    <h3
                                        class="text-[var(--teal-brand)] text-xl sm:text-[22px] font-bold uppercase tracking-wide">
                                        FAX
                                    </h3>
                                    <p class="not-italic text-black text-base sm:text-[17px] font-normal leading-[1.5]">
                                        {{ $setting->phone }}
                                    </p>
                                </div>
                            </div>
                            <!-- EMAIL -->
                            <div class="flex items-start gap-3">
                                <div
                                    class="shrink-0 w-12 h-12 rounded-full bg-[var(--text-primary)] text-white flex items-center justify-center">
                                    <i class="fa-solid fa-envelope text-[24px]" aria-hidden="true"></i>
                                </div>
                                <div>
                                    <h3
                                        class="text-[var(--teal-brand)] text-xl sm:text-[22px] font-bold uppercase tracking-wide">
                                        EMAIL
                                    </h3>
                                    <a
                                        class="not-italic text-black text-base sm:text-[17px] font-normal leading-[1.5] break-all hover:text-[var(--teal-brand)] transition-colors">
                                        {{ $setting->email_primary }}
                                    </a>
                                    <br>
                                    <a
                                        class="not-italic text-black text-base sm:text-[17px] font-normal leading-[1.5] break-all hover:text-[var(--teal-brand)] transition-colors">
                                        {{ $setting->email_secondary }}
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- OFFICE HOURS -->
                        <div class="mt-6 rounded-[4px] bg-[#dceef5] p-4 sm:p-5">
                            <h3 class="text-[var(-text-primary)] text-2xl sm:text-[25px] font-bold uppercase">
                                OFFICE HOURS
                            </h3>
                            <div class="mt-2 text-black text-base sm:text-[17px] font-normal leading-[1.5]">
                                {!! $setting->office_hour !!}
                            </div>
                        </div>
                        <!-- SOCIAL MEDIA -->
                        <div class="flex items-center gap-2 mt-4">
                            <a href="{{ $setting->facebook_link }}" aria-label="Facebook"
                                class="w-10 h-10 rounded-full bg-[var(--text-primary)] text-white flex items-center justify-center hover:bg-[var(--teal-brand)] transition-colors">
                                <i class="fa-brands fa-facebook-f text-[17px]" aria-hidden="true"></i>
                            </a>
                            <a href="{{ $setting->twitter_link }}" aria-label="X"
                                class="w-10 h-10 rounded-full bg-[var(--text-primary)] text-white flex items-center justify-center hover:bg-[var(--teal-brand)] transition-colors">
                                <i class="fa-brands fa-x-twitter text-[17px]" aria-hidden="true"></i>
                            </a>
                            <a href="{{ $setting->instagram_link }}" aria-label="Instagram"
                                class="w-10 h-10 rounded-full bg-[var(--text-primary)] text-white flex items-center justify-center hover:bg-[var(--teal-brand)] transition-colors">
                                <i class="fa-brands fa-instagram text-[17px]" aria-hidden="true"></i>
                            </a>
                            <a href="{{ $setting->youtube_link }}" aria-label="YouTube"
                                class="w-10 h-10 rounded-full bg-[var(--text-primary)] text-white flex items-center justify-center hover:bg-[var(--teal-brand)] transition-colors">
                                <i class="fa-brands fa-youtube text-[17px]" aria-hidden="true"></i>
                            </a>
                        </div>
                    </aside>

                    <!-- RIGHT COLUMN -->
                    <div class="min-w-0">
                        <!-- LOCATION -->
                        <section aria-labelledby="location-title">
                            <div class="flex items-center gap-2 mb-4">
                                <span class="w-1.5 h-9 bg-[var(--teal-brand)]" aria-hidden="true"></span>
                                <h2 id="location-title"
                                    class="pt-1 text-[var(--text-primary)] text-[28px] sm:text-[30px] font-bold uppercase tracking-tight">
                                    WE ARE LOCATED HERE
                                </h2>
                            </div>
                            <!-- Map -->
                            <div class="contact-map overflow-hidden rounded-[4px] border-2 border-slate-200 bg-slate-100">
                                {!! $setting->google_map !!}
                            </div>
                        </section>

                        <!-- SEND US EMAIL -->
                        <section class="mt-6" aria-labelledby="send-email-title">
                            <div class="flex items-center gap-2 mb-4">
                                <span class="w-1.5 h-9 bg-[var(--teal-brand)]" aria-hidden="true"></span>
                                <h2 id="send-email-title"
                                    class="pt-1 text-[var(--text-primary)] text-[28px] sm:text-[30px] font-bold uppercase tracking-tight">
                                    SEND US EMAIL
                                </h2>
                            </div>
                            <!-- CONTACT FORM -->
                            <form action="{{ route('post.contact') }}" method="POST"
                                class="rounded-[4px] bg-[#dceef5] p-4 sm:p-5 lg:p-6">
                                @csrf
                                <input type="hidden" id="g_recaptcha_response" name="g_recaptcha_response" />

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <!-- FULL NAME -->
                                    <div>
                                        <label for="full-name"
                                            class="block mb-1.5 text-black text-lg sm:text-xl font-medium uppercase">
                                            FULL NAME
                                        </label>
                                        <input id="full-name" name="full_name" type="text" autocomplete="name"
                                            required aria-describedby="full-name-error"
                                            class="w-full h-8 px-3 rounded-[4px] border border-white bg-white text-[var(--figma-navy)] text-sm sm:text-[15px] outline-none focus:border-[var(--teal-brand)] focus:ring-2 focus:ring-[var(--teal-brand)]/10 transition-all"
                                            placeholder="Enter your full name">
                                        <p id="full-name-error" class="mt-1 hidden text-sm font-medium text-red-600"
                                            role="alert"></p>
                                    </div>
                                    <!-- EMAIL -->
                                    <div>
                                        <label for="email"
                                            class="block mb-1.5 text-black text-lg sm:text-xl font-medium uppercase">
                                            EMAIL
                                        </label>
                                        <input id="email" name="email" type="email" autocomplete="email"
                                            required aria-describedby="email-error"
                                            class="w-full h-8 px-3 rounded-[4px] border border-white bg-white text-[var(--figma-navy)] text-sm sm:text-[15px] outline-none focus:border-[var(--teal-brand)] focus:ring-2 focus:ring-[var(--teal-brand)]/10 transition-all"
                                            placeholder="Enter your email">
                                        <p id="email-error" class="mt-1 hidden text-sm font-medium text-red-600"
                                            role="alert"></p>
                                    </div>
                                    <!-- COUNTRY -->
                                    <div>
                                        <label for="country"
                                            class="block mb-1.5 text-black text-lg sm:text-xl font-medium uppercase">
                                            COUNTRY
                                        </label>
                                        <select id="country" name="country" autocomplete="country-name"
                                            aria-describedby="country-error"
                                            class="w-full h-8 px-3 rounded-[4px] border border-white bg-white text-[var(--figma-navy)] text-sm sm:text-[15px] outline-none focus:border-[var(--teal-brand)] focus:ring-2 focus:ring-[var(--teal-brand)]/10 transition-all">
                                            <option value="">Select your country</option>
                                            <option value="Nepal">Nepal</option>
                                            <option value="India">India</option>
                                            <option value="United States">United States</option>
                                            <option value="United Kingdom">United Kingdom</option>
                                            <option value="Australia">Australia</option>
                                            <option value="Canada">Canada</option>
                                            <option value="Germany">Germany</option>
                                        </select>
                                        <p id="country-error" class="mt-1 hidden text-sm font-medium text-red-600"
                                            role="alert"></p>
                                    </div>

                                    <!-- PHONE -->
                                    <div>
                                        <label for="phone"
                                            class="block mb-1.5 text-black text-lg sm:text-xl font-medium uppercase">
                                            PHONE/Mobile NUMBER
                                        </label>
                                        <input id="phone" name="phone" type="tel" autocomplete="tel"
                                            aria-describedby="phone-error"
                                            class="w-full h-8 px-3 rounded-[4px] border border-white bg-white text-[var(--figma-navy)] text-sm sm:text-[15px] outline-none focus:border-[var(--teal-brand)] focus:ring-2 focus:ring-[var(--teal-brand)]/10 transition-all"
                                            placeholder="+977">
                                        <p id="phone-error" class="mt-1 hidden text-sm font-medium text-red-600"
                                            role="alert"></p>
                                    </div>
                                </div>
                                <!-- QUESTION -->
                                <div class="mt-4">
                                    <label for="question"
                                        class="block mb-1.5 text-black text-lg sm:text-xl font-medium uppercase">
                                        QUESTION
                                    </label>
                                    <textarea id="question" name="question" rows="3" required aria-describedby="question-error"
                                        class="w-full px-3 py-2.5 rounded-[4px] border border-white bg-white text-[var(--figma-navy)] text-sm sm:text-[15px] outline-none resize-y focus:border-[var(--teal-brand)] focus:ring-2 focus:ring-[var(--teal-brand)]/10 transition-all"
                                        placeholder="Write your question here..."></textarea>
                                    <p id="question-error" class="mt-1 hidden text-sm font-medium text-red-600"
                                        role="alert"></p>
                                </div>
                                <!-- PREFERRED CONTACT METHOD -->

                                <div class="mt-4">
                                    <fieldset>
                                        <legend class="block mb-1.5 text-black text-lg sm:text-xl font-medium uppercase">
                                            PREFERRED CONTACT METHOD
                                        </legend>
                                        <div class="flex flex-wrap items-center gap-x-5 gap-y-2">
                                            <label
                                                class="inline-flex items-center gap-2 cursor-pointer text-black text-sm sm:text-[15px]">
                                                <input type="radio" name="preferred_contact_method" value="WhatsApp"
                                                    class="h-4 w-4 border-slate-300 text-[var(--teal-brand)] focus:ring-[var(--teal-brand)]">
                                                <span>WhatsApp</span>
                                            </label>

                                            <label
                                                class="inline-flex items-center gap-2 cursor-pointer text-black text-sm sm:text-[15px]">
                                                <input type="radio" name="preferred_contact_method" value="Viber"
                                                    class="h-4 w-4 border-slate-300 text-[var(--teal-brand)] focus:ring-[var(--teal-brand)]">
                                                <span>Viber</span>
                                            </label>

                                            <label
                                                class="inline-flex items-center gap-2 cursor-pointer text-black text-sm sm:text-[15px]">
                                                <input type="radio" name="preferred_contact_method" value="Phone Call"
                                                    class="h-4 w-4 border-slate-300 text-[var(--teal-brand)] focus:ring-[var(--teal-brand)]">
                                                <span>Phone Call</span>
                                            </label>

                                            <label
                                                class="inline-flex items-center gap-2 cursor-pointer text-black text-sm sm:text-[15px]">
                                                <input type="radio" name="preferred_contact_method" value="Email"
                                                    class="h-4 w-4 border-slate-300 text-[var(--teal-brand)] focus:ring-[var(--teal-brand)]">
                                                <span>Email</span>
                                            </label>
                                        </div>
                                        <p id="preferred-contact-method-error"
                                            class="mt-1 hidden text-sm font-medium text-red-600" role="alert"></p>
                                        <div id="preferred-contact-details" class="mt-3 hidden">
                                            <label for="preferred-contact-value"
                                                class="block mb-1.5 text-black text-lg sm:text-xl font-medium uppercase">
                                                CONTACT DETAILS
                                            </label>
                                            <input id="preferred-contact-value" name="preferred_contact_value"
                                                type="text" autocomplete="off"
                                                aria-describedby="preferred-contact-value-error"
                                                class="w-full h-8 px-3 rounded-[4px] border border-white bg-white text-[var(--figma-navy)] text-sm sm:text-[15px] outline-none focus:border-[var(--teal-brand)] focus:ring-2 focus:ring-[var(--teal-brand)]/10 transition-all"
                                                placeholder="Enter your contact details">
                                            <p id="preferred-contact-value-error"
                                                class="mt-1 hidden text-sm font-medium text-red-600" role="alert"></p>
                                        </div>
                                    </fieldset>
                                </div>
                                <!-- CAPTCHA PLACEHOLDER -->
                                <div class="mt-4">
                                    <div
                                        class="flex min-h-[38px] w-fit items-center gap-2 rounded-[2px] border border-slate-200 bg-white px-2.5 py-2">
                                        <input id="captcha-check" name="captcha_check" type="checkbox" required
                                            aria-describedby="captcha-error" class="h-3.5 w-3.5 rounded border-slate-300">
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
                                    <p id="captcha-error" class="mt-1 hidden text-sm font-medium text-red-600"
                                        role="alert"></p>
                                </div>
                                <!-- SUBMIT -->
                                <button type="submit"
                                    class="mt-4 w-full h-10 rounded-[3px] bg-[var(--teal-brand)] hover:bg-[var(--teal-dark)] text-white text-xs sm:text-sm font-bold uppercase tracking-wide transition-all duration-200">
                                    SEND MESSAGE
                                </button>
                            </form>
                        </section>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <script src="https://www.google.com/recaptcha/api.js?render={{ env('SITE_KEY') }}"></script>
    <script>
        grecaptcha.ready(function() {
            function executeRecaptcha() {
                grecaptcha.execute('<?php echo env('SITE_KEY'); ?>', {
                    action: 'homepage'
                }).then(function(token) {
                    document.getElementById('g_recaptcha_response').value = token;
                });
            }

            // Initial execution of reCAPTCHA
            executeRecaptcha();

            // Refresh the reCAPTCHA token every 100 seconds (less than 2 minutes)
            setInterval(executeRecaptcha, 900000);
        });
    </script>
@endsection

@section('schema')
@endsection
