<?php

declare(strict_types=1);

namespace App\Actions\User;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

final readonly class DeleteUserAvatarAction
{
    public function execute(User $user): void
    {
        $path = $user->avatar_path;

        if ($path === null) {
            return;
        }

        DB::transaction(fn (): bool => $user->update([
            'avatar_path' => null,
        ]));

        Storage::disk('public')->delete($path);
    }
}
