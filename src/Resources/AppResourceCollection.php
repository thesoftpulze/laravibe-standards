<?php

declare(strict_types=1);

namespace TheSoftPulze\LaravibeStandards\Resources;

use Illuminate\Container\Container;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Pagination\AbstractCursorPaginator;
use Illuminate\Pagination\AbstractPaginator;
use Override;

class AppResourceCollection extends ResourceCollection
{
    /**
     * Indicates if the collection keys should be preserved.
     */
    public bool $preserveKeys = false;

    public function __construct(mixed $resource, ?string $collects = null)
    {
        if ($collects !== null) {
            $this->collects = $collects;
        }

        parent::__construct($resource);
    }

    /**
     * Indicate that the collection keys should be preserved.
     */
    public function preserveKeys(bool $value = true): static
    {
        $this->preserveKeys = $value;

        return $this;
    }

    /**
     * Get the resource that this resource collection collects.
     *
     * The base collection skips Laravel's name-based guess, which would resolve to the
     * abstract AppResource. Subclasses such as UserCollection keep the guess, so they
     * collect UserResource without setting $collects explicitly.
     *
     * @return class-string<JsonResource>|null
     */
    #[Override]
    protected function collects(): ?string
    {
        if (static::class === self::class) {
            /** @var class-string<JsonResource>|null $collects */
            $collects = $this->collects;

            return $collects;
        }

        /** @var class-string<JsonResource>|null $collects */
        $collects = parent::collects();

        return $collects;
    }

    /**
     * Resolve the collection to a plain array for Inertia props.
     *
     * @return array<int|string, mixed>
     */
    public function toInertia(?Request $request = null): array
    {
        $request ??= Container::getInstance()->make(Request::class);

        if ($this->resource instanceof AbstractPaginator || $this->resource instanceof AbstractCursorPaginator) {
            /** @var array<int|string, mixed> $paginated */
            $paginated = $this->response($request)->getData(true);

            return $paginated;
        }

        /** @var array<int|string, mixed> $resolved */
        $resolved = $this->resolve($request);

        return $resolved;
    }

    /**
     * Customize paginator output for API and Inertia consumers.
     *
     * @param  array<string, mixed>  $paginated
     * @param  array<string, mixed>  $default
     * @return array<string, mixed>
     */
    public function paginationInformation(Request $request, array $paginated, array $default): array
    {
        if ($this->resource instanceof AbstractCursorPaginator) {
            return [
                'links' => [
                    'first' => null,
                    'last' => null,
                    'prev' => $paginated['prev_page_url'] ?? null,
                    'next' => $paginated['next_page_url'] ?? null,
                ],
                'meta' => [
                    'path' => $paginated['path'] ?? null,
                    'per_page' => $paginated['per_page'] ?? null,
                    'next_cursor' => $paginated['next_cursor'] ?? null,
                    'prev_cursor' => $paginated['prev_cursor'] ?? null,
                ],
            ];
        }

        return [
            'links' => [
                'first' => $paginated['first_page_url'] ?? null,
                'last' => $paginated['last_page_url'] ?? null,
                'prev' => $paginated['prev_page_url'] ?? null,
                'next' => $paginated['next_page_url'] ?? null,
            ],
            'meta' => [
                'current_page' => $paginated['current_page'] ?? null,
                'from' => $paginated['from'] ?? null,
                'last_page' => $paginated['last_page'] ?? null,
                'path' => $paginated['path'] ?? null,
                'per_page' => $paginated['per_page'] ?? null,
                'to' => $paginated['to'] ?? null,
                'total' => $paginated['total'] ?? null,
            ],
        ];
    }
}
