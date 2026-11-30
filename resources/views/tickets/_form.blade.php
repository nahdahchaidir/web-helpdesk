@php $v = fn ($k) => old($k, $ticket->{$k} ?? ''); @endphp
<div class="space-y-5 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200/80">
    {{-- Judul --}}
    <div>
        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-slate-500">Judul Tiket</label>
        <input name="subject" value="{{ $v('subject') }}" placeholder="Deskripsikan masalah secara singkat…"
               class="w-full rounded-xl border-slate-200 text-sm focus:border-teal-500 focus:ring-teal-500/20 transition">
        @error('subject')
            <p class="mt-1.5 flex items-center gap-1 text-xs text-red-500">
                <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                {{ $message }}
            </p>
        @enderror
    </div>

    {{-- Kategori & Prioritas --}}
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-slate-500">Kategori</label>
            <select name="category_id" class="w-full rounded-xl border-slate-200 text-sm focus:border-teal-500 focus:ring-teal-500/20 transition">
                <option value="">Pilih kategori…</option>
                @foreach ($categories as $c)
                    <option value="{{ $c->id }}" @selected($v('category_id') == $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
            @error('category_id')
                <p class="mt-1.5 flex items-center gap-1 text-xs text-red-500">
                    <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    {{ $message }}
                </p>
            @enderror
        </div>
        <div>
            <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-slate-500">Prioritas</label>
            <div class="grid grid-cols-3 gap-2">
                @foreach (['rendah' => ['🟢', 'bg-slate-50 border-slate-200 text-slate-600', 'bg-slate-100 border-slate-400 text-slate-800'], 'sedang' => ['🟡', 'bg-amber-50 border-amber-200 text-amber-600', 'bg-amber-100 border-amber-500 text-amber-800'], 'tinggi' => ['🔴', 'bg-red-50 border-red-200 text-red-500', 'bg-red-100 border-red-500 text-red-700']] as $p => [$emoji, $normal, $selected])
                    @php $isSelected = ($v('priority') ?: 'sedang') == $p; @endphp
                    <label class="relative cursor-pointer">
                        <input type="radio" name="priority" value="{{ $p }}" class="peer sr-only" @if($isSelected) checked @endif>
                        <div class="flex items-center justify-center gap-1.5 rounded-xl border-2 px-2 py-2.5 text-xs font-semibold transition
                                    peer-checked:{{ $selected }} {{ $normal }}
                                    peer-checked:ring-2 peer-checked:ring-offset-1
                                    {{ $p === 'rendah' ? 'peer-checked:ring-slate-400' : ($p === 'sedang' ? 'peer-checked:ring-amber-400' : 'peer-checked:ring-red-400') }}
                                    hover:{{ $selected }}">
                            <span>{{ $emoji }}</span>
                            {{ ucfirst($p) }}
                        </div>
                    </label>
                @endforeach
            </div>
            @error('priority')
                <p class="mt-1.5 flex items-center gap-1 text-xs text-red-500">
                    <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                    {{ $message }}
                </p>
            @enderror
        </div>
    </div>

    {{-- Deskripsi --}}
    <div>
        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-widest text-slate-500">Deskripsi Masalah</label>
        <textarea name="description" rows="6" placeholder="Jelaskan masalah Anda secara detail. Sertakan langkah-langkah yang sudah dicoba, pesan error, dan informasi lainnya yang relevan…"
                  class="w-full rounded-xl border-slate-200 text-sm focus:border-teal-500 focus:ring-teal-500/20 transition resize-none">{{ $v('description') }}</textarea>
        @error('description')
            <p class="mt-1.5 flex items-center gap-1 text-xs text-red-500">
                <svg class="h-3.5 w-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                {{ $message }}
            </p>
        @enderror
    </div>

    {{-- Actions --}}
    <div class="flex items-center gap-3 border-t border-slate-100 pt-4">
        <button class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-teal-600 to-teal-500 px-6 py-2.5 text-sm font-semibold text-white shadow-md shadow-teal-200 transition hover:-translate-y-0.5 hover:shadow-teal-300">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                @if ($ticket->exists)
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                @else
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                @endif
            </svg>
            {{ $ticket->exists ? 'Simpan Perubahan' : 'Kirim Tiket' }}
        </button>
        <a href="{{ route('tickets.index') }}"
           class="inline-flex items-center gap-1.5 rounded-xl px-5 py-2.5 text-sm font-semibold text-slate-500 hover:bg-slate-100 transition">
            Batal
        </a>
    </div>
</div>
