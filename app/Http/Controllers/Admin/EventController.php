<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\AuthorizesEvent;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use App\Services\EventMailer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    use AuthorizesEvent;

    public function index(Request $r)
    {
        $events = Event::managedBy($r->user())->with('category')->withStats()
            ->when($r->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('name', 'like', "%$s%")->orWhere('event_code', 'like', "%$s%")))
            ->latest('start_at')->paginate(10)->withQueryString();

        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        return view('admin.events.create', ['event' => new Event(['status' => 'draft']), 'categories' => Category::orderBy('name')->get()]);
    }

    public function store(Request $r)
    {
        $data = $this->validated($r);
        if ($r->hasFile('poster')) {
            $data['poster'] = $r->file('poster')->store('posters', 'public');
        }
        $event = Event::create($data + ['created_by' => $r->user()->id]);
        ActivityLog::record('event.create', "Membuat event {$event->name} ({$event->event_code})");

        return redirect()->route('admin.events.index')->with('success', "Event dibuat dengan kode {$event->event_code}.");
    }

    public function edit(Event $event)
    {
        $this->authorizeEvent($event);

        return view('admin.events.edit', ['event' => $event, 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(Request $r, Event $event)
    {
        $this->authorizeEvent($event);
        $data = $this->validated($r);

        if ($r->hasFile('poster')) {
            if ($event->poster) {
                Storage::disk('public')->delete($event->poster);
            }
            $data['poster'] = $r->file('poster')->store('posters', 'public');
        }

        $holders = null;
        if ($data['status'] === 'cancelled' && $event->status !== 'cancelled') {
            $active = $event->tickets()->where('status', 'active');
            $holders = User::whereIn('id', (clone $active)->pluck('user_id'))->get();
            $active->update(['status' => 'cancelled']);
        }

        $event->update($data);
        if ($holders) {
            EventMailer::cancelled($event, $holders);
            ActivityLog::record('event.cancel', "Membatalkan event {$event->name}; {$holders->count()} peserta diberi tahu");
        } else {
            ActivityLog::record('event.update', "Mengubah event {$event->name} ({$event->event_code})");
        }

        return redirect()->route('admin.events.index')->with('success', 'Event diperbarui.');
    }

    public function destroy(Event $event)
    {
        $this->authorizeEvent($event);
        if ($event->tickets()->exists()) {
            return back()->with('error', 'Event sudah punya tiket. Ubah statusnya menjadi "Dibatalkan" saja.');
        }
        if ($event->poster) {
            Storage::disk('public')->delete($event->poster);
        }
        ActivityLog::record('event.delete', "Menghapus event {$event->name} ({$event->event_code})");
        $event->delete();

        return redirect()->route('admin.events.index')->with('success', 'Event dihapus.');
    }

    private function validated(Request $r): array
    {
        return $r->validate([
            'name' => 'required|string|max:150',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'poster' => 'nullable|image|max:2048',
            'start_at' => 'required|date',
            'end_at' => 'required|date|after:start_at',
            'location' => 'required|string|max:150',
            'address' => 'nullable|string|max:255',
            'status' => 'required|in:'.implode(',', array_keys(Event::STATUSES)),
        ]);
    }
}
