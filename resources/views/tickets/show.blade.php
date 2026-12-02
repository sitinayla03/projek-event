@extends('layouts.app')
@section('title', 'Tiket '.$ticket->ticket_code)
@section('content')
<div class="max-w-sm mx-auto bg-white rounded-2xl shadow-lg overflow-hidden text-center">
    <div class="bg-indigo-600 text-white p-4"><p class="text-xs opacity-80">{{ $ticket->event->event_code }}</p><h1 class="font-bold text-lg">{{ $ticket->event->name }}</h1></div>
    <div class="p-6 space-y-3">
        <p class="text-xs text-slate-500">Tunjukkan QR Code ini ke panitia saat check-in</p>
        <div class="flex justify-center">
            <img src="{{ route('tickets.qr', $ticket) }}" alt="QR Code {{ $ticket->ticket_code }}"
                 class="w-56 h-56 {{ $ticket->status === 'cancelled' ? 'opacity-30' : '' }}">
        </div>
        <p class="font-mono font-bold tracking-wider">{{ $ticket->ticket_code }}</p>
        <span class="inline-block text-xs px-2 py-1 rounded-full {{ $ticket->status_class }}">{{ $ticket->status_label }}</span>
        <div class="text-sm text-slate-600 border-t pt-3 space-y-1">
            <p>{{ $ticket->user->name }}</p>
            <p>📅 {{ $ticket->event->start_at->translatedFormat('d F Y, H:i') }}</p>
            <p>📍 {{ $ticket->event->location }}</p>
            @if($ticket->checked_in_at)<p>✅ Check-in: {{ $ticket->checked_in_at->format('d/m H:i') }}</p>@endif
            @if($ticket->checked_out_at)<p>🚪 Check-out: {{ $ticket->checked_out_at->format('d/m H:i') }}</p>@endif
        </div>
        <div class="flex justify-center gap-4 text-sm">
            <a href="{{ route('tickets.qr', ['ticket' => $ticket, 'download' => 1]) }}" class="text-indigo-600 hover:underline">⬇ Unduh QR</a>
            <button onclick="window.print()" class="text-indigo-600 hover:underline">🖨 Cetak tiket</button>
        </div>
    </div>
</div>
@endsection
