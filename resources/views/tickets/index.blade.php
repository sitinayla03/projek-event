@extends('layouts.app')
@section('title', 'Tiket Saya')
@section('content')
<h1 class="text-2xl font-bold mb-4">Riwayat Pendaftaran</h1>
<div class="space-y-3">
@forelse($tickets as $t)
    <div class="bg-white rounded-xl shadow p-4 flex flex-wrap items-center gap-3">
        <a href="{{ route('tickets.qr', $t) }}" target="_blank" rel="noopener" title="Buka QR tiket {{ $t->ticket_code }}"
           class="shrink-0 rounded-lg border p-1 hover:border-indigo-400 {{ $t->status === 'cancelled' ? 'opacity-30' : '' }}">
            <img src="{{ route('tickets.qr', $t) }}" alt="QR Code {{ $t->ticket_code }}" class="w-20 h-20">
        </a>
        <div class="flex-1 min-w-48">
            <a href="{{ route('events.show', $t->event) }}" class="font-semibold hover:text-indigo-600">{{ $t->event->name }}</a>
            <p class="text-sm text-slate-500">{{ $t->event->start_at->translatedFormat('d M Y H:i') }} · {{ $t->event->location }}</p>
            <p class="text-xs text-slate-400">{{ $t->ticket_code }}</p>
        </div>
        <span class="text-xs px-2 py-1 rounded-full {{ $t->status_class }}">{{ $t->status_label }}</span>
        <a href="{{ route('tickets.show', $t) }}" class="text-sm bg-indigo-600 text-white px-3 py-1.5 rounded-lg">Lihat Tiket</a>
        @if($t->status === 'active')
            <form method="POST" action="{{ route('tickets.cancel', $t) }}" onsubmit="return confirm('Batalkan tiket ini?')">@csrf
                <button class="text-sm text-red-600 hover:underline">Batalkan</button></form>
        @endif
    </div>
@empty <p class="text-slate-500">Anda belum punya tiket. <a class="text-indigo-600" href="{{ route('events.index') }}">Cari event</a></p>
@endforelse
</div>
<div class="mt-4">{{ $tickets->links() }}</div>
@endsection
