<?php

declare(strict_types=1);

namespace App\Actions\User;

use Illuminate\Support\Facades\Password;

final readonly class CreateUserPasswordResetNotificationAction
{
    /**
     * @param  array<string, mixed>  $credentials
     */
    public function execute(array $credentials): string
    {
        return Password::sendResetLink($credentials);
    }
}
