<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1e293b; text-align: center; }
        .ticket { border: 2px solid #4f46e5; border-radius: 12px; margin: 32px auto; padding: 28px; width: 480px; }
        .event-code, .ticket-code { font-family: monospace; }
        .qr { margin: 20px auto; }
        .qr svg { height: 220px; width: 220px; }
        .muted { color: #64748b; font-size: 13px; }
    </style>
</head>
<body>
    <div class="ticket">
        <p class="event-code">{{ $ticket->event->event_code }}</p>
        <h1>{{ $ticket->event->name }}</h1>
        <p class="muted">{{ $ticket->event->start_at->translatedFormat('d F Y, H:i') }} · {{ $ticket->event->location }}</p>
        <div class="qr">{!! $ticket->qrSvg() !!}</div>
        <p class="ticket-code">{{ $ticket->ticket_code }}</p>
        <p>{{ $ticket->user->name }}</p>
        <p class="muted">{{ $ticket->user->email }}</p>
        <p class="muted">Tunjukkan QR Code ini saat check-in.</p>
    </div>
</body>
</html>
