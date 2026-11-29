<?php
namespace App\Http\Controllers;
use App\Models\{Reply, Ticket};
use Illuminate\Http\Request;

class ReplyController extends Controller
{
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
