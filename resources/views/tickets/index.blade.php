@php $staff = auth()->user()->role === 'petugas'; @endphp
<x-app-layout>
    {{-- Page Header --}}
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <div class="text-xs font-semibold uppercase tracking-widest text-teal-600 mb-1">{{ $staff ? 'Manajemen' : 'Pengaduan' }}</div>
            <h1 class="text-3xl font-extrabold text-slate-900">{{ $staff ? 'Semua Tiket' : 'Tiket Saya' }}</h1>
        </div>
        @unless ($staff)
            <a href="{{ route('tickets.create') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-teal-600 to-teal-500 px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-teal-200 transition hover:shadow-teal-300 hover:-translate-y-0.5">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Buat Pengaduan
            </a>
        @endunless
    </div>

    {{-- Search & Filter --}}
    <form class="mb-5 rounded-2xl bg-white p-4 shadow-sm ring-1 ring-slate-200/80">
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
            <div class="relative sm:col-span-2">
                <div class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center">
                    <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <input name="q" value="{{ request('q') }}" placeholder="{{ $staff ? 'Cari kode, judul, atau pelapor…' : 'Cari kode atau judul tiket…' }}"
                       class="w-full rounded-xl border-slate-200 pl-10 py-2.5 text-sm focus:border-teal-500 focus:ring-teal-500/20 transition">
            </div>
            <select name="status" class="min-w-0 rounded-xl border-slate-200 py-2.5 text-sm focus:border-teal-500 focus:ring-teal-500/20 transition">
                <option value="">Semua status</option>
                @foreach ($statuses as $s)
                    <option value="{{ $s->id }}" @selected(request('status') == $s->id)>{{ $s->name }}</option>
                @endforeach
            </select>
            <div class="flex min-w-0 gap-2">
                <select name="category" class="min-w-0 flex-1 rounded-xl border-slate-200 text-sm py-2.5 focus:border-teal-500 focus:ring-teal-500/20 transition">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $c)
                        <option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
                <button class="inline-flex shrink-0 items-center gap-1.5 rounded-xl bg-slate-800 px-3 text-sm font-semibold text-white hover:bg-slate-700 transition">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    </svg>
                    Filter
                </button>
            </div>
            @if ($staff)
                <input type="date" name="date_from" value="{{ request('date_from') }}"
                       class="w-full min-w-0 rounded-xl border-slate-200 text-sm focus:border-teal-500 focus:ring-teal-500/20 transition"
                       aria-label="Dari tanggal">
                <input type="date" name="date_to" value="{{ request('date_to') }}"
                       class="w-full min-w-0 rounded-xl border-slate-200 text-sm focus:border-teal-500 focus:ring-teal-500/20 transition"
                       aria-label="Sampai tanggal">
            @endif
        </div>
    </form>

    {{-- Ticket List --}}
    <div class="rounded-2xl bg-white shadow-sm ring-1 ring-slate-200/80 overflow-hidden">
        <div class="divide-y divide-slate-50">
            @forelse ($tickets as $t)
                <a href="{{ route('tickets.show', $t) }}"
                   class="group flex items-center justify-between gap-4 px-6 py-4 transition hover:bg-slate-50/80">
                    <div class="flex items-center gap-4 min-w-0">
                        {{-- Priority indicator --}}
                        <div class="relative flex-shrink-0">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl
                                {{ $t->priority === 'tinggi' ? 'bg-red-50' : ($t->priority === 'sedang' ? 'bg-amber-50' : 'bg-slate-100') }}">
                                <svg class="h-5 w-5 {{ $t->priority === 'tinggi' ? 'text-red-500' : ($t->priority === 'sedang' ? 'text-amber-500' : 'text-slate-400') }}"
                                     fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                            </div>
                            @if ($t->priority === 'tinggi')
                                <span class="absolute -top-1 -right-1 flex h-3 w-3">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-60"></span>
                                    <span class="relative inline-flex rounded-full h-3 w-3 bg-red-500"></span>
                                </span>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <div class="truncate font-semibold text-slate-800 group-hover:text-teal-700 transition">{{ $t->subject }}</div>
                            <div class="mt-0.5 flex flex-wrap items-center gap-x-2 gap-y-0.5 text-xs text-slate-400">
                                <span class="font-mono text-slate-500">{{ $t->code }}</span>
                                <span>·</span>
                                <span class="inline-flex items-center gap-1">
                                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                    {{ $t->category->name }}
                                </span>
                                <span>·</span>
                                <span class="inline-flex items-center gap-1 {{ $t->priority === 'tinggi' ? 'font-semibold text-red-500' : ($t->priority === 'sedang' ? 'text-amber-500' : '') }}">
                                    {{ ucfirst($t->priority) }}
                                </span>
                                <span>·</span>
                                <span>{{ $t->user->name }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-shrink-0 items-center gap-2">
                        <x-badge :status="$t->status" />
                        <svg class="h-4 w-4 text-slate-300 transition group-hover:text-teal-500 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                </a>
            @empty
                <div class="flex flex-col items-center justify-center gap-3 py-16 text-center">
                    <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-slate-700">Tidak ada tiket ditemukan</p>
                        <p class="mt-1 text-sm text-slate-400">Coba ubah kata kunci atau filter pencarian</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Pagination --}}
    <div class="mt-5">{{ $tickets->links() }}</div>
</x-app-layout>
