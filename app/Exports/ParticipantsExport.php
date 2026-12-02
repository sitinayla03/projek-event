<?php

namespace App\Exports;

use App\Models\Event;
use Maatwebsite\Excel\Concerns\{FromCollection, WithHeadings, WithMapping};

class ParticipantsExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(private Event $event) {}

    public function collection() { return $this->event->tickets()->with('user')->orderBy('created_at')->get(); }

    public function headings(): array
    {
        return ['Kode Tiket', 'Nama', 'Email', 'Status', 'Waktu Daftar', 'Check-in', 'Check-out'];
    }

    public function map($t): array
    {
        return [$t->ticket_code, $t->user->name, $t->user->email, $t->status_label,
            $t->created_at->format('Y-m-d H:i'), $t->checked_in_at?->format('Y-m-d H:i'), $t->checked_out_at?->format('Y-m-d H:i')];
    }
}
