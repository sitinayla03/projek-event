@extends('layouts.app')
@section('title', 'Cari Event')
@section('content')
<form method="GET" class="flex flex-wrap gap-2 mb-6">
    <input name="q" value="{{ request('q') }}" placeholder="Cari nama, lokasi, atau kode event…" class="flex-1 min-w-52 border rounded-lg px-3 py-2">
    <select name="category" class="border rounded-lg px-3 py-2">
        <option value="">Semua kategori</option>
        @foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>@endforeach
    </select>
    <button class="bg-indigo-600 text-white px-4 rounded-lg">Cari</button>
</form>
<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
    @forelse($events as $event) @include('events._card') @empty
        <p class="col-span-full text-center text-slate-500 py-12">Belum ada event yang cocok.</p>
    @endforelse
</div>
<div class="mt-6">{{ $events->links() }}</div>
@endsection
