@php $staff = auth()->user()->role === 'petugas'; @endphp
<x-app-layout>
    <div class="mb-5 flex flex-wrap items-start justify-between gap-3">
        <div><div class="text-xs text-slate-500">{{ $ticket->code }}</div><h1 class="text-2xl font-bold">{{ $ticket->subject }}</h1></div>
        <x-badge :status="$ticket->status" />
    </div>
    <div class="mb-6 rounded-xl bg-white p-6 ring-1 ring-slate-200">
        <p class="whitespace-pre-line text-sm leading-relaxed">{{ $ticket->description }}</p>
        <div class="mt-4 text-xs text-slate-500">{{ $ticket->user->name }} · {{ $ticket->category->name }} · prioritas {{ $ticket->priority }} · {{ $ticket->created_at->format('d M Y H:i') }}</div>
        <div class="mt-4 flex flex-wrap items-center gap-2 border-t pt-4">
            @if ($staff)
                <form method="POST" action="{{ route('tickets.update', $ticket) }}" class="flex gap-2">@csrf @method('PUT')
                    <input type="hidden" name="subject" value="{{ $ticket->subject }}"><input type="hidden" name="description" value="{{ $ticket->description }}">
                    <input type="hidden" name="category_id" value="{{ $ticket->category_id }}"><input type="hidden" name="priority" value="{{ $ticket->priority }}">
                    <select name="status_id" class="rounded-lg border-slate-300 text-sm">@foreach ($statuses as $s)<option value="{{ $s->id }}" @selected($ticket->status_id == $s->id)>{{ $s->name }}</option>@endforeach</select>
                    <button class="rounded-lg bg-slate-800 px-4 py-1.5 text-sm font-medium text-white">Ubah status</button>
                </form>
            @endif
            <a href="{{ route('tickets.edit', $ticket) }}" class="rounded-lg border px-4 py-1.5 text-sm hover:bg-slate-50">Ubah</a>
            <form method="POST" action="{{ route('tickets.destroy', $ticket) }}" onsubmit="return confirm('Hapus tiket ini?')">@csrf @method('DELETE')
                <button class="rounded-lg px-4 py-1.5 text-sm text-red-600 hover:bg-red-50">Hapus</button></form>
        </div>
    </div>

    <h2 class="mb-3 font-semibold">Tanggapan</h2>
    <div class="mb-4 space-y-3">
        @forelse ($ticket->replies as $r)
            <div class="rounded-xl p-4 ring-1 {{ $r->user->role === 'petugas' ? 'bg-teal-50 ring-teal-200' : 'bg-white ring-slate-200' }}">
                <div class="mb-1 flex justify-between text-xs text-slate-500">
                    <span class="font-medium text-slate-700">{{ $r->user->name }}{{ $r->user->role === 'petugas' ? ' (Petugas)' : '' }} · {{ $r->created_at->diffForHumans() }}</span>
                    @if ($staff)<form method="POST" action="{{ route('replies.destroy', $r) }}" onsubmit="return confirm('Hapus tanggapan ini?')">@csrf @method('DELETE')<button class="text-red-600">Hapus</button></form>@endif
                </div>
                <p class="whitespace-pre-line text-sm">{{ $r->body }}</p>
            </div>
        @empty
            <p class="text-sm text-slate-500">Belum ada tanggapan.</p>
        @endforelse
    </div>
    <form method="POST" action="{{ route('replies.store', $ticket) }}" class="rounded-xl bg-white p-4 ring-1 ring-slate-200">@csrf
        <textarea name="body" rows="3" placeholder="Tulis tanggapan" class="w-full rounded-lg border-slate-300 text-sm">{{ old('body') }}</textarea>
        @error('body')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        <button class="mt-2 rounded-lg bg-teal-700 px-5 py-2 text-sm font-semibold text-white hover:bg-teal-800">Kirim tanggapan</button>
    </form>
</x-app-layout>
