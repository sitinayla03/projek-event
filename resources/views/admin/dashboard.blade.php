@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<h1 class="text-2xl font-bold mb-4">Dashboard</h1>
<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
    @foreach([
        ['Total Event', $stats['events'], 'text-indigo-600'],
        ['Peserta Terdaftar', number_format($stats['registered']), 'text-emerald-600'],
        ['Peserta Hadir', number_format($stats['attended']), 'text-blue-600'],
        ['Kehadiran', $stats['rate'].'%', 'text-rose-600'],
    ] as [$label, $value, $color])
        <div class="bg-white rounded-xl shadow p-4"><p class="text-xs text-slate-500">{{ $label }}</p><p class="text-2xl font-bold {{ $color }}">{{ $value }}</p></div>
    @endforeach
</div>
<div class="bg-white rounded-xl shadow p-5">
    <h2 class="font-semibold mb-3">Event Mendatang</h2>
    <table class="w-full text-sm">
        <thead class="text-left text-slate-500"><tr><th class="py-2">Event</th><th>Tanggal</th><th>Terdaftar</th><th></th></tr></thead>
        @forelse($upcoming as $e)
            <tr class="border-t">
                <td class="py-2"><b>{{ $e->name }}</b><br><span class="text-xs text-slate-400">{{ $e->event_code }}</span></td>
                <td>{{ $e->start_at->translatedFormat('d M Y H:i') }}</td>
                <td>{{ $e->registered_count }}</td>
                <td class="text-right"><a class="text-indigo-600" href="{{ route('admin.checkin', $e) }}">Check-in</a></td>
            </tr>
        @empty <tr><td colspan="4" class="py-4 text-center text-slate-400">Tidak ada event mendatang.</td></tr>
        @endforelse
    </table>
</div>
@endsection
