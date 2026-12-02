<?php

namespace App\Services;

use App\Mail\EventNotification;
use App\Models\Event;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Mail;

class EventMailer
{
    /** @param string|array<int, string> $to */
    private static function send(string|array $to, EventNotification $mail): void
    {
        if (is_array($to) && $to === []) {
            return;
        }

        try {
            Mail::to($to)->send($mail);
        } catch (\Throwable $e) {
            report($e); // gagal email tidak boleh menggagalkan proses
        }
    }

    private static function when(Event $event): string
    {
        return $event->start_at->translatedFormat('l, d F Y H:i').' – '.$event->end_at->translatedFormat('H:i');
    }

    /** @return array<int, string> */
    private static function staffEmails(Event $event): array
    {
        $staff = User::query()
            ->whereIn('role', ['admin', 'panitia'])
            ->pluck('email')
            ->all();

        $staff[] = $event->creator?->email;
        $staff = array_merge($staff, (array) config('services.event_notifications.staff_emails', []));

        return array_values(array_unique(array_filter($staff)));
    }

    /** @return array<int, string> */
    private static function eventInfo(Event $event): array
    {
        return [
            "Event: {$event->name} ({$event->event_code})",
            'Waktu: '.self::when($event),
            "Lokasi: {$event->location}",
        ];
    }

    /** Konfirmasi + tiket digital (QR) + notifikasi ke admin/panitia. */
    public static function registered(Event $event, User $user, Collection $tickets): void
    {
        $info = self::eventInfo($event);

        self::send($user->email, new EventNotification(
            "Konfirmasi Pendaftaran – {$event->name}", 'Pendaftaran Berhasil 🎉',
            array_merge(["Halo {$user->name}, pendaftaran Anda telah kami terima.", "Jumlah tiket: {$tickets->count()}"], $info)
        ));

        foreach ($tickets as $ticket) {
            self::send($user->email, new EventNotification(
                "Tiket Digital {$ticket->ticket_code} – {$event->name}", 'Tiket Digital Anda',
                array_merge(["Tunjukkan QR Code ini saat check-in. Kode: {$ticket->ticket_code}"], $info), $ticket
            ));
        }

        self::send(self::staffEmails($event), new EventNotification(
            "Pendaftaran Baru – {$event->name}", 'Pendaftaran Baru',
            array_merge(
                ["{$user->name} ({$user->email}) mendaftar {$tickets->count()} tiket."],
                $info
            )
        ));
    }

    /** Pengingat H-1 ke peserta dan panitia/admin. */
    public static function reminder(Event $event): void
    {
        $users = User::query()->whereIn('id', $event->tickets()->where('status', 'active')->pluck('user_id'))->get();

        foreach ($users as $user) {
            self::send($user->email, new EventNotification(
                "Pengingat: {$event->name} segera dimulai", 'Event Segera Dimulai ⏰',
                ["Halo {$user->name}, jangan lupa event berikut:", ...self::eventInfo($event), 'Siapkan QR Code tiket Anda di menu "Tiket Saya".']
            ));
        }

        self::send(self::staffEmails($event), new EventNotification(
            "Pengingat: {$event->name} segera dimulai", 'Pengingat Panitia ⏰',
            [...self::eventInfo($event), "Peserta aktif: {$event->registered_count} orang."]
        ));
    }

    /** Pembatalan event ke peserta dan panitia/admin. */
    public static function cancelled(Event $event, Collection $users): void
    {
        foreach ($users as $user) {
            self::send($user->email, new EventNotification(
                "Event Dibatalkan: {$event->name}", 'Event Dibatalkan',
                ["Halo {$user->name}, mohon maaf event \"{$event->name}\" ({$event->event_code}) dibatalkan.", 'Tiket Anda otomatis dibatalkan. Silakan hubungi panitia untuk pengembalian dana (jika berbayar).']
            ));
        }

        self::send(self::staffEmails($event), new EventNotification(
            "Event Dibatalkan: {$event->name}", 'Pembatalan Event',
            [...self::eventInfo($event), "{$users->count()} peserta telah diberi tahu."]
        ));
    }

    /** Pembatalan tiket oleh peserta: konfirmasi ke peserta + info ke panitia/admin. */
    public static function ticketCancelled(Event $event, User $user, Ticket $ticket): void
    {
        $info = self::eventInfo($event);

        self::send($user->email, new EventNotification(
            "Tiket Dibatalkan – {$event->name}", 'Pembatalan Tiket',
            ["Halo {$user->name}, tiket {$ticket->ticket_code} telah dibatalkan.", ...$info]
        ));

        self::send(self::staffEmails($event), new EventNotification(
            "Tiket Dibatalkan – {$event->name}", 'Pembatalan Tiket',
            array_merge(["{$user->name} ({$user->email}) membatalkan tiket {$ticket->ticket_code}."], $info)
        ));
    }
}
