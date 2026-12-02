<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Ticket;
use App\Services\EventMailer;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TicketController extends Controller
{
    public function index(Request $r)
    {
        $tickets = $r->user()->tickets()->with('event')->latest()->paginate(10);

        return view('tickets.index', compact('tickets'));
    }

    public function show(Ticket $ticket, Request $r)
    {
        abort_unless($ticket->user_id === $r->user()->id || $r->user()->isStaff(), 403);
        $ticket->load('event', 'user');

        return view('tickets.show', compact('ticket'));
    }

    public function qr(Ticket $ticket, Request $r): Response|StreamedResponse
    {
        abort_unless($ticket->user_id === $r->user()->id || $r->user()->isStaff(), 403);

        $filename = "qr-{$ticket->ticket_code}.svg";
        $svg = $ticket->qrSvg(600);

        if ($r->boolean('download')) {
            return response()->streamDownload(function () use ($svg): void {
                echo $svg;
            }, $filename, ['Content-Type' => 'image/svg+xml']);
        }

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml',
            'Cache-Control' => 'private, max-age=3600',
        ]);
    }

    public function store(Request $r, Event $event)
    {
        $qty = $r->validate(['quantity' => 'required|integer|min:1'])['quantity'];
        $user = $r->user();

        $tickets = DB::transaction(function () use ($event, $qty, $user) {
            if (! $event->canRegister()) {
                throw ValidationException::withMessages(['quantity' => 'Pendaftaran tidak tersedia.']);
            }

            $created = collect();
            for ($i = 0; $i < $qty; $i++) {
                $created->push(Ticket::create(['event_id' => $event->id, 'user_id' => $user->id]));
            }

            return $created;
        }, 3);

        // Kirim email setelah respons dikirim agar SMTP yang lambat tidak membuat request timeout.
        $fresh = $event->fresh();
        dispatch(function () use ($fresh, $user, $tickets) {
            @set_time_limit(0);
            EventMailer::registered($fresh, $user, $tickets);
        })->afterResponse();

        return redirect()->route('tickets.index')->with('success', "Pendaftaran berhasil! {$tickets->count()} tiket dikirim ke email Anda.");
    }

    public function cancel(Ticket $ticket, Request $r)
    {
        abort_unless($ticket->user_id === $r->user()->id, 403);

        if ($ticket->status !== 'active') {
            return back()->with('error', 'Hanya tiket aktif yang bisa dibatalkan.');
        }

        $event = $ticket->event;
        $user = $r->user();
        $ticket->update(['status' => 'cancelled']);

        dispatch(function () use ($event, $user, $ticket) {
            @set_time_limit(0);
            EventMailer::ticketCancelled($event, $user, $ticket);
        })->afterResponse();

        return back()->with('success', 'Tiket dibatalkan. Konfirmasi dikirim ke email Anda.');
    }
}
