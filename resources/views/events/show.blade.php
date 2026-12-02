@extends('layouts.app')
@section('title', $event->name)
@section('content')
<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-5">
        <img src="{{ $event->poster_url }}" class="w-full rounded-xl shadow max-h-96 object-cover">
        <div class="flex gap-2 text-xs">
            <span class="px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-600">{{ $event->category->name }}</span>
            <span class="px-2 py-0.5 rounded-full {{ $event->status_class }}">{{ $event->status_label }}</span>
            <span class="px-2 py-0.5 rounded-full bg-slate-100">{{ $event->event_code }}</span>
        </div>
        <h1 class="text-3xl font-bold">{{ $event->name }}</h1>
        <p class="whitespace-pre-line text-slate-600">{{ $event->description }}</p>

        <section class="bg-white rounded-xl shadow p-5">
            <h2 class="font-semibold mb-3">Ulasan @if($event->reviews->count())<span class="text-amber-500">★ {{ $avgRating }}</span> <span class="text-sm text-slate-400">({{ $event->reviews->count() }})</span>@endif</h2>
            @foreach($event->reviews as $rv)
                <div class="border-t py-2 text-sm"><b>{{ $rv->user->name }}</b> <span class="text-amber-500">{{ str_repeat('★', $rv->rating) }}</span><p>{{ $rv->comment }}</p></div>
            @endforeach
            @if($canReview)
                <form method="POST" action="{{ route('reviews.store', $event) }}" class="border-t pt-3 mt-3 space-y-2">@csrf
                    <select name="rating" class="border rounded px-2 py-1">@for($i=5;$i>=1;$i--)<option value="{{ $i }}">{{ $i }} ★</option>@endfor</select>
                    <textarea name="comment" rows="2" placeholder="Tulis ulasan…" class="w-full border rounded-lg px-3 py-2"></textarea>
                    <button class="bg-indigo-600 text-white px-4 py-1.5 rounded-lg">Kirim ulasan</button>
                </form>
            @elseif($event->reviews->isEmpty())<p class="text-sm text-slate-400">Belum ada ulasan.</p>@endif
        </section>
    </div>

    <aside class="bg-white rounded-xl shadow p-5 h-fit space-y-3 text-sm">
        <p>📅 <b>Mulai:</b> {{ $event->start_at->translatedFormat('l, d F Y H:i') }}</p>
        <p>🏁 <b>Selesai:</b> {{ $event->end_at->translatedFormat('l, d F Y H:i') }}</p>
        <p>📍 <b>{{ $event->location }}</b><br><span class="text-slate-500">{{ $event->address }}</span></p>
        @if($event->canRegister())
            @auth
                <form method="POST" action="{{ route('tickets.store', $event) }}" class="space-y-2">@csrf
                    <input type="number" name="quantity" min="1" value="1" class="w-full border rounded-lg px-3 py-2">
                    <button class="w-full bg-indigo-600 text-white rounded-lg py-2.5 font-medium">Daftar / Ambil Tiket</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="block text-center bg-indigo-600 text-white rounded-lg py-2.5">Masuk untuk mendaftar</a>
            @endauth
        @else
            <p class="p-2 rounded-lg bg-slate-100 text-center text-slate-500">Pendaftaran tidak tersedia</p>
        @endif

        @if($myTickets->count())
            <div class="border-t pt-3"><b>Tiket Anda:</b>
                @foreach($myTickets as $t)<a href="{{ route('tickets.show', $t) }}" class="block text-indigo-600 hover:underline">{{ $t->ticket_code }} ({{ $t->status_label }})</a>@endforeach
            </div>
        @endif
    </aside>
</div>
@endsection
