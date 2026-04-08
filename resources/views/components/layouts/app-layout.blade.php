<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo_sd.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/logo_sd.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo_sd.png') }}">

    {{-- ── SEO Meta Tags ───────────────────────────────────────────────── --}}
    @php
        $_seo      = $seo ?? [];
        $_title    = $_seo['full_title'] ?? (isset($title) ? $title : (\App\Models\SiteSetting::get('seo_site_name', 'SDN 1 Banjaran')));
        $_desc     = $_seo['description'] ?? \App\Models\SiteSetting::get('seo_default_description', '');
        $_ogImage  = $_seo['og_image']    ?? \App\Models\SiteSetting::get('seo_default_og_image', '');
        $_ogType   = $_seo['og_type']     ?? 'website';
        $_canonical= $_seo['canonical']   ?? url()->current();
        $_siteName = $_seo['site_name']   ?? \App\Models\SiteSetting::get('seo_site_name', 'SDN 1 Banjaran');
    @endphp

    <title>{{ $_title }}</title>
    <meta name="description" content="{{ $_desc }}">
    <link rel="canonical" href="{{ $_canonical }}">
    <meta name="author" content="{{ $_siteName }}">
    <meta name="robots" content="index, follow">

    {{-- Open Graph --}}
    <meta property="og:type"        content="{{ $_ogType }}">
    <meta property="og:title"       content="{{ $_title }}">
    <meta property="og:description" content="{{ $_desc }}">
    <meta property="og:url"         content="{{ $_canonical }}">
    <meta property="og:site_name"   content="{{ $_siteName }}">
    @if($_ogImage)
    <meta property="og:image"       content="{{ $_ogImage }}">
    <meta property="og:image:alt"   content="{{ $_title }}">
    @endif

    {{-- Twitter Card --}}
    <meta name="twitter:card"        content="{{ $_ogImage ? 'summary_large_image' : 'summary' }}">
    <meta name="twitter:title"       content="{{ $_title }}">
    <meta name="twitter:description" content="{{ $_desc }}">
    @if($_ogImage)
    <meta name="twitter:image"       content="{{ $_ogImage }}">
    @endif

    <meta name="theme-color" content="#2D68C4">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

</head>
<body class="font-sans text-[#161616] bg-[#F8FAFC] antialiased overflow-x-hidden" x-data="appState()" x-init="init()" @scroll.window="onScroll()">
    <!-- Skip to main content link for accessibility -->
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-50 focus:bg-primary focus:text-white focus:px-4 focus:py-2 focus:rounded">
        Lompat ke konten utama
    </a>

    <!-- Loading Screen -->
    <div id="loadingScreen" x-show="loading"
         x-transition:leave="transition ease-in-out duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-[9999] flex items-center justify-center bg-white/95 backdrop-blur-sm">
        <div class="text-center select-none">
            <div class="w-10 h-10 border-2 border-primary/30 border-t-primary rounded-full animate-spin mx-auto"></div>
            <p class="mt-3 text-sm font-medium text-primary">Memuat halaman...</p>
        </div>
    </div>

    <!-- Scroll Progress Bar -->
    <div class="fixed top-0 left-0 right-0 h-1 bg-gradient-to-r from-primary via-secondary to-accent z-40 transition-all duration-200" :style="{ width: scrollPercentage + '%' }" role="progressbar" :aria-valuenow="Math.round(scrollPercentage)" aria-valuemin="0" aria-valuemax="100" aria-label="Progress scroll halaman"></div>

    <!-- Header -->
    @include('components.header')

    <!-- Main Content -->
    <main class="min-h-screen overflow-x-clip" id="main-content">
        {{ $slot }}
    </main>

    <!-- Footer -->
    @include('components.footer')

    <!-- Back to Top Button -->
    <button @click="scrollToTop()"
            x-show="scrollY > 300"
            x-transition:enter="transition ease-out duration-300"
            x-transition:leave="transition ease-in duration-200"
            aria-label="Kembali ke atas halaman"
            class="fixed bottom-5 right-4 sm:bottom-8 sm:right-8 bg-primary hover:bg-blue-700 text-white rounded-full p-3 shadow-lg hover:shadow-2xl transition-all z-40 hover:scale-110 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
        <i class="bi bi-arrow-up" aria-hidden="true"></i>
    </button>

</body>
</html>
