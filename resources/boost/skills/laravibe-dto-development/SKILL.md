---
name: laravibe-dto-development
description: Create or refactor DTOs in app/DTOs using the AsDTO trait (make:dto), including hydrating from requests or arrays and serializing for responses or Eloquent.
license: MIT
metadata:
  author: Ashok Barua
---

# Laravibe DTO Development

## Create

```bash
php artisan make:dto Account/UpdateProfileDTO
```

Replace the placeholder `name` and `description` parameters with the real fields.

```php
use TheSoftPulze\LaravibeStandards\DTOs\Concerns\AsDTO;

/** @implements Arrayable<string, mixed> */
final readonly class UpdateProfileDTO implements Arrayable, Jsonable
{
    use AsDTO;

    public function __construct(
        public string $name,
        public AccountStatus $status,
        public ?string $bio = null,
        public ?CarbonImmutable $birthday = null,
    ) {}
}
```

## Rules

- `app/DTOs/{Domain}`, name ending in `DTO`, `final readonly`, `use AsDTO`, all fields as promoted constructor parameters.
- Type every parameter (no `mixed`/untyped: they skip casting). Required before optional.
- Data only: no queries, HTTP calls, or business logic.

## Hydrate

- `::from($request)` / `::fromRequest($request)`: `validated()` for a `FormRequest`, else `all()`. Prefer a `FormRequest`.
- `::from($array)` / `::fromArray($array)`.
- Keys must match parameter names exactly. Unknown keys are ignored unless the DTO overrides `protected static function shouldThrowOnUnknownKeys(): bool { return true; }`.
- Missing key: parameter default, then `null` if nullable, else `InvalidArgumentException` (also thrown for uncastable values).

| Type                                             | Accepted input                                                    |
| ------------------------------------------------ | ----------------------------------------------------------------- |
| `int`, `float`                                   | numbers, numeric strings                                          |
| `bool`                                           | booleans, `"1"`/`"0"`, `"true"`/`"false"`, `"on"`/`"off"`, `"yes"`/`"no"` |
| `string`                                         | strings, numbers, booleans                                        |
| backed enum                                      | backing value (numeric string ok for int-backed)                  |
| unit enum                                        | case name                                                         |
| `DateTimeInterface`, `Carbon`, `CarbonImmutable` | date strings, Unix timestamps (int, UTC)                          |
| `iterable`, `object`                             | any iterable / object                                             |
| another DTO (has `fromArray`)                    | nested array                                                      |

`array` parameters aren't cast per item; map lists of nested DTOs in a named constructor. Named constructors (e.g. `fromModel(User $user): self`) should delegate to `self::fromArray([...])`.

## Serialize

- `toArray()`: enums to value (backed) or name (unit), dates to ISO 8601, nested DTOs to arrays. `toJson()` encodes it.
- `toEloquent()`: like `toArray()` with dates as `Y-m-d H:i:s`; use for `create()`/`update()`.
- `forEloquent(['user_id' => $id])`: `toEloquent()` merged with extra attributes.
- `with(['bio' => '...'])`: new DTO; only overrides are cast and validated.

## Avoid

- Hydrating from `$request->all()` when a `FormRequest` exists.
- Mutable DTOs or missing `readonly`.
- Hand-written `toArray`, `toJson`, or `fromArray` alongside `AsDTO`.
- Queries, services, or side effects inside a DTO.
