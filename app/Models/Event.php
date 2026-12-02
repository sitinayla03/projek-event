<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Event extends Model
{
    public const STATUSES = [
        'draft' => 'Draft', 'published' => 'Dipublikasikan', 'ongoing' => 'Berlangsung',
        'finished' => 'Selesai', 'cancelled' => 'Dibatalkan',
    ];

    protected $fillable = [
        'category_id', 'created_by', 'name', 'description', 'poster', 'start_at', 'end_at',
        'location', 'address', 'status',
    ];

    protected $casts = [
        'start_at' => 'datetime', 'end_at' => 'datetime',
        'reminder_sent_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Event $e) {
            do {
                $code = 'EVT-'.strtoupper(Str::random(6));
            } while (static::where('event_code', $code)->exists());
            $e->event_code = $code;
        });
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function scopeManagedBy($q, User $u)
    {
        return $u->isAdmin() ? $q : $q->where('created_by', $u->id);
    }

    public function scopeWithStats($q)
    {
        return $q->withCount([
            'tickets as tickets_active_count' => fn ($t) => $t->where('status', '!=', 'cancelled'),
            'tickets as tickets_attended_count' => fn ($t) => $t->whereNotNull('checked_in_at'),
        ]);
    }

    public function getRegisteredCountAttribute(): int
    {
        return $this->tickets_active_count ?? $this->tickets()->where('status', '!=', 'cancelled')->count();
    }

    public function getAttendedCountAttribute(): int
    {
        return $this->tickets_attended_count ?? $this->tickets()->whereNotNull('checked_in_at')->count();
    }

    public function getAttendanceRateAttribute(): float
    {
        return $this->registered_count > 0 ? round($this->attended_count / $this->registered_count * 100, 1) : 0;
    }

    public function getPosterUrlAttribute(): string
    {
        return $this->poster ? asset('storage/'.$this->poster) : 'https://placehold.co/800x450/e2e8f0/64748b?text='.urlencode($this->name);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getStatusClassAttribute(): string
    {
        return [
            'draft' => 'bg-slate-100 text-slate-600', 'published' => 'bg-emerald-100 text-emerald-700',
            'ongoing' => 'bg-blue-100 text-blue-700', 'finished' => 'bg-gray-200 text-gray-600',
            'cancelled' => 'bg-red-100 text-red-700',
        ][$this->status] ?? 'bg-slate-100';
    }

    public function canRegister(): bool
    {
        return in_array($this->status, ['published', 'ongoing'], true) && $this->end_at->isFuture();
    }
}
