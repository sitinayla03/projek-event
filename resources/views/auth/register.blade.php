@extends('layouts.app')
@section('title', 'Daftar')
@section('content')
<form method="POST" action="{{ route('register') }}" class="max-w-sm mx-auto bg-white p-6 rounded-xl shadow space-y-4">
    @csrf
    <h1 class="text-xl font-bold">Daftar Akun Peserta</h1>
    <input name="name" value="{{ old('name') }}" placeholder="Nama lengkap" required class="w-full border rounded-lg px-3 py-2">
    <input name="email" type="email" value="{{ old('email') }}" placeholder="Email" required class="w-full border rounded-lg px-3 py-2">
    <input name="password" type="password" placeholder="Password (min. 8 karakter)" required class="w-full border rounded-lg px-3 py-2">
    <input name="password_confirmation" type="password" placeholder="Ulangi password" required class="w-full border rounded-lg px-3 py-2">
    <button class="w-full bg-indigo-600 text-white rounded-lg py-2">Daftar</button>
</form>
@endsection
