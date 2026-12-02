@extends('layouts.app')
@section('title', 'Kalender Event')
@section('content')
<div class="flex items-center justify-between mb-4">
    <a href="{{ route('calendar', ['month' => $month->copy()->subMonth()->format('Y-m')]) }}" class="px-3 py-1 bg-white rounded shadow">‹</a>
    <h1 class="text-xl font-bold">{{ $month->translatedFormat('F Y') }}</h1>
    <a href="{{ route('calendar', ['month' => $month->copy()->addMonth()->format('Y-m')]) }}" class="px-3 py-1 bg-white rounded shadow">›</a>
</div>
<div class="grid grid-cols-7 gap-1 text-center text-xs font-semibold text-slate-500 mb-1">
    @foreach(['Sen','Sel','Rab','Kam','Jum','Sab','Min'] as $d)<div>{{ $d }}</div>@endforeach
</div>
<div class="grid grid-cols-7 gap-1">
    @for($i = 0; $i < $offset; $i++)<div></div>@endfor
    @for($d = 1; $d <= $month->daysInMonth; $d++)
        <div class="bg-white rounded-lg min-h-24 p-1.5 text-xs shadow-sm {{ $month->copy()->day($d)->isToday() ? 'ring-2 ring-indigo-400' : '' }}">
            <div class="font-semibold text-slate-400">{{ $d }}</div>
            @foreach($events[$d] ?? [] as $e)
                <a href="{{ route('events.show', $e) }}" class="block mt-1 truncate px-1 py-0.5 rounded bg-indigo-100 text-indigo-700 hover:bg-indigo-200" title="{{ $e->name }}">
                    {{ $e->start_at->format('H:i') }} {{ $e->name }}</a>
            @endforeach
        </div>
    @endfor
</div>
@endsection
