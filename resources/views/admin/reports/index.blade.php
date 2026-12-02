@extends('layouts.app')
@section('title', 'Laporan')
@section('content')
<h1 class="text-2xl font-bold mb-4">Laporan Event</h1>
<div class="bg-white rounded-xl shadow overflow-x-auto"><table class="w-full text-sm">
    <thead class="bg-slate-50 text-left text-slate-500"><tr><th class="p-3">Event</th><th>Terdaftar</th><th>Hadir</th><th>Kehadiran</th><th></th></tr></thead>
    @foreach($events as $e)
        <tr class="border-t"><td class="p-3"><b>{{ $e->name }}</b><br><span class="text-xs text-slate-400">{{ $e->event_code }} · {{ $e->start_at->format('d M Y') }}</span></td>
            <td>{{ $e->registered_count }}</td><td>{{ $e->attended_count }}</td><td>{{ $e->attendance_rate }}%</td>
            <td class="text-right pr-3 space-x-2"><a class="text-indigo-600" href="{{ route('admin.reports.show', $e) }}">Laporan peserta</a>
                <a class="text-rose-600" href="{{ route('admin.reports.pdf', $e) }}">PDF</a>
                <a class="text-emerald-600" href="{{ route('admin.reports.excel', $e) }}">Excel</a></td></tr>
    @endforeach
</table></div>
<div class="mt-4">{{ $events->links() }}</div>
@endsection
