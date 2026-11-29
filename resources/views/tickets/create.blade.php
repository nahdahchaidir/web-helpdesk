<x-app-layout>
    <h1 class="mb-5 text-2xl font-bold">Buat tiket</h1>
    <form method="POST" action="{{ route('tickets.store') }}">@csrf
        @include('tickets._form', ['ticket' => new \App\Models\Ticket])
    </form>
</x-app-layout>
