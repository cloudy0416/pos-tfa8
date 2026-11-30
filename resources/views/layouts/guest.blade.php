<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'POS System') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gradient-to-br from-[#071326] via-[#0f294a] to-[#1e3a8a]">
            <div class="mb-4 text-center">
                <a href="/" class="text-3xl font-extrabold tracking-wider text-white">
                    POS <span class="text-sky-400">SYSTEM</span>
                </a>
                <p class="text-xs text-slate-300 mt-1 uppercase tracking-widest">Authorized Staff Portal</p>
            </div>

            <div class="w-full sm:max-w-md mt-2 px-8 py-6 bg-white shadow-2xl overflow-hidden sm:rounded-xl border-t-4 border-[#0f294a]">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>