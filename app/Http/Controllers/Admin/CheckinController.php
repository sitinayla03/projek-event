<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\AuthorizesEvent;
use App\Http\Controllers\Controller;
use App\Models\{ActivityLog, Event, Ticket};
use Illuminate\Http\Request;

class CheckinController extends Controller
{
    use AuthorizesEvent;

    public function index(Event $event)
    {
        $this->authorizeEvent($event);
        return view('admin.checkin', ['event' => $event]);
    }

    public function scan(Request $r, Event $event)
    {
        $this->authorizeEvent($event);
        $data = $r->validate(['code' => 'required|string|max:100', 'mode' => 'required|in:checkin,checkout']);

        $result = $this->process($event, trim($data['code']), $data['mode']);
        $result['registered'] = $event->registered_count;
        $result['attended'] = $event->attended_count;
        return response()->json($result);
    }

    private function process(Event $event, string $payload, string $mode): array
    {
        if (! in_array($event->status, ['published', 'ongoing'], true)) {
            return $this->fail('Event tidak sedang aktif (status: '.$event->status_label.').');
        }

        // Format QR: KODE|TANDA_TANGAN. Input manual (tanpa "|") dipercaya karena dilakukan petugas.
        [$code, $sig] = array_pad(explode('|', $payload, 2), 2, null);
        if ($sig !== null && ! hash_equals(Ticket::sign($code), $sig)) return $this->fail('QR Code tidak valid / palsu.');

        $ticket = Ticket::with('user')->where('ticket_code', $code)->first();
        if (! $ticket) return $this->fail('Tiket tidak ditemukan.');
        if ($ticket->event_id !== $event->id) return $this->fail('Tiket ini untuk event lain.');
        if ($ticket->status === 'cancelled') return $this->fail('Tiket sudah dibatalkan.');

        $who = "{$ticket->user->name} ({$ticket->ticket_code})";

        if ($mode === 'checkin') {
            if ($ticket->checked_in_at) {
                return $this->fail("Tiket sudah dipakai check-in pada {$ticket->checked_in_at->format('H:i:s')}.", $who);
            }
            $ticket->update(['status' => 'used', 'checked_in_at' => now()]);
            ActivityLog::record('checkin', "Check-in {$ticket->ticket_code} - {$event->name}");
            return ['ok' => true, 'message' => 'Check-in berhasil ✔', 'who' => $who];
        }

        if (! $ticket->checked_in_at) return $this->fail('Peserta belum check-in.', $who);
        if ($ticket->checked_out_at) return $this->fail("Sudah check-out pada {$ticket->checked_out_at->format('H:i:s')}.", $who);
        $ticket->update(['checked_out_at' => now()]);
        ActivityLog::record('checkout', "Check-out {$ticket->ticket_code} - {$event->name}");
        return ['ok' => true, 'message' => 'Check-out berhasil ✔', 'who' => $who];
    }

    private function fail(string $msg, ?string $who = null): array
    {
        return ['ok' => false, 'message' => $msg, 'who' => $who];
    }
}
