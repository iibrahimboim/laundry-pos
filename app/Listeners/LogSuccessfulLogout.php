<?php

namespace App\Listeners;

use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Auth\Events\Logout;

class LogSuccessfulLogout
{
    public function __construct(private ActivityLogger $activityLogger)
    {
    }

    public function handle(Logout $event): void
    {
        if (! $event->user instanceof User) {
            return;
        }

        $this->activityLogger->log(
            activity: 'auth.logout',
            description: "Pengguna {$event->user->name} keluar dari sistem",
            subject: $event->user,
            actor: $event->user,
        );
    }
}
