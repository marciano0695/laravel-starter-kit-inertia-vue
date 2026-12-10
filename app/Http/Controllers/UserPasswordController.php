<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\User\CreateUserPasswordAction;
use App\Actions\User\DescribePasswordRequirementsAction;
use App\Actions\User\UpdateUserPasswordAction;
use App\Http\Requests\CreateUserPasswordRequest;
use App\Http\Requests\UpdateUserPasswordRequest;
use App\Models\User;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

final readonly class UserPasswordController
{
    public function create(Request $request, string $token, DescribePasswordRequirementsAction $passwordRequirements): Response
    {
        return Inertia::render('user-password/create', [
            'email' => $request->string('email')->value(),
            'token' => $token,
            'passwordRequirements' => $passwordRequirements->execute(),
        ]);
    }

    public function store(CreateUserPasswordRequest $request, CreateUserPasswordAction $action): RedirectResponse
    {
        /** @var array<string, mixed> $credentials */
        $credentials = $request->only('email', 'password', 'password_confirmation', 'token');

        $status = $action->execute(
            $credentials,
            $request->string('password')->value()
        );

        throw_if($status !== Password::PASSWORD_RESET, ValidationException::withMessages([
            'email' => [__(is_string($status) ? $status : '')],
        ]));

        return to_route('login')->with('status', __('passwords.reset'));
    }

    public function edit(DescribePasswordRequirementsAction $passwordRequirements): Response
    {
        return Inertia::render('user-password/edit', [
            'passwordRequirements' => $passwordRequirements->execute(),
        ]);
    }

    public function update(UpdateUserPasswordRequest $request, #[CurrentUser] User $user, UpdateUserPasswordAction $action): RedirectResponse
    {
        $action->execute($user, $request->string('password')->value());

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => __('Password updated.'),
        ]);

        return back();
    }
}
