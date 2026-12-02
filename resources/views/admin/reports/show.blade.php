@extends('layouts.app')
@section('title', 'Peserta '.$event->name)
@section('content')
<div class="flex flex-wrap justify-between gap-3 mb-4">
    <div><h1 class="text-2xl font-bold">{{ $event->name }}</h1><p class="text-sm text-slate-500">{{ $event->event_code }} · Hadir {{ $event->attended_count }}/{{ $event->registered_count }} ({{ $event->attendance_rate }}%)</p></div>
    <div class="space-x-2"><a href="{{ route('admin.reports.pdf', $event) }}" class="bg-rose-600 text-white px-4 py-2 rounded-lg">Ekspor PDF</a>
        <a href="{{ route('admin.reports.excel', $event) }}" class="bg-emerald-600 text-white px-4 py-2 rounded-lg">Ekspor Excel</a></div>
</div>
<div class="bg-white rounded-xl shadow overflow-x-auto"><table class="w-full text-sm">
    <thead class="bg-slate-50 text-left text-slate-500"><tr><th class="p-3">Kode</th><th>Nama</th><th>Email</th><th>Status</th><th>Check-in</th><th>Check-out</th></tr></thead>
    @forelse($tickets as $t)
        <tr class="border-t"><td class="p-3 font-mono text-xs">{{ $t->ticket_code }}</td><td>{{ $t->user->name }}</td><td>{{ $t->user->email }}</td>
            <td><span class="text-xs px-2 py-0.5 rounded-full {{ $t->status_class }}">{{ $t->status_label }}</span></td>
            <td>{{ $t->checked_in_at?->format('d/m H:i:s') ?? '–' }}</td><td>{{ $t->checked_out_at?->format('d/m H:i:s') ?? '–' }}</td></tr>
    @empty <tr><td colspan="6" class="p-6 text-center text-slate-400">Belum ada peserta.</td></tr>
    @endforelse
</table></div>
@endsection
