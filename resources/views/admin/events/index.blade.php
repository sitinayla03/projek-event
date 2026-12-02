@extends('layouts.app')
@section('title', 'Kelola Event')
@section('content')
<div class="flex flex-wrap justify-between gap-2 mb-4">
    <h1 class="text-2xl font-bold">Kelola Event</h1>
    <form method="GET" class="flex gap-2"><input name="q" value="{{ request('q') }}" placeholder="Cari nama/kode…" class="border rounded-lg px-3 py-1.5">
        <button class="bg-slate-200 px-3 rounded-lg">Cari</button></form>
    <a href="{{ route('admin.events.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg">+ Event Baru</a>
</div>
<div class="bg-white rounded-xl shadow overflow-x-auto">
<table class="w-full text-sm">
    <thead class="text-left text-slate-500 bg-slate-50"><tr><th class="p-3">Event</th><th>Jadwal</th><th>Status</th><th>Terdaftar</th><th>Hadir</th><th></th></tr></thead>
    @foreach($events as $e)
        <tr class="border-t">
            <td class="p-3"><b>{{ $e->name }}</b><br><span class="text-xs text-slate-400">{{ $e->event_code }} · {{ $e->category->name }}</span></td>
            <td>{{ $e->start_at->translatedFormat('d M Y H:i') }}</td>
            <td><span class="text-xs px-2 py-0.5 rounded-full {{ $e->status_class }}">{{ $e->status_label }}</span></td>
            <td>{{ $e->registered_count }}</td>
            <td>{{ $e->attended_count }}</td>
            <td class="space-x-2 whitespace-nowrap pr-3 text-right">
                <a class="text-emerald-600" href="{{ route('admin.checkin', $e) }}">Check-in</a>
                <a class="text-indigo-600" href="{{ route('admin.reports.show', $e) }}">Peserta</a>
                <a class="text-amber-600" href="{{ route('admin.events.edit', $e) }}">Edit</a>
                <form class="inline" method="POST" action="{{ route('admin.events.destroy', $e) }}" onsubmit="return confirm('Hapus event ini?')">@csrf @method('DELETE')
                    <button class="text-red-600">Hapus</button></form>
            </td>
        </tr>
    @endforeach
</table></div>
<div class="mt-4">{{ $events->links() }}</div>
@endsection
