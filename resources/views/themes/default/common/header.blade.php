<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="robots" content="noindex, nofollow">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Primary SEO Meta Tags -->
    <title>@yield('title')</title>
    <meta name="description" content="@yield('meta_description')">
    {{-- <meta name="robots" content="@yield('robots', 'index, follow')">
        <meta name="robots" content="index, follow">
    --}}
    <link rel="canonical" href="@yield('canonical', url()->current())">

    <!-- Open Graph -->
    <meta property="og:title" content="@yield('title')">
    <meta property="og:description" content="@yield('meta_description')">
    <meta property="og:image" content="@yield('thumbnail', asset('theme-assets/cbrlink.png'))">
    <meta property="og:image:alt" content="@yield('og_image_alt', 'Satori Adventures')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="{{ $setting->site_name }}">

    <!-- Twitter / X -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title')">
    <meta name="twitter:description" content="@yield('meta_description')">
    <meta name="twitter:image" content="@yield('thumbnail', asset('theme-assets/cbrlink.png'))">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Anek+Tamil:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- External Libraries -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css">
    <!-- Toastr CSS (non-critical, loaded async) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"></noscript>

    <!-- Favicons -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('theme-assets/favicon/apple-touch-icon.png') }}">
    <link rel="icon" type="image/webp" href="{{ asset('theme-assets/img/logo/favicon.webp') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('theme-assets/favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('theme-assets/favicon/favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('theme-assets/favicon/site.webmanifest') }}">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: 'var(--primary)',
                        secondary: '#d71920',
                        lightbg: 'var(--light-bg)',
                        darktext: 'var(--figma-navy)',
                        bordercolor: '#d7dde5'
                    },
                    fontFamily: {
                        anek: ['Anek Tamil', 'sans-serif']
                    },
                    boxShadow: {
                        soft: '0 2px 15px rgba(0,0,0,.06)'
                    }
                }
            }
        }
    </script>

    <!-- Custom Stylesheet -->
    <link rel="stylesheet" href="{{ asset('theme-assets/css/styles.css') }}">

    {{-- GLOBAL ORGANIZATION SCHEMA --}}
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@type": "TravelAgency",
        "name": "Satori Advanture",
        "url": "https://",
        "logo": "{{ asset('theme-assets/cbrlink.png') }}",
        "image": "{{ asset('theme-assets/cbrlink.png') }}",
        "address": {
            "@type": "PostalAddress",
            "addressLocality": "Kathmandu",
            "addressCountry": "NP"
        }
    }
    </script>
    <!-- Page Specific Schema -->
    @yield('schema')
</head>
<div id="google_translate_element" class="hidden"></div>

<script type="text/javascript">
    function googleTranslateElementInit() {
        new google.translate.TranslateElement({
            pageLanguage: 'en',
            includedLanguages: 'en,fr,de,it,es',
            autoDisplay: false
        }, 'google_translate_element');
    }
</script>

<script>
function changeLanguage(lang) {
    const select = document.querySelector('.goog-te-combo');

    if (!select) return;

    select.value = lang;
    select.dispatchEvent(new Event('change'));

    // Update button language
    document.getElementById('active-language').textContent = lang;

    // Update dropdown check icon
    document.querySelectorAll('#language-dropdown a').forEach(link => {
        const icon = link.querySelector('i');
        if (icon) icon.remove();
    });

    const activeLink = document.querySelector(
        `#language-dropdown a[data-lang="${lang}"]`
    );

    if (activeLink) {
        activeLink.insertAdjacentHTML(
            'beforeend',
            '<i class="fa-solid fa-check text-[var(--primary)] text-xs"></i>'
        );
    }
}
</script>


<script type="text/javascript"
    src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit">
</script>
<body class="bg-white text-slate-800 antialiased selection:bg-[var(--primary)] selection:text-white">
    @include('themes.default.common.response')
    <!-- Top Info Bar -->
    @include('themes.default.layouts.topbar')
    <!-- Main Navigation Bar with Mega Menus -->
    @include('themes.default.layouts.navbar')
    <!-- Search Modal Overlay -->
    @include('themes.default.layouts.searchbar')
