---
name: laravibe-enum-development
description: Create or refactor PHP enums in app/Enums using the HasEnumMetadata trait, including labels, select options, value lists, and enum validation.
license: MIT
metadata:
  author: Ashok Barua
---

# Laravibe Enum Development

## Create

```bash
php artisan make:enum InvoiceStatus --int     # --string for string-backed, no flag for a unit enum
```

`make:enum` is Laravel's command; it adds the trait only if `stubs/enum.backed.stub` exists. Otherwise run `php artisan vendor:publish --tag=laravibe-standards-stubs` or add the trait by hand.

```php
use TheSoftPulze\LaravibeStandards\Enums\Concerns\HasEnumMetadata;

enum InvoiceStatus: int
{
    use HasEnumMetadata;

    case Draft = 1;
    case InProgress = 2;
    case Paid = 3;

    public function isPayable(): bool
    {
        return $this === self::InProgress;
    }
}
```

## Rules

- `app/Enums`, singular name, TitleCase cases, always `use HasEnumMetadata`. Domain behavior goes on the enum.
- Int-backed for stored or payload values; string-backed when the value must be readable or match an external system; unit enums only for in-memory values.

## Helpers

| Method                                  | Returns                                                            |
| --------------------------------------- | ------------------------------------------------------------------ |
| `InvoiceStatus::InProgress->label()`    | `"In Progress"` (from case name)                                   |
| `InvoiceStatus::InProgress->toOption()` | `['name' => 'InProgress', 'value' => 2, 'label' => 'In Progress']` |
| `InvoiceStatus::options()`              | `toOption()` for every case                                        |
| `InvoiceStatus::values()`               | backing values (names for unit enums)                              |
| `InvoiceStatus::names()`                | case names                                                         |
| `InvoiceStatus::isValidValue(2)`        | `true`; strict, so `'2'` is `false`                                |
| `InvoiceStatus::isValidName('paid')`    | `true`; case-insensitive                                           |
| `InvoiceStatus::tryFromName('paid')`    | case or `null`; case-insensitive                                   |
| `InvoiceStatus::fromValueOrFail(3)`     | case; no name fallback, throws `InvalidArgumentException`          |

Override `label()` with a `match ($this)` for custom labels; use `str($this->name)->headline()->toString()` as the default arm.

## Validation and casting

- Validate with `Rule::enum(InvoiceStatus::class)`; cast model attributes via `casts()`.
- Request input is a string: `isValidValue((int) $value)` for int-backed enums.
- `AsDTO` DTOs hydrate enum parameters automatically.

## Avoid

- Hand-written `options()`, `values()`, or `label()` duplicating the trait.
- Queries, HTTP calls, or container calls in an enum.
- Storing case names for a backed enum.
