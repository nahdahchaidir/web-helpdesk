<?php
namespace App\Http\Controllers;
use App\Models\{Status, Ticket};

class DashboardController extends Controller
{
    public function __invoke()
    {
        $base = fn () => Ticket::query()->when(
            auth()->user()->role !== 'petugas', fn ($q) => $q->where('user_id', auth()->id())
        );
        $statuses = Status::all()->map(function ($s) use ($base) {
            $s->total = $base()->where('status_id', $s->id)->count();
            return $s;
        });
        return view('dashboard', [
            'statuses' => $statuses,
            'total'    => $base()->count(),
            'recent'   => $base()->with(['status', 'category', 'user'])->latest()->take(6)->get(),
        ]);
    }
}
