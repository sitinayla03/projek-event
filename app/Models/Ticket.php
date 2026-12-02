<?php

namespace App\Models;

use App\Services\QrCodePngRenderer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class Ticket extends Model
{
    public const STATUSES = ['active' => 'Aktif', 'used' => 'Digunakan', 'cancelled' => 'Dibatalkan'];

    protected $fillable = ['event_id', 'user_id', 'status', 'checked_in_at', 'checked_out_at'];

    protected $casts = ['checked_in_at' => 'datetime', 'checked_out_at' => 'datetime'];

    protected static function booted(): void
    {
        static::creating(function (Ticket $t) {
            do {
                $code = 'TKT-'.strtoupper(Str::random(10));
            } while (static::where('ticket_code', $code)->exists());
            $t->ticket_code = $code;
        });
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** Tanda tangan HMAC agar QR tidak bisa dipalsukan. */
    public static function sign(string $code): string
    {
        return substr(hash_hmac('sha256', $code, config('app.key')), 0, 10);
    }

    public function qrPayload(): string
    {
        return $this->ticket_code.'|'.self::sign($this->ticket_code);
    }

    public function qrSvg(int $size = 220)
    {
        return QrCode::size($size)->margin(1)->generate($this->qrPayload());
    }

    public function qrPng(): ?string
    {
        if (extension_loaded('imagick')) {
            return (string) QrCode::format('png')->size(300)->margin(1)->generate($this->qrPayload());
        }

        return app(QrCodePngRenderer::class)->render($this->qrPayload());
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getStatusClassAttribute(): string
    {
        return ['active' => 'bg-emerald-100 text-emerald-700', 'used' => 'bg-blue-100 text-blue-700',
            'cancelled' => 'bg-red-100 text-red-700'][$this->status] ?? '';
    }
}
