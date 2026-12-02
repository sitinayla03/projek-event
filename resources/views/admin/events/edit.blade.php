@extends('layouts.app')
@section('title', 'Edit Event')
@section('content')
<h1 class="text-2xl font-bold mb-1">Edit Event</h1>
<p class="text-sm text-slate-500 mb-4">Kode: {{ $event->event_code }} · Mengubah status ke <b>Dibatalkan</b> akan membatalkan semua tiket aktif &amp; mengirim email pembatalan.</p>
<form method="POST" action="{{ route('admin.events.update', $event) }}" enctype="multipart/form-data" class="bg-white rounded-xl shadow p-6 text-sm">@csrf @method('PUT')
    @include('admin.events._form')
</form>
@endsection
