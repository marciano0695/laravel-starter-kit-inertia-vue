<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\Models\User;
use Illuminate\Support\Facades\DB;

final readonly class UpdateUserAction
{
    /**
     * @param  array<string, mixed>  $attributes
     */
    public function execute(User $user, array $attributes): void
    {
        $emailChanged = isset($attributes['email']) && $user->email !== $attributes['email'];

        DB::transaction(fn (): bool => $user->update([
            ...$attributes,
            ...($emailChanged ? ['email_verified_at' => null] : []),
        ]));

        if ($emailChanged) {
            $user->sendEmailVerificationNotification();
        }
    }
}
