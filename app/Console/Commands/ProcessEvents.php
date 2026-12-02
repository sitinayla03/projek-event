<?php

namespace App\Console\Commands;

use App\Models\Event;
use App\Services\EventMailer;
use Illuminate\Console\Command;

class ProcessEvents extends Command
{
    protected $signature = 'events:process';
    protected $description = 'Sinkronkan status event & kirim email pengingat H-1';

    public function handle(): int
    {
        Event::where('status', 'published')->where('start_at', '<=', now())->update(['status' => 'ongoing']);
        Event::whereIn('status', ['published', 'ongoing'])->where('end_at', '<', now())->update(['status' => 'finished']);

        Event::where('status', 'published')->whereNull('reminder_sent_at')
            ->whereBetween('start_at', [now(), now()->addDay()])->get()
            ->each(function (Event $e) {
                EventMailer::reminder($e);
                $e->update(['reminder_sent_at' => now()]);
                $this->info("Pengingat terkirim: {$e->name}");
            });

        return self::SUCCESS;
    }
}
