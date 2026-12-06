# DTO Guide

## Purpose

DTOs provide a small and typed boundary between HTTP payloads, actions, services, and persistence. They keep transformation logic in one place while preserving immutable, predictable data contracts.

## Benefits

- Immutable payloads via final readonly classes.
- Safer hydration with clear error messages for missing or invalid fields.
- Fast metadata caching for repeated hydration.
- Consistent serialization for APIs, JSON responses, and Eloquent writes.

## Placement and Shape

- Store DTOs in app/DTOs or app/DTOs/{Domain}.
- Use singular names with DTO suffix, for example UserProfileDTO.
- Every DTO must be final readonly and use TheSoftPulze\LaravibeStandards\DTOs\Concerns\AsDTO.
- Keep DTOs focused on data transfer; avoid business logic in DTOs.

## Manual DTO Example

```php
<?php

declare(strict_types=1);

namespace App\DTOs\Account;

use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Contracts\Support\Jsonable;
use TheSoftPulze\LaravibeStandards\DTOs\Concerns\AsDTO;

/**
 * @implements Arrayable<string, mixed>
 */
final readonly class UpdateProfileDTO implements Arrayable, Jsonable
{
    use AsDTO;

    public function __construct(
        public string $name,
        public ?string $bio = null,
    ) {}
}
```

## Generate via Artisan

Create a DTO with:

```bash
php artisan make:dto Account/UpdateProfileDTO
```

The command creates the class under app/DTOs. It uses the published stub at stubs/dto.stub when present, and the package stub otherwise.

## Hydration and Serialization

```php
$dto = UpdateProfileDTO::from([
    'name' => 'Example Name',
    'bio' => 'I can do something awesome.',
]);

$dto = UpdateProfileDTO::fromRequest($request);

$payload = $dto->toArray();
$json = $dto->toJson();
$attributes = $dto->toEloquent();
```

Request input arrives as strings, so hydration casts it to the constructor types: numeric strings become `int` or `float`, a numeric string matches an int-backed enum case, and a date parameter accepts a date string or an int Unix timestamp (read as UTC). A value that can't be cast, including an unparseable date, throws an `InvalidArgumentException` naming the DTO and the property.

A missing key falls back to the parameter's default, then to `null` when the parameter is nullable. Any other missing key throws an `InvalidArgumentException`.

## Immutably Updating a DTO

`with()` keeps the current property values as they are and only casts the overrides, so dates keep their precision and objects such as collections are carried over unchanged.

```php
$updated = $dto->with([
    'bio' => 'Updated profile bio',
]);
```

## Eloquent Usage

Use toEloquent when passing attributes to models:

```php
UserProfile::create($dto->toEloquent());
```

If you need to merge extras such as derived keys, forEloquent remains available:

```php
UserProfile::create($dto->forEloquent([
    'source' => 'import',
]));
```

## Extending Constructors

Custom constructors stay lightweight and delegate to fromArray:

```php
public static function fromModel(User $user): static
{
    return static::fromArray([
        'name' => $user->name,
        'bio' => $user->bio,
    ]);
}
```

## Performance Notes

- Reflection is only used to map constructor parameters and cached per DTO class.
- Keep DTOs small and focused; avoid heavy transformations or database calls.
- Prefer explicit typed constructor parameters over large untyped payloads.
