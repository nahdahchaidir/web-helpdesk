<x-app-layout>
    <h1 class="mb-5 text-2xl font-bold">Kategori</h1>
    <form method="POST" action="{{ route('categories.store') }}" class="mb-5 flex gap-2">@csrf
        <input name="name" placeholder="Nama kategori baru" class="flex-1 rounded-lg border-slate-300 text-sm">
        <button class="rounded-lg bg-teal-700 px-5 text-sm font-semibold text-white hover:bg-teal-800">Tambah</button>
    </form>
    @error('name')<p class="-mt-3 mb-4 text-xs text-red-600">{{ $message }}</p>@enderror
    <div class="divide-y rounded-xl bg-white ring-1 ring-slate-200">
        @foreach ($categories as $c)
            <div class="flex flex-wrap items-center gap-2 p-3">
                <form method="POST" action="{{ route('categories.update', $c) }}" class="flex flex-1 gap-2">@csrf @method('PUT')
                    <input name="name" value="{{ $c->name }}" class="min-w-0 flex-1 rounded-lg border-slate-300 text-sm">
                    <button class="rounded-lg border px-3 text-sm hover:bg-slate-50">Simpan</button>
                </form>
                <span class="text-xs text-slate-500">{{ $c->tickets_count }} tiket</span>
                <form method="POST" action="{{ route('categories.destroy', $c) }}" onsubmit="return confirm('Hapus kategori ini?')">@csrf @method('DELETE')
                    <button class="px-2 text-sm text-red-600">Hapus</button></form>
            </div>
        @endforeach
    </div>
</x-app-layout>
