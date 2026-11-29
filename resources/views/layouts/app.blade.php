<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net"><link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 font-sans text-slate-800 antialiased">
@php
    $staff = auth()->user()->role === 'petugas';
    $nav = [['dashboard', 'Dasbor', 'dashboard'], ['tickets.index', 'Tiket', 'tickets*']];
    if ($staff) $nav[] = ['categories.index', 'Kategori', 'categories*'];
@endphp
<div x-data="{ open: false }" class="min-h-screen lg:flex">
    <aside class="fixed inset-y-0 left-0 z-30 w-60 -translate-x-full bg-teal-900 p-5 text-teal-50 transition lg:static lg:translate-x-0"
           :class="{ 'translate-x-0': open }">
        <div class="mb-8 text-lg font-bold tracking-tight">Helpdesk</div>
        <nav class="space-y-1 text-sm">
            @foreach ($nav as [$route, $label, $pattern])
                <a href="{{ route($route) }}" class="block rounded-lg px-3 py-2 font-medium {{ request()->routeIs($pattern) ? 'bg-teal-700 text-white' : 'text-teal-100 hover:bg-teal-800' }}">{{ $label }}</a>
            @endforeach
        </nav>
        <div class="absolute inset-x-5 bottom-5 text-sm">
            <div class="font-medium">{{ auth()->user()->name }}</div>
            <div class="mb-3 text-xs text-teal-300">{{ $staff ? 'Petugas' : 'Pelapor' }}</div>
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button class="w-full rounded-lg border border-teal-700 px-3 py-1.5 text-left hover:bg-teal-800">Keluar</button>
            </form>
        </div>
    </aside>
    <div class="flex-1">
        <header class="flex items-center gap-3 border-b bg-white px-4 py-3 lg:hidden">
            <button @click="open = !open" class="rounded-lg border px-3 py-1 text-sm">Menu</button>
            <span class="font-semibold">Helpdesk</span>
        </header>
        <main class="mx-auto max-w-5xl p-4 sm:p-8">
            @if (session('ok'))<div class="mb-5 rounded-lg bg-emerald-50 px-4 py-3 text-sm text-emerald-800 ring-1 ring-emerald-200">{{ session('ok') }}</div>@endif
            @if (session('err'))<div class="mb-5 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-800 ring-1 ring-red-200">{{ session('err') }}</div>@endif
            {{ $slot }}
        </main>
    </div>
</div>
</body>
</html>
