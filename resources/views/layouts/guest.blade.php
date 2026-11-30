<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Helpdesk</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f3f5f2] font-sans text-slate-900 antialiased">
    <main class="flex min-h-screen items-center justify-center px-4 py-10">
        <div class="w-full max-w-md rounded-3xl bg-white px-6 py-8 shadow-xl shadow-slate-900/10 ring-1 ring-slate-900/5 sm:px-10 sm:py-10">
            <div class="mb-9 flex items-center justify-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#183d39]">
                    <svg class="h-5 w-5 text-[#b8d7c6]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8m-8 4h5m-8 6l1.5-3H18a3 3 0 003-3V6a3 3 0 00-3-3H6a3 3 0 00-3 3v11a3 3 0 002 3z"/>
                    </svg>
                </div>
                <span class="text-lg font-semibold tracking-tight text-slate-900">Helpdesk</span>
            </div>

            {{ $slot }}
        </div>
    </main>
</body>
</html>
