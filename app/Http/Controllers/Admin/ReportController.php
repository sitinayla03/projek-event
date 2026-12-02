<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ParticipantsExport;
use App\Http\Controllers\Concerns\AuthorizesEvent;
use App\Http\Controllers\Controller;
use App\Models\{ActivityLog, Event};
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    use AuthorizesEvent;

    public function index(Request $r)
    {
        $events = Event::managedBy($r->user())->withStats()->latest('start_at')->paginate(15);
        return view('admin.reports.index', compact('events'));
    }

    public function show(Event $event)
    {
        $this->authorizeEvent($event);
        $tickets = $event->tickets()->with('user')->orderBy('created_at')->get();
        return view('admin.reports.show', compact('event', 'tickets'));
    }

    public function pdf(Event $event)
    {
        $this->authorizeEvent($event);
        $tickets = $event->tickets()->with('user')->orderBy('created_at')->get();
        ActivityLog::record('report.pdf', "Ekspor PDF peserta {$event->event_code}");
        return Pdf::loadView('admin.reports.pdf', compact('event', 'tickets'))->setPaper('a4', 'landscape')
            ->download("peserta-{$event->event_code}.pdf");
    }

    public function excel(Event $event)
    {
        $this->authorizeEvent($event);
        ActivityLog::record('report.excel', "Ekspor Excel peserta {$event->event_code}");
        return Excel::download(new ParticipantsExport($event), "peserta-{$event->event_code}.xlsx");
    }
}
