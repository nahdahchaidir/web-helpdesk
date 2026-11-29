<x-app-layout>
    <div class="mb-5 flex items-center justify-between">
        <h1 class="text-2xl font-bold">Tiket</h1>
        <a href="{{ route('tickets.create') }}" class="rounded-lg bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800">Buat tiket</a>
    </div>
    <form class="mb-4 grid gap-2 sm:grid-cols-4">
        <input name="q" value="{{ request('q') }}" placeholder="Cari kode atau judul" class="rounded-lg border-slate-300 text-sm sm:col-span-2">
        <select name="status" class="rounded-lg border-slate-300 text-sm"><option value="">Semua status</option>
            @foreach ($statuses as $s)<option value="{{ $s->id }}" @selected(request('status') == $s->id)>{{ $s->name }}</option>@endforeach</select>
        <div class="flex gap-2">
            <select name="category" class="min-w-0 flex-1 rounded-lg border-slate-300 text-sm"><option value="">Semua kategori</option>
                @foreach ($categories as $c)<option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>@endforeach</select>
            <button class="rounded-lg bg-slate-800 px-4 text-sm font-medium text-white">Cari</button>
        </div>
    </form>
    <div class="divide-y rounded-xl bg-white ring-1 ring-slate-200">
        @forelse ($tickets as $t)
            <a href="{{ route('tickets.show', $t) }}" class="flex items-center justify-between gap-3 px-4 py-3 hover:bg-slate-50">
                <div class="min-w-0"><div class="truncate font-medium">{{ $t->subject }}</div>
                    <div class="text-xs text-slate-500">{{ $t->code }} · {{ $t->category->name }} · prioritas {{ $t->priority }} · {{ $t->user->name }}</div></div>
                <x-badge :status="$t->status" />
            </a>
        @empty
            <p class="p-8 text-center text-sm text-slate-500">Tidak ada tiket yang cocok. Ubah kata kunci atau filter.</p>
        @endforelse
    </div>
    <div class="mt-4">{{ $tickets->links() }}</div>
</x-app-layout>
