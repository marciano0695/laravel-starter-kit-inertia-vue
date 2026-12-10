# App/Actions guidelines

- This application uses the Action pattern and prefers for much logic to live in reusable and composable Action classes.
- Actions live in `app/Actions/{Model}/`, grouped by their related model. For example: `app/Actions/User/CreateUserAction.php`.
- Actions are named based on what they do, with the `Action` suffix.
- Actions will be called from many different places: jobs, commands, HTTP requests, API requests, MCP requests, and more.
- Create dedicated Action classes for business logic with a single `execute()` method.
- Inject dependencies via constructor using private properties.
- Create new actions with `php artisan make:action "{Model}/{Name}" --no-interaction`. The generator adds the `Action` suffix and a `DB::transaction()`; afterwards rename `handle()` to `execute()` and remove the generated docblock.
- Wrap the work of every action in `DB::transaction()`.
- Some actions won't require dependencies via `__construct` and they can use just the `execute()` method.
- Existing actions without the suffix or with `handle()` are not renamed unless asked.

@boostsnippet('Example action class', 'php')
<?php

declare(strict_types=1);

namespace App\Actions\WishList;

use Illuminate\Support\Facades\DB;

final readonly class CreateWishListFavoriteAction
{
    public function __construct(private FavoriteService $favorites) {}

    public function execute(User $user, string $favorite): bool
    {
        return DB::transaction(fn (): bool => $this->favorites->add($user, $favorite));
    }
}
@endboostsnippet
