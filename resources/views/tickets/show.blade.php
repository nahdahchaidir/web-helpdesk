@php
    $staff = auth()->user()->role === 'petugas';
    $canModify = $ticket->canBeModifiedBy(auth()->user());
@endphp
<x-app-layout>

    {{-- Breadcrumb --}}
    <div class="mb-6 flex items-center gap-2 text-sm text-slate-400">
        <a href="{{ route('tickets.index') }}" class="hover:text-teal-600 transition">Tiket</a>
        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        <span class="font-mono text-slate-500">{{ $ticket->code }}</span>
    </div>

    {{-- Ticket header --}}
    <div class="mb-6 flex flex-wrap items-start justify-between gap-3">
        <div class="min-w-0">
            <h1 class="text-2xl font-extrabold text-slate-900 leading-tight">{{ $ticket->subject }}</h1>
            <div class="mt-2 flex flex-wrap items-center gap-3 text-sm text-slate-500">
                {{-- Priority badge --}}
                <span class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1 text-xs font-semibold
                    {{ $ticket->priority === 'tinggi' ? 'bg-red-50 text-red-600 ring-1 ring-red-200' : ($ticket->priority === 'sedang' ? 'bg-amber-50 text-amber-600 ring-1 ring-amber-200' : 'bg-slate-100 text-slate-500 ring-1 ring-slate-200') }}">
                    @if($ticket->priority === 'tinggi')
                        <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    @endif
                    {{ ucfirst($ticket->priority) }}
                </span>
                <span class="flex items-center gap-1.5">
                    <svg class="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                    {{ $ticket->category->name }}
                </span>
                <span class="flex items-center gap-1.5">
                    <svg class="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    {{ $ticket->user->name }}
                </span>
                <span class="flex items-center gap-1.5">
                    <svg class="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ $ticket->created_at->translatedFormat('d M Y, H:i') }}
                </span>
            </div>
        </div>
        <x-badge :status="$ticket->status" />
    </div>

    {{-- Main card --}}
    <div class="mb-6 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80">
        <p class="whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $ticket->description }}</p>

        {{-- Actions --}}
        <div class="mt-6 flex flex-wrap items-center gap-2 border-t border-slate-100 pt-5">
            @if ($staff)
                <form method="POST" action="{{ route('tickets.update', $ticket) }}" class="flex items-center gap-2">
                    @csrf @method('PUT')
                    <input type="hidden" name="subject"     value="{{ $ticket->subject }}">
                    <input type="hidden" name="description" value="{{ $ticket->description }}">
                    <input type="hidden" name="category_id" value="{{ $ticket->category_id }}">
                    <input type="hidden" name="priority"    value="{{ $ticket->priority }}">
                    <select name="status_id" class="rounded-xl border-slate-200 text-sm focus:border-teal-500 focus:ring-teal-500/20">
                        @foreach ($statuses as $s)
                            <option value="{{ $s->id }}" @selected($ticket->status_id == $s->id)>{{ $s->name }}</option>
                        @endforeach
                    </select>
                    <button class="inline-flex items-center gap-1.5 rounded-xl bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700 transition">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        Ubah Status
                    </button>
                </form>
            @endif
            @if ($canModify)
                <a href="{{ route('tickets.edit', $ticket) }}"
                   class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50 hover:border-slate-300 transition">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Edit
                </a>
                <form method="POST" action="{{ route('tickets.destroy', $ticket) }}" onsubmit="return confirm('Hapus tiket ini?')">
                    @csrf @method('DELETE')
                    <button class="inline-flex items-center gap-1.5 rounded-xl px-4 py-2 text-sm font-semibold text-red-500 hover:bg-red-50 transition">
                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                        Hapus
                    </button>
                </form>
            @else
                <p class="text-sm text-slate-500">Tiket ini sudah ditangani petugas sehingga tidak dapat diubah atau dihapus. Tambahkan informasi lewat tanggapan di bawah.</p>
            @endif
        </div>
    </div>

    {{-- Replies section --}}
    <div class="mb-5 flex items-center justify-between">
        <h2 class="flex items-center gap-2 font-bold text-slate-800">
            <svg class="h-5 w-5 text-teal-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
            </svg>
            Tanggapan ({{ $ticket->replies->count() }})
        </h2>
    </div>

    {{-- Reply list --}}
    <div class="mb-5 space-y-3">
        @forelse ($ticket->replies as $r)
            @php $isStaff = $r->user->role === 'petugas'; @endphp
            <div class="rounded-2xl p-5 shadow-sm ring-1 {{ $isStaff ? 'bg-teal-50 ring-teal-200/80' : 'bg-white ring-slate-200/80' }}">
                <div class="mb-3 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <div class="flex h-8 w-8 items-center justify-center rounded-lg {{ $isStaff ? 'bg-teal-500 text-white' : 'bg-slate-200 text-slate-600' }} text-xs font-bold">
                            {{ strtoupper(substr($r->user->name, 0, 1)) }}
                        </div>
                        <div>
                            <span class="text-sm font-semibold text-slate-800">{{ $r->user->name }}</span>
                            @if ($isStaff)
                                <span class="ml-1.5 inline-flex items-center rounded-md bg-teal-100 px-1.5 py-0.5 text-[10px] font-semibold text-teal-700">Petugas</span>
                            @endif
                            <div class="text-xs text-slate-400">{{ $r->created_at->diffForHumans() }}</div>
                        </div>
                    </div>
                    @if ($staff)
                        <form method="POST" action="{{ route('replies.destroy', $r) }}" onsubmit="return confirm('Hapus tanggapan ini?')">
                            @csrf @method('DELETE')
                            <button class="rounded-lg p-1.5 text-slate-400 hover:bg-red-50 hover:text-red-500 transition">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </form>
                    @endif
                </div>
                <p class="whitespace-pre-line text-sm text-slate-700 leading-relaxed">{{ $r->body }}</p>
            </div>
        @empty
            <div class="rounded-2xl bg-white p-8 text-center shadow-sm ring-1 ring-slate-200/80">
                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-xl bg-slate-100 text-slate-400">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                </div>
                <p class="text-sm font-medium text-slate-600">Belum ada tanggapan</p>
                <p class="mt-0.5 text-xs text-slate-400">Jadilah yang pertama memberikan tanggapan</p>
            </div>
        @endforelse
    </div>

    {{-- Reply form --}}
    <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-200/80">
        <h3 class="mb-3 text-sm font-bold text-slate-700">Tulis Tanggapan</h3>
        <form method="POST" action="{{ route('replies.store', $ticket) }}">
            @csrf
            <textarea name="body" rows="4" placeholder="Tulis tanggapan Anda di sini…"
                      class="w-full rounded-xl border-slate-200 text-sm focus:border-teal-500 focus:ring-teal-500/20 transition resize-none">{{ old('body') }}</textarea>
            @error('body')
                <p class="mt-1.5 flex items-center gap-1 text-xs text-red-500">
                    <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    {{ $message }}
                </p>
            @enderror
            <div class="mt-3 flex justify-end">
                <button class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-teal-600 to-teal-500 px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-teal-200 transition hover:-translate-y-0.5 hover:shadow-teal-300">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
                    Kirim Tanggapan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
