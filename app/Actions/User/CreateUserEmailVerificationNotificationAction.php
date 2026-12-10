<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\Models\User;

final readonly class CreateUserEmailVerificationNotificationAction
{
    public function execute(User $user): void
    {
        $user->sendEmailVerificationNotification();
    }
}
