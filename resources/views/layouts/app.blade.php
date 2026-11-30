<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Helpdesk</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --sidebar-width: 260px;
        }
        @keyframes fadeIn {
            from { opacity:0; transform:translateY(8px); }
            to   { opacity:1; transform:translateY(0); }
        }
        @keyframes slideDown {
            from { opacity:0; transform:translateY(-10px); }
            to   { opacity:1; transform:translateY(0); }
        }
        .main-content { animation: fadeIn 0.4s ease both; }
        .alert-flash  { animation: slideDown 0.35s ease both; }

        /* Sidebar gradient glow */
        .sidebar-glow {
            background: linear-gradient(160deg, #0f2027 0%, #134e4a 50%, #0f2027 100%);
        }
        .nav-item-active {
            background: linear-gradient(90deg, rgba(45,212,191,0.2) 0%, rgba(45,212,191,0.05) 100%);
            border-left: 3px solid #2dd4bf;
        }
        .nav-item {
            border-left: 3px solid transparent;
            transition: all 0.2s ease;
        }
        .nav-item:hover {
            background: rgba(255,255,255,0.05);
            border-left-color: rgba(45,212,191,0.4);
        }
        /* Sidebar user badge */
        .user-badge {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.1);
        }
        /* Topbar */
        .topbar {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(0,0,0,0.06);
        }
        /* Page scrollbar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body class="bg-slate-50 font-sans text-slate-800 antialiased">

@php
    $staff  = auth()->user()->role === 'petugas';
    $navItems = [
        ['route' => 'dashboard',       'label' => 'Dashboard',   'pattern' => 'dashboard',    'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
    ];
    if ($staff) {
        $navItems[] = ['route' => 'tickets.index', 'label' => 'Semua Tiket', 'pattern' => 'tickets.*', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'];
        $navItems[] = ['route' => 'replies.index', 'label' => 'Tanggapan', 'pattern' => 'replies.index', 'icon' => 'M8 10h8m-8 4h5m-8 6l1.5-3H18a3 3 0 003-3V6a3 3 0 00-3-3H6a3 3 0 00-3 3v11a3 3 0 002 3z'];
        $navItems[] = ['route' => 'categories.index', 'label' => 'Kategori', 'pattern' => 'categories*', 'icon' => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z'];
    } else {
        $navItems[] = ['route' => 'tickets.create', 'label' => 'Buat Pengaduan', 'pattern' => 'tickets.create', 'icon' => 'M12 4v16m8-8H4'];
        $navItems[] = ['route' => 'tickets.index', 'label' => 'Tiket Saya', 'pattern' => 'tickets.*', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'];
    }
    $navItems[] = ['route' => 'profile.edit', 'label' => 'Profil', 'pattern' => 'profile.*', 'icon' => 'M20 21a8 8 0 00-16 0m8-10a4 4 0 100-8 4 4 0 000 8z'];
@endphp

<div x-data="{ open: false }" class="min-h-screen lg:flex">

    {{-- ========== SIDEBAR ========== --}}
    <aside class="sidebar-glow fixed inset-y-0 left-0 z-30 flex w-[260px] flex-col -translate-x-full transition-transform duration-300 lg:static lg:translate-x-0"
           :class="{ 'translate-x-0': open }"
           @click.outside="open = false">

        {{-- Logo --}}
        <div class="flex h-16 items-center gap-3 px-5 border-b border-white/[0.07]">
            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-teal-400 to-cyan-500 shadow-md shadow-teal-900/50">
                <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </div>
            <div>
                <div class="text-sm font-bold text-white leading-none">Helpdesk</div>
            </div>
        </div>

        {{-- Section label --}}
        <div class="px-5 pt-5 pb-2">
            <span class="text-[10px] font-bold uppercase tracking-widest text-white/25">Menu Utama</span>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 space-y-0.5 px-3 pb-4 overflow-y-auto">
            @foreach ($navItems as $item)
                @php
                    $active = $item['route'] === 'tickets.index'
                        ? (request()->routeIs('tickets.*') && ! request()->routeIs('tickets.create'))
                        : request()->routeIs($item['pattern']);
                @endphp
                <a href="{{ route($item['route']) }}"
                   class="nav-item flex items-center gap-3 rounded-r-xl px-3 py-2.5 text-sm font-medium transition-all
                          {{ $active ? 'nav-item-active text-teal-300' : 'text-white/60 hover:text-white/90' }}">
                    <svg class="h-[18px] w-[18px] flex-shrink-0 {{ $active ? 'text-teal-400' : 'text-white/40' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/>
                    </svg>
                    {{ $item['label'] }}
                    @if ($active)
                        <span class="ml-auto h-1.5 w-1.5 rounded-full bg-teal-400 flex-shrink-0"></span>
                    @endif
                </a>
            @endforeach
        </nav>

        {{-- User info + Logout --}}
        <div class="border-t border-white/[0.07] p-4">
            <div class="user-badge mb-3 flex items-center gap-3 rounded-xl px-3 py-2.5">
                {{-- Avatar initials --}}
                <div class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-lg bg-gradient-to-br from-teal-500 to-teal-700 text-xs font-bold text-white">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <div class="truncate text-sm font-semibold text-white leading-tight">{{ auth()->user()->name }}</div>
                    <div class="text-[11px] text-teal-400/80">{{ $staff ? '🛠 Petugas' : '👤 Pelapor' }}</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button class="flex w-full items-center justify-center gap-2 rounded-xl border border-white/10 bg-white/5 px-3 py-2 text-xs font-medium text-white/60 transition hover:bg-red-500/15 hover:border-red-500/30 hover:text-red-300">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- Overlay for mobile --}}
    <div x-show="open" @click="open = false"
         class="fixed inset-0 z-20 bg-black/50 backdrop-blur-sm lg:hidden"
         x-transition:enter="transition-opacity duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         style="display:none">
    </div>

    {{-- ========== MAIN AREA ========== --}}
    <div class="flex flex-1 flex-col min-w-0">

        {{-- Mobile topbar --}}
        <header class="topbar sticky top-0 z-10 flex items-center gap-3 px-4 py-3 lg:hidden">
            <button @click="open = !open" class="rounded-lg border border-slate-200 p-1.5 text-slate-600 hover:bg-slate-100 transition">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
            <div class="flex items-center gap-2">
                <div class="flex h-6 w-6 items-center justify-center rounded-md bg-gradient-to-br from-teal-400 to-cyan-500">
                    <svg class="h-3.5 w-3.5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
                <span class="font-bold text-slate-800">Helpdesk</span>
            </div>
        </header>

        {{-- Page content --}}
        <main class="main-content flex-1 p-4 sm:p-6 lg:p-8">
            @if (session('ok'))
                <div class="alert-flash mb-5 flex items-center gap-2 rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-800 ring-1 ring-emerald-200">
                    <svg class="h-4 w-4 flex-shrink-0 text-emerald-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    {{ session('ok') }}
                </div>
            @endif
            @if (session('err'))
                <div class="alert-flash mb-5 flex items-center gap-2 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-800 ring-1 ring-red-200">
                    <svg class="h-4 w-4 flex-shrink-0 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    {{ session('err') }}
                </div>
            @endif

            <div class="mx-auto max-w-5xl">
                {{ $slot }}
            </div>
        </main>
    </div>
</div>
</body>
</html>
