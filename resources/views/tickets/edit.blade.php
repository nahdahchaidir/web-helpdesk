<x-app-layout>
    <h1 class="mb-5 text-2xl font-bold">Ubah tiket {{ $ticket->code }}</h1>
    <form method="POST" action="{{ route('tickets.update', $ticket) }}">@csrf @method('PUT')
        @include('tickets._form')
    </form>
</x-app-layout>
