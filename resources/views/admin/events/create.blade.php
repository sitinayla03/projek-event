@extends('layouts.app')
@section('title', 'Event Baru')
@section('content')
<h1 class="text-2xl font-bold mb-4">Event Baru</h1>
<form method="POST" action="{{ route('admin.events.store') }}" enctype="multipart/form-data" class="bg-white rounded-xl shadow p-6 text-sm">@csrf
    @include('admin.events._form')
</form>
@endsection
