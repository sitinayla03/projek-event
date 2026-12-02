@extends('layouts.app')
@section('title', 'Log Aktivitas')
@section('content')
<h1 class="text-2xl font-bold mb-4">Log Aktivitas</h1>
<div class="bg-white rounded-xl shadow overflow-x-auto"><table class="w-full text-sm">
    <thead class="bg-slate-50 text-left text-slate-500"><tr><th class="p-3">Waktu</th><th>Pengguna</th><th>Aksi</th><th>Deskripsi</th><th>IP</th></tr></thead>
    @foreach($logs as $l)
        <tr class="border-t"><td class="p-3 whitespace-nowrap">{{ $l->created_at->format('d/m/Y H:i:s') }}</td><td>{{ $l->user?->name ?? '–' }}</td>
            <td><code class="text-xs bg-slate-100 px-1.5 py-0.5 rounded">{{ $l->action }}</code></td><td>{{ $l->description }}</td><td class="text-xs text-slate-400">{{ $l->ip_address }}</td></tr>
    @endforeach
</table></div>
<div class="mt-4">{{ $logs->links() }}</div>
@endsection
