@php $staff = auth()->user()->role === 'petugas'; @endphp
<x-app-layout>
    {{-- Page Header --}}
    <div class="mb-8 flex flex-wrap items-start justify-between gap-4">
        <div>
            <div class="text-xs font-semibold uppercase tracking-widest text-teal-600 mb-1">Dashboard</div>
            <h1 class="text-3xl font-extrabold text-slate-900 leading-tight">
                Halo, {{ auth()->user()->name }} 👋
            </h1>
            <p class="mt-1 text-sm text-slate-500">{{ now()->translatedFormat('l, d F Y') }} · {{ $staff ? 'Ringkasan seluruh tiket pengaduan' : 'Ringkasan tiket Anda' }}</p>
        </div>
        @if ($staff)
            <a href="{{ route('replies.index') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-slate-800 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-700">
                Lihat Tanggapan
            </a>
        @else
            <a href="{{ route('tickets.create') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-teal-600 to-teal-500 px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-teal-200 transition hover:shadow-teal-300 hover:-translate-y-0.5 hover:from-teal-500 hover:to-teal-400 active:translate-y-0">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Buat Pengaduan
            </a>
        @endif
    </div>

    {{-- Stats Cards --}}
    <div class="mb-8 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
        {{-- Total --}}
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-slate-800 to-slate-900 p-5 text-white shadow-md">
            <div class="absolute -right-3 -top-3 h-20 w-20 rounded-full bg-white/5"></div>
            <div class="absolute -right-5 -bottom-5 h-24 w-24 rounded-full bg-white/5"></div>
            <div class="relative">
                <div class="mb-1 text-xs font-semibold uppercase tracking-wider text-white/50">Total</div>
                <div class="text-3xl font-extrabold">{{ $total }}</div>
                <div class="mt-1 text-xs text-white/40">Semua tiket</div>
            </div>
        </div>

        {{-- Per-status cards --}}
        @php
            $cardStyles = [
                'blue'  => ['from-blue-500',    'to-blue-600',    'bg-blue-500/20',  'text-blue-100',  'text-blue-200/60'],
                'amber' => ['from-amber-500',   'to-orange-500',  'bg-amber-500/20', 'text-amber-100', 'text-amber-200/60'],
                'green' => ['from-emerald-500', 'to-teal-500',    'bg-emerald-500/20','text-emerald-100','text-emerald-200/60'],
                'slate' => ['from-slate-500',   'to-slate-600',   'bg-slate-500/20', 'text-slate-100', 'text-slate-200/60'],
            ];
        @endphp
        @foreach ($statuses as $s)
            @php $cs = $cardStyles[$s->color] ?? $cardStyles['slate']; @endphp
            <a href="{{ route('tickets.index', ['status' => $s->id]) }}"
               class="group relative overflow-hidden rounded-2xl bg-gradient-to-br {{ $cs[0] }} {{ $cs[1] }} p-5 text-white shadow-md transition hover:-translate-y-1 hover:shadow-lg">
                <div class="absolute -right-3 -top-3 h-20 w-20 rounded-full {{ $cs[2] }}"></div>
                <div class="absolute -right-5 -bottom-5 h-24 w-24 rounded-full {{ $cs[2] }}"></div>
                <div class="relative">
                    <div class="mb-1 text-xs font-semibold uppercase tracking-wider {{ $cs[4] }}">{{ $s->name }}</div>
                    <div class="text-3xl font-extrabold {{ $cs[3] }}">{{ $s->total }}</div>
                    <div class="mt-1 flex items-center gap-1 text-xs {{ $cs[4] }}">
                        Lihat tiket
                        <svg class="h-3 w-3 transition-transform group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                    </div>
                </div>
            </a>
        @endforeach
    </div>

    {{-- Recent Tickets --}}
    <div class="rounded-2xl bg-white shadow-sm ring-1 ring-slate-200/80 overflow-hidden">
        {{-- Table header --}}
        <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
            <div class="flex items-center gap-2">
                <div class="h-7 w-1 rounded-full bg-gradient-to-b from-teal-500 to-teal-700"></div>
                <h2 class="font-bold text-slate-800">Tiket Terbaru</h2>
            </div>
            <a href="{{ route('tickets.index') }}" class="flex items-center gap-1 rounded-lg px-3 py-1.5 text-xs font-semibold text-teal-600 hover:bg-teal-50 transition">
                Lihat semua
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        <div class="divide-y divide-slate-50">
            @forelse ($recent as $t)
                <a href="{{ route('tickets.show', $t) }}"
                   class="group flex items-center justify-between gap-3 px-4 py-4 transition hover:bg-slate-50/80 sm:gap-4 sm:px-6">
                    <div class="flex min-w-0 items-center gap-3 sm:gap-4">
                        {{-- Priority dot --}}
                        <div class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-xl
                            {{ $t->priority === 'tinggi' ? 'bg-red-50 text-red-500' : ($t->priority === 'sedang' ? 'bg-amber-50 text-amber-500' : 'bg-slate-100 text-slate-400') }}">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <div class="truncate font-semibold text-slate-800 group-hover:text-teal-700 transition">{{ $t->subject }}</div>
                            <div class="mt-0.5 flex flex-wrap items-center gap-x-2 gap-y-0.5 text-xs text-slate-400">
                                <span class="whitespace-nowrap font-mono">{{ $t->code }}</span>
                                <span aria-hidden="true">·</span>
                                <span class="whitespace-nowrap">{{ $t->user->name }}</span>
                                <span aria-hidden="true">·</span>
                                <span class="whitespace-nowrap">{{ $t->created_at->diffForHumans() }}</span>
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
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-slate-700">{{ $staff ? 'Belum ada tiket masuk' : 'Belum ada tiket' }}</p>
                        <p class="mt-1 text-sm text-slate-400">{{ $staff ? 'Pengaduan baru akan muncul di sini.' : 'Buat pengaduan pertama untuk memulai.' }}</p>
                    </div>
                    @unless ($staff)
                        <a href="{{ route('tickets.create') }}" class="mt-2 inline-flex items-center gap-1.5 rounded-lg bg-teal-600 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-700 transition">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                            Buat Pengaduan
                        </a>
                    @endunless
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
