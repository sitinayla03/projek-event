@php($f = 'w-full border rounded-lg px-3 py-2')
<div class="grid md:grid-cols-2 gap-4">
    <label class="md:col-span-2">Nama event<input name="name" value="{{ old('name', $event->name) }}" required class="{{ $f }}"></label>
    <label>Kategori<select name="category_id" class="{{ $f }}" required>
        @foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $event->category_id) == $c->id)>{{ $c->name }}</option>@endforeach</select></label>
    <label>Status<select name="status" class="{{ $f }}">
        @foreach(\App\Models\Event::STATUSES as $k => $v)<option value="{{ $k }}" @selected(old('status', $event->status) === $k)>{{ $v }}</option>@endforeach</select></label>
    <label class="md:col-span-2">Deskripsi<textarea name="description" rows="4" class="{{ $f }}">{{ old('description', $event->description) }}</textarea></label>
    <label>Mulai<input type="datetime-local" name="start_at" value="{{ old('start_at', $event->start_at?->format('Y-m-d\TH:i')) }}" required class="{{ $f }}"></label>
    <label>Selesai<input type="datetime-local" name="end_at" value="{{ old('end_at', $event->end_at?->format('Y-m-d\TH:i')) }}" required class="{{ $f }}"></label>
    <label>Lokasi<input name="location" value="{{ old('location', $event->location) }}" required class="{{ $f }}"></label>
    <label>Alamat<input name="address" value="{{ old('address', $event->address) }}" class="{{ $f }}"></label>
    <label class="md:col-span-2">Poster (maks. 2MB)<input type="file" name="poster" accept="image/*" class="{{ $f }}">
        @if($event->poster)<img src="{{ $event->poster_url }}" class="h-24 mt-2 rounded">@endif</label>
</div>
<button class="mt-5 bg-indigo-600 text-white px-6 py-2.5 rounded-lg">Simpan</button>
<a href="{{ route('admin.events.index') }}" class="ml-3 text-slate-500">Batal</a>
