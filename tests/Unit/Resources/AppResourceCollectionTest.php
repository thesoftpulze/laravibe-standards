<?php

declare(strict_types=1);

use Illuminate\Foundation\Auth\User;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Pagination\Cursor;
use Illuminate\Pagination\CursorPaginator;
use Illuminate\Pagination\LengthAwarePaginator;
use TheSoftPulze\LaravibeStandards\Resources\AppResourceCollection;
use TheSoftPulze\LaravibeStandards\Tests\Fixtures\Resources\UserCollection;

it('wraps items via toInertia when collects is set', function () {
    $resource = new class(new stdClass) extends JsonResource
    {
        public static $wrap = null;

        public function toArray($request): array
        {
            return ['id' => $this->resource->id ?? null];
        }
    };

    $resource->resource->id = 42;

    $collection = new AppResourceCollection([$resource], $resource::class);

    $result = $collection->toInertia();

    expect($result)->toBe([['id' => 42]]);
});

it('resolves a plain collection without collects', function () {
    $item = new class
    {
        public function toArray($request): array
        {
            return ['value' => 1];
        }
    };

    $collection = new AppResourceCollection([$item]);

    $result = $collection->toInertia();

    expect($result)->toBe([['value' => 1]]);
});

it('returns pagination information for a paginated collection', function () {
    $items = [
        new class
        {
            public function toArray($request): array
            {
                return ['id' => 1];
            }
        },
        new class
        {
            public function toArray($request): array
            {
                return ['id' => 2];
            }
        },
    ];

    $paginator = new LengthAwarePaginator(
        items: $items,
        total: 10,
        perPage: 2,
        currentPage: 1,
        options: ['path' => 'http://localhost'],
    );

    $collection = new AppResourceCollection($paginator);

    $result = $collection->toInertia();

    expect($result)->toHaveKey('data');
    expect($result)->toHaveKey('links');
    expect($result)->toHaveKey('meta');
    expect($result['meta'])->toHaveKey('current_page', 1);
    expect($result['meta'])->toHaveKey('per_page', 2);
    expect($result['meta'])->toHaveKey('total', 10);
});

it('guesses the collected resource from the collection class name', function () {
    $user = new User;
    $user->forceFill(['id' => 7, 'name' => 'Alice']);

    $collection = new UserCollection([$user]);

    expect($collection->toInertia())->toBe([['id' => 7, 'display_name' => 'Alice']]);
});

it('guesses the collected resource for a paginated collection', function () {
    $user = new User;
    $user->forceFill(['id' => 7, 'name' => 'Alice']);

    $paginator = new LengthAwarePaginator(
        items: [$user],
        total: 1,
        perPage: 15,
        currentPage: 1,
        options: ['path' => 'http://localhost'],
    );

    $result = new UserCollection($paginator)->toInertia();

    expect($result['data'])->toBe([['id' => 7, 'display_name' => 'Alice']]);
});

it('keeps cursors for a cursor-paginated collection', function () {
    $users = collect([7, 8, 9])->map(fn (int $id): User => new User()->forceFill(['id' => $id, 'name' => 'User '.$id]));

    $paginator = new CursorPaginator(
        items: $users,
        perPage: 2,
        cursor: new Cursor(['id' => 6]),
        options: ['path' => 'http://localhost/users', 'parameters' => ['id']],
    );

    $result = new UserCollection($paginator)->toInertia();

    expect($result['data'])->toHaveCount(2)
        ->and($result['links']['next'])->toStartWith('http://localhost/users?cursor=')
        ->and($result['links']['prev'])->toStartWith('http://localhost/users?cursor=')
        ->and($result['meta'])->toBe([
            'path' => 'http://localhost/users',
            'per_page' => 2,
            'next_cursor' => $paginator->nextCursor()?->encode(),
            'prev_cursor' => $paginator->previousCursor()?->encode(),
        ])
        ->and($result['meta']['next_cursor'])->not->toBeNull();
});
