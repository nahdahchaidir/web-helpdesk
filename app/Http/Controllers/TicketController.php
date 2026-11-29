<?php
namespace App\Http\Controllers;
use App\Models\{Category, Status, Ticket};
use Illuminate\Http\Request;

class TicketController extends Controller
{
    private function staff(): bool { return auth()->user()->role === 'petugas'; }
    private function guard(Ticket $t): void { abort_unless($this->staff() || $t->user_id === auth()->id(), 403); }

    private function rules(): array
    {
        return [
            'subject'     => 'required|string|max:120',
            'description' => 'required|string|min:10',
            'category_id' => 'required|exists:categories,id',
            'priority'    => 'required|in:rendah,sedang,tinggi',
        ];
    }

    public function index(Request $r)
    {
        $tickets = Ticket::with(['status', 'category', 'user'])
            ->when(! $this->staff(), fn ($q) => $q->where('user_id', auth()->id()))
            ->when($r->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('subject', 'like', "%$s%")->orWhere('code', 'like', "%$s%")))
            ->when($r->status, fn ($q, $s) => $q->where('status_id', $s))
            ->when($r->category, fn ($q, $c) => $q->where('category_id', $c))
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
            'user_id'   => auth()->id(),
            'status_id' => Status::where('name', 'Baru')->value('id'),
            'code'      => 'TKT-'.now()->format('ymd').'-'.strtoupper(str()->random(4)),
        ]);
        return redirect()->route('tickets.show', $ticket)->with('ok', 'Tiket berhasil dikirim.');
    }

    public function show(Ticket $ticket)
    {
        $this->guard($ticket);
        return view('tickets.show', [
            'ticket'   => $ticket->load(['user', 'category', 'status', 'replies.user']),
            'statuses' => Status::all(),
        ]);
    }

    public function edit(Ticket $ticket)
    {
        $this->guard($ticket);
        return view('tickets.edit', ['ticket' => $ticket, 'categories' => Category::all()]);
    }

    public function update(Request $r, Ticket $ticket)
    {
        $this->guard($ticket);
        $rules = $this->rules();
        if ($this->staff()) $rules['status_id'] = 'sometimes|exists:statuses,id';
        $ticket->update($r->validate($rules));
        return redirect()->route('tickets.show', $ticket)->with('ok', 'Tiket diperbarui.');
    }

    public function destroy(Ticket $ticket)
    {
        $this->guard($ticket);
        $ticket->delete();
        return redirect()->route('tickets.index')->with('ok', 'Tiket dihapus.');
    }
}
