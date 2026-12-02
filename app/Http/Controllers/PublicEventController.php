<?php

namespace App\Http\Controllers;

use App\Models\{Category, Event};
use Carbon\Carbon;
use Illuminate\Http\Request;

class PublicEventController extends Controller
{
    public function index(Request $r)
    {
        $events = Event::with('category')->withStats()
            ->whereIn('status', ['published', 'ongoing'])
            ->when($r->q, fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%$s%")->orWhere('location', 'like', "%$s%")->orWhere('event_code', 'like', "%$s%")))
            ->when($r->category, fn ($q, $c) => $q->where('category_id', $c))
            ->orderBy('start_at')->paginate(9)->withQueryString();

        return view('events.index', ['events' => $events, 'categories' => Category::orderBy('name')->get()]);
    }

    public function show(Event $event, Request $r)
    {
        abort_if($event->status === 'draft' && ! ($r->user()?->isStaff()), 404);
        $event->load('category', 'reviews.user');
        $user = $r->user();
        $myTickets = $user ? $event->tickets()->where('user_id', $user->id)->get() : collect();
        $canReview = $user && $myTickets->whereNotNull('checked_in_at')->isNotEmpty() && $event->end_at->isPast();

        return view('events.show', [
            'event' => $event, 'myTickets' => $myTickets, 'canReview' => $canReview,
            'avgRating' => round($event->reviews->avg('rating') ?? 0, 1),
        ]);
    }

    public function calendar(Request $r)
    {
        try { $month = Carbon::createFromFormat('Y-m-d', ($r->query('month') ?: now()->format('Y-m')).'-01')->startOfMonth(); }
        catch (\Throwable) { $month = now()->startOfMonth(); }

        $events = Event::whereIn('status', ['published', 'ongoing', 'finished'])
            ->whereBetween('start_at', [$month->copy()->startOfMonth(), $month->copy()->endOfMonth()])
            ->orderBy('start_at')->get()->groupBy(fn ($e) => $e->start_at->day);

        return view('events.calendar', [
            'month' => $month, 'events' => $events, 'offset' => $month->dayOfWeekIso - 1,
        ]);
    }
}
