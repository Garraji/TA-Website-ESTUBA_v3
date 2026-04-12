<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#2D68C4">
        <meta name="msapplication-navbutton-color" content="#2D68C4">
        <meta name="apple-mobile-web-app-status-bar-style" content="default">
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo_sd.png') }}">
        <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/logo_sd.png') }}">
        <link rel="apple-touch-icon" href="{{ asset('images/logo_sd.png') }}">
        <title>Login Admin &mdash; SDN 1 Banjaran</title>
        <link rel="icon" type="image/png" href="{{ asset('images/logo_sd.png') }}">
        <link rel="apple-touch-icon" href="{{ asset('images/logo_sd.png') }}">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased min-h-screen flex items-center justify-center"
          style="background: linear-gradient(135deg, #1a3566 0%, #2D68C4 60%, #4a8fd4 100%);">
        <div class="w-full max-w-sm px-4 py-8">
            <!-- Logo / Brand -->
            <div class="text-center mb-8">
                <div class="w-16 h-16 bg-accent rounded-2xl flex items-center justify-center mx-auto shadow-lg mb-4">
                    <i class="bi bi-mortarboard-fill text-[#1a3566] text-3xl"></i>
                </div>
                <h1 class="text-white text-xl font-bold">Admin Panel</h1>
                <p class="text-blue-200/70 text-sm mt-1">SDN 1 Banjaran</p>
            </div>

            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">
                <div class="px-8 pt-7 pb-8">
                    {{ $slot }}
                </div>
            </div>

            <p class="text-center text-blue-200/50 text-xs mt-6">
                &copy; {{ date('Y') }} SDN 1 Banjaran. Hak cipta dilindungi.
            </p>
        </div>
    </body>
</html>
