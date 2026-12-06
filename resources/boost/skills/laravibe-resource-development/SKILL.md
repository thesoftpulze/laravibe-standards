---
name: laravibe-resource-development
description: Create or refactor API resources and collections in app/Http/Resources using AppResource and AppResourceCollection, including field helpers, eager-loaded relations, pagination, and Inertia props.
license: MIT
metadata:
  author: Ashok Barua
---

# Laravibe Resource Development

## Create

```bash
php artisan make:resource UserResource          # --collection for UserCollection
```

`make:resource` is Laravel's command; it extends the package classes only if `stubs/resource.stub` exists. Otherwise run `php artisan vendor:publish --tag=laravibe-standards-stubs` or change the parent class by hand.

```php
use TheSoftPulze\LaravibeStandards\Resources\AppResource;

final class UserResource extends AppResource
{
    /** @return array<int|string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            $this->id(),
            $this->attribute('name'),
            $this->optionalAttribute('email_verified_at'),
            $this->attribute('status', resolver: fn (UserStatus $status): array => $status->toOption()),
            $this->relation('posts', fn ($posts) => PostResource::collection($posts)),
            ...$this->timestamps(),
        ];
    }
}
```

## Rules

- `app/Http/Resources` (subfolders per domain), `final`.
- Resources extend `TheSoftPulze\LaravibeStandards\Resources\AppResource` and end with `Resource`; collections extend `TheSoftPulze\LaravibeStandards\Resources\AppResourceCollection` and end with `Collection`.
- `toArray()` returns a list of helpers; spread multi-field helpers (`timestamps()`, `softDeleteTimestamps()`).
- Serialization only: load relations and query in the controller.

## Field helpers

| Helper                                      | Output                                                    |
| ------------------------------------------- | --------------------------------------------------------- |
| `id()`                                      | `id`                                                      |
| `attribute('name')`                         | always present (`null` if missing)                        |
| `optionalAttribute('email_verified_at')`    | only if in the model's raw attributes (not accessors)     |
| `relation('posts')`                         | only if eager loaded (never lazy-loads)                   |
| `createdAt()`, `updatedAt()`, `deletedAt()` | ISO 8601 timestamp, only when selected                    |
| `timestamps()`                              | `createdAt()` + `updatedAt()`                             |
| `softDeleteTimestamps()`                    | `timestamps()` + `deletedAt()`                            |

`attribute()`, `optionalAttribute()`, and `relation()` accept `resolver` (transform closure), `alias` (output key), `prefix`, and `suffix`. Resources returned from a resolver are resolved to arrays.

## Collections

- `UserResource::collection($users)` needs no collection class.
- `UserCollection` auto-collects `UserResource` from the same namespace; otherwise set `public $collects = UserResource::class;`.
- Keep input keys with `#[PreserveKeys]` on the resource or `->preserveKeys()` on the collection.

## Responses and Inertia

- JSON: return `UserResource::make($user)` or `UserResource::collection(User::query()->paginate())` as usual.
- Inertia: pass `->toInertia()`, e.g. `inertia('users/Show', ['user' => UserResource::make($user)->toInertia()])`.

`toInertia()` returns: single resource → fields without `data` wrapper; paginator → `data`, `links` (`first`, `last`, `prev`, `next`), `meta` (`current_page`, `from`, `last_page`, `path`, `per_page`, `to`, `total`); cursor paginator → `links.first`/`links.last` are `null`, `meta` has `path`, `per_page`, `next_cursor`, `prev_cursor`; plain collection → list of items.

## Avoid

- Extending `JsonResource` or `ResourceCollection` directly.
- `$this->posts` in `toArray()`; use `relation('posts')`.
- Queries, authorization, or business logic in `toArray()`.
- Passing a resource object to `inertia()` without `toInertia()`.
