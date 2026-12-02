<?php

namespace App\Http\Controllers;

use App\Models\{Event, Review};
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $r, Event $event)
    {
        $data = $r->validate(['rating' => 'required|integer|between:1,5', 'comment' => 'nullable|string|max:1000']);
        $attended = $event->tickets()->where('user_id', $r->user()->id)->whereNotNull('checked_in_at')->exists();
        abort_unless($attended && $event->end_at->isPast(), 403, 'Hanya peserta yang hadir yang dapat memberi ulasan setelah event selesai.');

        Review::updateOrCreate(['event_id' => $event->id, 'user_id' => $r->user()->id], $data);
        return back()->with('success', 'Terima kasih atas ulasan Anda!');
    }
}
