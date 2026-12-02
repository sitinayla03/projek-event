@extends('layouts.app')
@section('title', 'Kategori')
@section('content')
<h1 class="text-2xl font-bold mb-4">Kategori Event</h1>
<form method="POST" action="{{ route('admin.categories.store') }}" class="flex gap-2 mb-4">@csrf
    <input name="name" placeholder="Nama kategori baru" required class="border rounded-lg px-3 py-2"><button class="bg-indigo-600 text-white px-4 rounded-lg">Tambah</button></form>
<div class="bg-white rounded-xl shadow divide-y max-w-lg">
    @foreach($categories as $c)
        <div class="flex justify-between items-center p-3"><span>{{ $c->name }} <span class="text-xs text-slate-400">({{ $c->events_count }} event)</span></span>
            <form method="POST" action="{{ route('admin.categories.destroy', $c) }}" onsubmit="return confirm('Hapus kategori?')">@csrf @method('DELETE')<button class="text-red-600 text-sm">Hapus</button></form></div>
    @endforeach
</div>
@endsection
