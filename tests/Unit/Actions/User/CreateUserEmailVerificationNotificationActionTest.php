<?php

declare(strict_types=1);

use App\Actions\User\CreateUserEmailVerificationNotificationAction;
use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Notification;

it('may send email verification notification', function (): void {
    Notification::fake();

    $user = User::factory()->create([
        'email_verified_at' => null,
    ]);

    $action = resolve(CreateUserEmailVerificationNotificationAction::class);

    $action->execute($user);

    Notification::assertSentTo($user, VerifyEmail::class);
});
