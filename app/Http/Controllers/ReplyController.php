<?php

namespace App\Http\Controllers;

use App\Models\Reply;
use App\Models\Status;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReplyController extends Controller
{
    public function index(): View
    {
        $activeStatusIds = Status::query()
            ->whereIn('name', ['Baru', 'Diproses'])
            ->select('id');

        $tickets = Ticket::query()
            ->where(fn ($query) => $query
                ->where(fn ($active) => $active
                    ->whereIn('status_id', $activeStatusIds)
                    ->whereDoesntHave('latestReply'))
                ->orWhereHas('latestReply.user', fn ($user) => $user->where('role', 'pelapor')))
            ->with(['user', 'category', 'status', 'latestReply.user'])
            ->latest('updated_at')
            ->paginate(10);

        return view('replies.index', compact('tickets'));
    }

    public function store(Request $r, Ticket $ticket)
    {
        abort_unless(auth()->user()->role === 'petugas' || $ticket->user_id === auth()->id(), 403);
        $data = $r->validate(['body' => 'required|string|max:2000']);
        $ticket->replies()->create($data + ['user_id' => auth()->id()]);

        return back()->with('ok', 'Tanggapan terkirim.');
    }

    public function destroy(Reply $reply)
    {
        $reply->delete();

        return back()->with('ok', 'Tanggapan dihapus.');
    }
}
