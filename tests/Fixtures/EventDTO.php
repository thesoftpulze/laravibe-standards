<?php

declare(strict_types=1);

namespace TheSoftPulze\LaravibeStandards\Tests\Fixtures;

use DateTimeImmutable;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Contracts\Support\Jsonable;
use Illuminate\Support\Collection;
use TheSoftPulze\LaravibeStandards\DTOs\Concerns\AsDTO;

/**
 * @implements Arrayable<string, mixed>
 */
final readonly class EventDTO implements Arrayable, Jsonable
{
    use AsDTO;

    /**
     * @param  iterable<int, string>  $tags
     * @param  Collection<int, string>  $attendees
     */
    public function __construct(
        public string $title,
        public DateTimeImmutable $startsAt,
        public iterable $tags,
        public object $context,
        public Collection $attendees,
    ) {}
}
