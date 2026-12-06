## Laravibe Standards

Actions, DTOs, enums, and API resources follow `thesoftpulze/laravibe-standards`. Before writing one, activate its skill: `laravibe-action-development`, `laravibe-dto-development`, `laravibe-enum-development`, or `laravibe-resource-development`.

- Actions: `app/Actions/{Domain}`, `final readonly`, `Action` suffix, one public `handle()`. `php artisan make:action {Domain}/{Name}Action`.
- DTOs: `app/DTOs/{Domain}`, `final readonly`, use `TheSoftPulze\LaravibeStandards\DTOs\Concerns\AsDTO`. `php artisan make:dto {Domain}/{Name}DTO`.
- Enums: `app/Enums`, use `TheSoftPulze\LaravibeStandards\Enums\Concerns\HasEnumMetadata`. `php artisan make:enum {Name} --int` (or `--string`).
- Resources: `app/Http/Resources`, `final`, extend `TheSoftPulze\LaravibeStandards\Resources\AppResource` (collections: `TheSoftPulze\LaravibeStandards\Resources\AppResourceCollection`). Build fields with `id()`, `attribute()`, `optionalAttribute()`, `relation()`, `...timestamps()`. Pass to Inertia with `->toInertia()`.
- `make:enum` and `make:resource` use this style only after `php artisan vendor:publish --tag=laravibe-standards-stubs`.
