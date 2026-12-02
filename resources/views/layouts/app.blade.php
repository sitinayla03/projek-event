<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'EventHub')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen">
<nav class="bg-white border-b sticky top-0 z-10">
    <div class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm">
        <a href="{{ route('events.index') }}" class="text-lg font-bold text-indigo-600">🎟 EventHub</a>
        <a href="{{ route('events.index') }}" class="hover:text-indigo-600">Event</a>
        <a href="{{ route('calendar') }}" class="hover:text-indigo-600">Kalender</a>
        @auth
            <a href="{{ route('tickets.index') }}" class="hover:text-indigo-600">Tiket Saya</a>
            @if(auth()->user()->isStaff())
                <span class="text-slate-300">|</span>
                <a href="{{ route('admin.dashboard') }}" class="hover:text-indigo-600">Dashboard</a>
                <a href="{{ route('admin.events.index') }}" class="hover:text-indigo-600">Kelola Event</a>
                <a href="{{ route('admin.reports') }}" class="hover:text-indigo-600">Laporan</a>
            @endif
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.categories.index') }}" class="hover:text-indigo-600">Kategori</a>
                <a href="{{ route('admin.logs') }}" class="hover:text-indigo-600">Log Aktivitas</a>
            @endif
            <span class="ml-auto text-slate-500">{{ auth()->user()->name }} <em class="text-xs">({{ auth()->user()->role }})</em></span>
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button class="text-red-600 hover:underline">Keluar</button></form>
        @else
            <a href="{{ route('login') }}" class="ml-auto hover:text-indigo-600">Masuk</a>
            <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-3 py-1.5 rounded-lg">Daftar</a>
        @endauth
    </div>
</nav>

<main class="max-w-6xl mx-auto px-4 py-6">
    @if(session('success'))<div class="mb-4 p-3 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="mb-4 p-3 rounded-lg bg-red-50 text-red-700 border border-red-200">{{ session('error') }}</div>@endif
    @if($errors->any())
        <div class="mb-4 p-3 rounded-lg bg-red-50 text-red-700 border border-red-200"><ul class="list-disc pl-5">
            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif
    @yield('content')
</main>
@stack('scripts')
</body>
</html>
