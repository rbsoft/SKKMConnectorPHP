<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Support\Reader;

/**
 * Счётчик скидок или надбавок: количество и сумма.
 */
final class RegData
{
    public function __construct(
        /** Количество операций. */
        public readonly int $count,
        /** Сумма операций. */
        public readonly float $sum,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            count: $r->int('Count'),
            sum: $r->float('Sum'),
        );
    }
}
