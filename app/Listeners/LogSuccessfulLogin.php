<?php

namespace App\Listeners;

use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Auth\Events\Login;

class LogSuccessfulLogin
{
    public function __construct(private ActivityLogger $activityLogger)
    {
    }

    public function handle(Login $event): void
    {
        if (! $event->user instanceof User) {
            return;
        }

        $this->activityLogger->log(
            activity: 'auth.login',
            description: "Pengguna {$event->user->name} berhasil masuk ke sistem",
            subject: $event->user,
            actor: $event->user,
        );
    }
}
