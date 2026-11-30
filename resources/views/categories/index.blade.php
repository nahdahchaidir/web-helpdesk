<x-app-layout>
    {{-- Page Header --}}
    <div class="mb-6">
        <div class="text-xs font-semibold uppercase tracking-widest text-teal-600 mb-1">Manajemen</div>
        <h1 class="text-3xl font-extrabold text-slate-900">Kategori</h1>
        <p class="mt-1 text-sm text-slate-500">Kelola kategori tiket untuk klasifikasi yang lebih baik</p>
    </div>

    {{-- Add Category Form --}}
    <div class="mb-5 rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200/80">
        <h2 class="mb-3 text-sm font-bold text-slate-700">Tambah Kategori Baru</h2>
        <form method="POST" action="{{ route('categories.store') }}" class="flex gap-2">
            @csrf
            <div class="relative flex-1">
                <div class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center">
                    <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                </div>
                <input name="name" placeholder="Nama kategori baru…"
                       class="w-full rounded-xl border-slate-200 pl-10 py-2.5 text-sm focus:border-teal-500 focus:ring-teal-500/20 transition">
            </div>
            <button class="inline-flex items-center gap-1.5 rounded-xl bg-gradient-to-r from-teal-600 to-teal-500 px-5 text-sm font-semibold text-white shadow-md shadow-teal-200 transition hover:-translate-y-0.5 hover:shadow-teal-300">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah
            </button>
        </form>
        @error('name')
            <p class="mt-2 flex items-center gap-1 text-xs text-red-500">
                <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                {{ $message }}
            </p>
        @enderror
    </div>

    {{-- Category List --}}
    <div class="rounded-2xl bg-white shadow-sm ring-1 ring-slate-200/80 overflow-hidden">
        <div class="border-b border-slate-100 px-6 py-4">
            <div class="flex items-center gap-2">
                <div class="h-7 w-1 rounded-full bg-gradient-to-b from-teal-500 to-teal-700"></div>
                <h2 class="font-bold text-slate-800">Daftar Kategori ({{ count($categories) }})</h2>
            </div>
        </div>
        <div class="divide-y divide-slate-50">
            @forelse ($categories as $c)
                <div class="group flex flex-wrap items-center gap-3 px-6 py-4 hover:bg-slate-50/80 transition">
                    {{-- Category icon --}}
                    <div class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-xl bg-teal-50 text-teal-600">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                        </svg>
                    </div>

                    {{-- Edit form --}}
                    <form method="POST" action="{{ route('categories.update', $c) }}" class="flex flex-1 items-center gap-2">
                        @csrf @method('PUT')
                        <input name="name" value="{{ $c->name }}"
                               class="min-w-0 flex-1 rounded-xl border-slate-200 text-sm focus:border-teal-500 focus:ring-teal-500/20 transition">
                        <button class="inline-flex items-center gap-1 rounded-xl border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 transition">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Simpan
                        </button>
                    </form>

                    {{-- Ticket count --}}
                    <span class="inline-flex items-center gap-1 rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-500">
                        <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        {{ $c->tickets_count }} tiket
                    </span>

                    {{-- Delete --}}
                    <form method="POST" action="{{ route('categories.destroy', $c) }}" onsubmit="return confirm('Hapus kategori \'{{ $c->name }}\'?')">
                        @csrf @method('DELETE')
                        <button class="rounded-xl p-2 text-slate-400 hover:bg-red-50 hover:text-red-500 transition">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </form>
                </div>
            @empty
                <div class="py-12 text-center text-sm text-slate-400">
                    Belum ada kategori. Tambahkan kategori pertama Anda.
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
