<!DOCTYPE html>
<html><body style="font-family:Arial,sans-serif;background:#f1f5f9;padding:24px;margin:0">
<div style="max-width:520px;margin:auto;background:#fff;border-radius:12px;overflow:hidden">
    <div style="background:#4f46e5;color:#fff;padding:18px 24px"><h2 style="margin:0">{{ $heading }}</h2></div>
    <div style="padding:24px;color:#334155;line-height:1.6">
        @foreach($lines as $line)<p style="margin:0 0 8px">{{ $line }}</p>@endforeach
        @if($ticket)
            <p>QR Code tiket Anda:</p>
            @if($png = $ticket->qrPng())
                <p style="text-align:center"><img src="{{ $message->embedData($png, 'qr-'.$ticket->ticket_code.'.png', 'image/png') }}" width="220" alt="QR Code"></p>
            @else
                <p>QR Code tersedia pada lampiran PDF di email ini.</p>
            @endif
            <p style="text-align:center;font-family:monospace;font-size:18px"><b>{{ $ticket->ticket_code }}</b></p>
            <p style="text-align:center"><a href="{{ route('tickets.show', $ticket) }}" style="background:#4f46e5;color:#fff;padding:10px 18px;border-radius:8px;text-decoration:none">Buka Tiket Digital</a></p>
        @endif
        <p style="color:#94a3b8;font-size:12px;margin-top:24px">EventHub – Event Management dengan QR Check-in</p>
    </div>
</div>
</body></html>
