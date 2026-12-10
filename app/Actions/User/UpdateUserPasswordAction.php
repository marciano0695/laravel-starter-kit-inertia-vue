<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use SensitiveParameter;

final readonly class UpdateUserPasswordAction
{
    public function execute(User $user, #[SensitiveParameter] string $password): void
    {
        DB::transaction(fn (): bool => $user->update([
            'password' => $password,
        ]));
    }
}
