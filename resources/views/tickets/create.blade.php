<x-app-layout>
    <div class="mb-6">
        <div class="text-xs font-semibold uppercase tracking-widest text-teal-600 mb-1">Tiket Baru</div>
        <h1 class="text-3xl font-extrabold text-slate-900">Buat Tiket</h1>
        <p class="mt-1 text-sm text-slate-500">Isi detail masalah yang ingin Anda laporkan</p>
    </div>
    <form method="POST" action="{{ route('tickets.store') }}">@csrf
        @include('tickets._form', ['ticket' => new \App\Models\Ticket])
    </form>
</x-app-layout>
