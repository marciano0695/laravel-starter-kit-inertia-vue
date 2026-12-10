<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

final readonly class DeleteUserAction
{
    public function execute(User $user): void
    {
        DB::transaction(fn (): ?bool => $user->delete());

        if ($user->avatar_path !== null) {
            Storage::disk('public')->delete($user->avatar_path);
        }
    }
}
