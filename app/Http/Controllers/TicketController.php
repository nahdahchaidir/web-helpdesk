<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Status;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    private function staff(): bool
    {
        return auth()->user()->role === 'petugas';
    }

    private function guard(Ticket $t): void
    {
        abort_unless($this->staff() || $t->user_id === auth()->id(), 403);
    }

    private function guardModify(Ticket $t): void
    {
        $this->guard($t);
        abort_unless($t->canBeModifiedBy(auth()->user()), 403, 'Tiket yang sudah ditangani petugas tidak dapat diubah atau dihapus.');
    }

    /**
     * Karakter % dan _ dari kotak pencarian diperlakukan sebagai teks biasa, bukan wildcard SQL.
     */
    private function like(string $term): string
    {
        return '%'.str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term).'%';
    }

    private function rules(): array
    {
        return [
            'subject' => 'required|string|max:120',
            'description' => 'required|string|min:10',
            'category_id' => 'required|exists:categories,id',
            'priority' => 'required|in:rendah,sedang,tinggi',
        ];
    }

    public function index(Request $r)
    {
        $filters = $r->validate([
            'q' => 'nullable|string|max:120',
            'status' => 'nullable|integer|exists:statuses,id',
            'category' => 'nullable|integer|exists:categories,id',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
        ]);
        $staff = $this->staff();

        $tickets = Ticket::with(['status', 'category', 'user'])
            ->when(! $staff, fn ($q) => $q->where('user_id', auth()->id()))
            ->when($filters['q'] ?? null, fn ($q, $term) => $q->where(fn ($search) => $search
                ->whereRaw("subject like ? escape '\\'", [$this->like($term)])
                ->orWhereRaw("code like ? escape '\\'", [$this->like($term)])
                ->when($staff, fn ($search) => $search->orWhereHas('user', fn ($user) => $user->whereRaw("name like ? escape '\\'", [$this->like($term)])))))
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('status_id', $status))
            ->when($filters['category'] ?? null, fn ($q, $category) => $q->where('category_id', $category))
            ->when($staff && isset($filters['date_from']), fn ($q) => $q->whereDate('created_at', '>=', $filters['date_from']))
            ->when($staff && isset($filters['date_to']), fn ($q) => $q->whereDate('created_at', '<=', $filters['date_to']))
            ->latest()->paginate(10)->withQueryString();

        return view('tickets.index', ['tickets' => $tickets, 'statuses' => Status::all(), 'categories' => Category::all()]);
    }

    public function create()
    {
        return view('tickets.create', ['categories' => Category::all()]);
    }

    public function store(Request $r)
    {
        $data = $r->validate($this->rules());
        $ticket = Ticket::create($data + [
            'user_id' => auth()->id(),
            'status_id' => Status::where('name', 'Baru')->value('id'),
            'code' => Ticket::generateCode(),
        ]);

        return redirect()->route('tickets.show', $ticket)->with('ok', 'Tiket berhasil dikirim.');
    }

    public function show(Ticket $ticket)
    {
        $this->guard($ticket);

        return view('tickets.show', [
            'ticket' => $ticket->load(['user', 'category', 'status', 'replies.user']),
            'statuses' => Status::all(),
        ]);
    }

    public function edit(Ticket $ticket)
    {
        $this->guardModify($ticket);

        return view('tickets.edit', ['ticket' => $ticket, 'categories' => Category::all()]);
    }

    public function update(Request $r, Ticket $ticket)
    {
        $this->guardModify($ticket);
        $rules = $this->rules();
        if ($this->staff()) {
            $rules['status_id'] = 'sometimes|exists:statuses,id';
        }
        $ticket->update($r->validate($rules));

        return redirect()->route('tickets.show', $ticket)->with('ok', 'Tiket diperbarui.');
    }

    public function destroy(Ticket $ticket)
    {
        $this->guardModify($ticket);
        $ticket->delete();

        return redirect()->route('tickets.index')->with('ok', 'Tiket dihapus.');
    }
}
