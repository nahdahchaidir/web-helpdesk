@php $v = fn ($k) => old($k, $ticket->{$k} ?? ''); @endphp
<div class="space-y-4 rounded-xl bg-white p-6 ring-1 ring-slate-200">
    <div>
        <label class="mb-1 block text-sm font-medium">Judul</label>
        <input name="subject" value="{{ $v('subject') }}" class="w-full rounded-lg border-slate-300 text-sm">
        @error('subject')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="mb-1 block text-sm font-medium">Kategori</label>
            <select name="category_id" class="w-full rounded-lg border-slate-300 text-sm"><option value="">Pilih kategori</option>
                @foreach ($categories as $c)<option value="{{ $c->id }}" @selected($v('category_id') == $c->id)>{{ $c->name }}</option>@endforeach</select>
            @error('category_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="mb-1 block text-sm font-medium">Prioritas</label>
            <select name="priority" class="w-full rounded-lg border-slate-300 text-sm">
                @foreach (['rendah', 'sedang', 'tinggi'] as $p)<option value="{{ $p }}" @selected(($v('priority') ?: 'sedang') == $p)>{{ ucfirst($p) }}</option>@endforeach</select>
            @error('priority')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Deskripsi masalah</label>
        <textarea name="description" rows="5" class="w-full rounded-lg border-slate-300 text-sm">{{ $v('description') }}</textarea>
        @error('description')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
    </div>
    <div class="flex gap-2">
        <button class="rounded-lg bg-teal-700 px-5 py-2 text-sm font-semibold text-white hover:bg-teal-800">{{ $ticket->exists ? 'Simpan perubahan' : 'Kirim tiket' }}</button>
        <a href="{{ route('tickets.index') }}" class="rounded-lg px-5 py-2 text-sm text-slate-600 hover:bg-slate-100">Batal</a>
    </div>
</div>
