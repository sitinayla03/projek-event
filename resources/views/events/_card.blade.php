<a href="{{ route('events.show', $event) }}" class="bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden block">
    <img src="{{ $event->poster_url }}" alt="{{ $event->name }}" class="w-full h-44 object-cover">
    <div class="p-4 space-y-1">
        <div class="flex justify-between items-center text-xs">
            <span class="px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-600">{{ $event->category->name }}</span>
            <span class="px-2 py-0.5 rounded-full {{ $event->status_class }}">{{ $event->status_label }}</span>
        </div>
        <h3 class="font-semibold text-lg leading-tight">{{ $event->name }}</h3>
        <p class="text-sm text-slate-500">📅 {{ $event->start_at->translatedFormat('d M Y, H:i') }}</p>
        <p class="text-sm text-slate-500">📍 {{ $event->location }}</p>
    </div>
</a>
