<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Event;

trait AuthorizesEvent
{
    /** Admin boleh semua event, panitia hanya event miliknya. */
    protected function authorizeEvent(Event $event): void
    {
        abort_unless(auth()->user()->isAdmin() || $event->created_by === auth()->id(), 403);
    }
}
