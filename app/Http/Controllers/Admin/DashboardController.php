<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $r)
    {
        $events = Event::managedBy($r->user())->withStats()->with('category')->get();
        $registered = $events->sum('registered_count');
        $attended = $events->sum('attended_count');

        return view('admin.dashboard', [
            'stats' => [
                'events' => $events->count(),
                'registered' => $registered,
                'attended' => $attended,
                'rate' => $registered > 0 ? round($attended / $registered * 100, 1) : 0,
            ],
            'upcoming' => $events->filter(fn ($e) => $e->start_at->isFuture() && $e->status === 'published')->sortBy('start_at')->take(5),
        ]);
    }
}
