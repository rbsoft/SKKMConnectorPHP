<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Support\Reader;

/**
 * Состояние денежного ящика.
 */
final class CashDrawer
{
    public function __construct(
        /** Сумма наличных в ящике. */
        public readonly float $sum,
        
        /** Количество операций с наличными. */
        public readonly int $count,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            sum: $r->float('Sum'),
            count: $r->int('Count'),
        );
    }
}
