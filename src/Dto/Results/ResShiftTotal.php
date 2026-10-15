<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Support\Reader;

/**
 * Итоги текущей кассовой смены (X/Z-отчёт).
 */
final class ResShiftTotal
{
    public function __construct(
        /** Счётчики итогов смены прочитаны из ФН. */
        public readonly bool $isCountersReaded,
        /** Номер смены. */
        public readonly float $shiftNumber,
        /** Денежный ящик. */
        public readonly ?CashDrawer $cashDrawer,
        /** Внесения за смену. */
        public readonly ?ShiftIncome $shiftIncome,
        /** Выемки за смену. */
        public readonly ?ShiftIncome $shiftOutcome,
        /** Счётчики фискальных операций. */
        public readonly ?ShiftCounters $counters,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            isCountersReaded: $r->bool('IsCountersReaded'),
            shiftNumber: $r->float('ShiftNumber'),
            cashDrawer: $r->obj('CashDrawer', CashDrawer::fromArray(...)),
            shiftIncome: $r->obj('ShiftIncome', ShiftIncome::fromArray(...)),
            shiftOutcome: $r->obj('ShiftOutcome', ShiftIncome::fromArray(...)),
            counters: $r->obj('Counters', ShiftCounters::fromArray(...)),
        );
    }
}
