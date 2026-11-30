<x-app-layout>
    <div class="mb-6 flex items-center gap-2 text-sm text-slate-400">
        <a href="{{ route('tickets.index') }}" class="hover:text-teal-600 transition">Tiket</a>
        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        <a href="{{ route('tickets.show', $ticket) }}" class="font-mono hover:text-teal-600 transition">{{ $ticket->code }}</a>
        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
        <span class="text-slate-600">Edit</span>
    </div>
    <div class="mb-6">
        <div class="text-xs font-semibold uppercase tracking-widest text-teal-600 mb-1">Edit</div>
        <h1 class="text-3xl font-extrabold text-slate-900">Ubah Tiket</h1>
    </div>
    <form method="POST" action="{{ route('tickets.update', $ticket) }}">@csrf @method('PUT')
        @include('tickets._form')
    </form>
</x-app-layout>
