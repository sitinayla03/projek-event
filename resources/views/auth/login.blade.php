@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<div class="max-w-sm mx-auto space-y-4">
    <form method="POST" action="{{ route('login') }}" class="bg-white p-6 rounded-xl shadow space-y-4">
        @csrf
        <h1 class="text-xl font-bold">Masuk</h1>
        <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="Email" required autocomplete="email" class="w-full border rounded-lg px-3 py-2">
        <input id="password" name="password" type="password" placeholder="Password" required autocomplete="current-password" class="w-full border rounded-lg px-3 py-2">
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember"> Ingat saya</label>
        <button class="w-full bg-indigo-600 text-white rounded-lg py-2">Masuk</button>
        <p class="text-sm text-center">Belum punya akun? <a href="{{ route('register') }}" class="text-indigo-600">Daftar</a></p>
    </form>

    @if(! app()->environment('production'))
        <div class="bg-white p-4 rounded-xl shadow space-y-2">
            <div>
                <h2 class="font-semibold">Akun Demo</h2>
                <p class="text-xs text-slate-500">Klik salah satu akun untuk mengisi form secara otomatis. Password: <span class="font-mono">password</span></p>
            </div>
            @foreach([
                ['Admin Demo', 'admin@eventhub.test', 'Admin', 'bg-indigo-50 text-indigo-700'],
                ['Panitia Demo', 'panitia@eventhub.test', 'Panitia', 'bg-emerald-50 text-emerald-700'],
                ['Peserta Demo', 'peserta@eventhub.test', 'Peserta', 'bg-amber-50 text-amber-700'],
            ] as [$name, $email, $role, $color])
                <button type="button" data-email="{{ $email }}" data-password="password" onclick="fillDemoAccount(this)"
                        class="w-full flex items-center justify-between gap-2 border rounded-lg px-3 py-2 text-left text-sm hover:bg-slate-50">
                    <span>
                        <span class="block font-medium">{{ $name }}</span>
                        <span class="block text-xs text-slate-500">{{ $email }}</span>
                    </span>
                    <span class="text-xs px-2 py-0.5 rounded-full {{ $color }}">{{ $role }}</span>
                </button>
            @endforeach
        </div>
    @endif
</div>
@endsection
@push('scripts')
<script>
function fillDemoAccount(button) {
    document.getElementById('email').value = button.dataset.email;
    document.getElementById('password').value = button.dataset.password;
    document.getElementById('password').focus();
}
</script>
@endpush
