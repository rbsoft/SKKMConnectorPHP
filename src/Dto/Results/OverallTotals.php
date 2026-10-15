<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Support\Reader;

/**
 * Необнуляемые итоги ККТ за всё время работы (X- и Z-отчёт).
 */
final class OverallTotals
{
    public function __construct(
        /** Итоги загружены из ФН. */
        public readonly bool $dataLoaded,
        /** Общая сумма. */
        public readonly float $sum,
        /** Общее количество документов. */
        public readonly int $count,
        /** Счётчики фискальных операций за всё время работы. */
        public readonly ?ShiftCounters $counters,
        /** Наличность в денежном ящике (необнуляемые итоги). */
        public readonly ?CashDrawer $cashDrawer,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            dataLoaded: $r->bool('DataLoaded'),
            sum: $r->float('Sum'),
            count: $r->int('Count'),
            counters: $r->obj('Counters', ShiftCounters::fromArray(...)),
            cashDrawer: $r->obj('CashDrawer', CashDrawer::fromArray(...)),
        );
    }
}
