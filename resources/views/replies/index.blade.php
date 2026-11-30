<x-app-layout>
    <div class="mb-6">
        <div class="mb-1 text-xs font-semibold uppercase tracking-widest text-teal-600">Bantuan</div>
        <h1 class="text-3xl font-extrabold text-slate-900">Tanggapan</h1>
        <p class="mt-1 text-sm text-slate-500">Tiket baru dan balasan pelapor yang perlu ditindaklanjuti.</p>
    </div>

    <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200/80">
        <div class="divide-y divide-slate-100">
            @forelse ($tickets as $ticket)
                <a href="{{ route('tickets.show', $ticket) }}" class="group block px-5 py-4 transition hover:bg-slate-50 sm:px-6">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono text-xs text-slate-400">{{ $ticket->code }}</span>
                                <span class="text-slate-300">·</span>
                                <span class="text-xs text-slate-500">{{ $ticket->category->name }}</span>
                            </div>
                            <h2 class="mt-1 truncate font-semibold text-slate-800 group-hover:text-teal-700">{{ $ticket->subject }}</h2>
                            <p class="mt-1 text-xs text-slate-500">Pelapor: {{ $ticket->user->name }}</p>
                        </div>
                        <x-badge :status="$ticket->status" />
                    </div>

                    <div class="mt-3 flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-3">
                        @if ($ticket->latestReply)
                            <p class="min-w-0 truncate text-sm text-slate-600">{{ $ticket->latestReply->body }}</p>
                            <span class="flex-shrink-0 text-xs text-slate-400">{{ $ticket->latestReply->created_at->diffForHumans() }}</span>
                        @else
                            <p class="text-sm text-slate-400">Belum ada tanggapan pada tiket ini.</p>
                        @endif
                    </div>
                </a>
            @empty
                <div class="px-6 py-14 text-center">
                    <p class="font-semibold text-slate-700">Tidak ada tiket yang menunggu tanggapan</p>
                    <p class="mt-1 text-sm text-slate-400">Tiket baru dan balasan pelapor akan muncul di sini.</p>
                </div>
            @endforelse
        </div>
    </div>

    <div class="mt-5">{{ $tickets->links() }}</div>
</x-app-layout>
