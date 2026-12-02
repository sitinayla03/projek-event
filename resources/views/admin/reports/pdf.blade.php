<!DOCTYPE html><html><head><meta charset="utf-8"><style>
body{font-family:DejaVu Sans,sans-serif;font-size:11px}table{width:100%;border-collapse:collapse}
th,td{border:1px solid #cbd5e1;padding:5px;text-align:left}th{background:#e2e8f0}</style></head><body>
<h2>Laporan Peserta – {{ $event->name }}</h2>
<p>Kode: {{ $event->event_code }} | {{ $event->start_at->translatedFormat('d F Y H:i') }} | {{ $event->location }}<br>
Terdaftar: {{ $event->registered_count }} | Hadir: {{ $event->attended_count }} | Kehadiran: {{ $event->attendance_rate }}%</p>
<table><thead><tr><th>#</th><th>Kode Tiket</th><th>Nama</th><th>Email</th><th>Status</th><th>Check-in</th><th>Check-out</th></tr></thead>
@foreach($tickets as $i => $t)
<tr><td>{{ $i+1 }}</td><td>{{ $t->ticket_code }}</td><td>{{ $t->user->name }}</td><td>{{ $t->user->email }}</td><td>{{ $t->status_label }}</td>
<td>{{ $t->checked_in_at?->format('d/m H:i') }}</td><td>{{ $t->checked_out_at?->format('d/m H:i') }}</td></tr>
@endforeach
</table></body></html>
