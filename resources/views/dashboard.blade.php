<x-app-layout>
    <div class="mb-6 flex items-center justify-between">
        <h1 class="text-2xl font-bold">Halo, {{ auth()->user()->name }}</h1>
        <a href="{{ route('tickets.create') }}" class="rounded-lg bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800">Buat tiket</a>
    </div>
    <div class="mb-8 grid grid-cols-2 gap-3 sm:grid-cols-5">
        <div class="rounded-xl bg-white p-4 ring-1 ring-slate-200"><div class="text-2xl font-bold">{{ $total }}</div><div class="text-sm text-slate-500">Semua tiket</div></div>
        @foreach ($statuses as $s)
            <a href="{{ route('tickets.index', ['status' => $s->id]) }}" class="rounded-xl bg-white p-4 ring-1 ring-slate-200 hover:ring-teal-600">
                <div class="text-2xl font-bold">{{ $s->total }}</div><div class="text-sm text-slate-500">{{ $s->name }}</div>
            </a>
        @endforeach
    </div>
    <h2 class="mb-3 font-semibold">Tiket terbaru</h2>
    <div class="divide-y rounded-xl bg-white ring-1 ring-slate-200">
        @forelse ($recent as $t)
            <a href="{{ route('tickets.show', $t) }}" class="flex items-center justify-between gap-3 px-4 py-3 hover:bg-slate-50">
                <div class="min-w-0"><div class="truncate font-medium">{{ $t->subject }}</div>
                    <div class="text-xs text-slate-500">{{ $t->code }} · {{ $t->user->name }} · {{ $t->created_at->diffForHumans() }}</div></div>
                <x-badge :status="$t->status" />
            </a>
        @empty
            <p class="p-6 text-center text-sm text-slate-500">Belum ada tiket. Buat tiket pertama Anda.</p>
        @endforelse
    </div>
</x-app-layout>
