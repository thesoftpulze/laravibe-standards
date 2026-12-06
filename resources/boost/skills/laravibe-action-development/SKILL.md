---
name: laravibe-action-development
description: Create or refactor single-purpose action classes in app/Actions (make:action), including moving business logic out of controllers, jobs, and commands.
license: MIT
metadata:
  author: Ashok Barua
---

# Laravibe Action Development

## Create

```bash
php artisan make:action Account/UpdateProfileAction          # --pest|--phpunit|--test adds a test, --force overwrites
```

Generates `app/Actions/Account/UpdateProfileAction.php` with an empty `handle(): void`; replace the signature. A published `stubs/action.stub` (`php artisan vendor:publish --tag=laravibe-standards-stubs`) overrides the package stub.

```php
final readonly class UpdateProfileAction
{
    public function __construct(private DatabaseManager $database) {}

    public function handle(User $user, UpdateProfileDTO $data): User
    {
        return $this->database->transaction(function () use ($user, $data): User {
            $user->update($data->toEloquent());
            $user->card()->update(['name' => $data->name]);

            return $user;
        });
    }
}
```

## Rules

- `app/Actions/{Domain}`, verb-first name ending in `Action`, `final readonly`, one public `handle()`.
- Type all parameters and the return. Pass a DTO instead of a loose array for more than a few inputs.
- Inject services and other actions as `private` promoted constructor properties; per-call data goes in `handle()`.
- Wrap multi-record writes in a transaction.
- Framework contract implementations (e.g. Fortify `CreatesNewUsers`) keep the contract's method name.
- Resolve from the container: type-hint on controller/job/listener/command methods, else `app(UpdateProfileAction::class)`.
- Test the action directly: `app(UpdateProfileAction::class)->handle($user, UpdateProfileDTO::from([...]))`.

## Avoid

- Validation inside the action (use a `FormRequest`).
- Reading `request()`, `auth()`, or session; pass values in.
- Returning responses, redirects, or Inertia pages.
- Multiple public methods, branching into unrelated work, static `handle()`, or `new UpdateProfileAction()`.
