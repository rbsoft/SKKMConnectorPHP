<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Support\Reader;

/**
 * Разбивка суммы операций по видам оплаты.
 */
final class DocDataPayments
{
    public function __construct(
        /** Общая сумма оплат. */
        public readonly float $sum,
       
        /** Наличные. */
        public readonly float $cash,
       
        /** Безналичные. */
        public readonly float $electronically,
       
        /** Аванс (предоплата). */
        public readonly float $prepaid,
       
        /** Кредит (постоплата). */
        public readonly float $credit,
       
        /** Встречные предоставления (бартер). */
        public readonly float $barter,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            sum: $r->float('Sum'),
            cash: $r->float('Cash'),
            electronically: $r->float('Electronically'),
            prepaid: $r->float('Prepaid'),
            credit: $r->float('Credit'),
            barter: $r->float('Barter'),
        );
    }
}
