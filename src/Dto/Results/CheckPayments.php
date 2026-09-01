<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Support\Reader;

/**
 * Оплаты из ответа сервера.
 */
final class CheckPayments
{
    public function __construct(
        /** Наличные. */
        public readonly float $cash,
        
        /** Безналичные. */
        public readonly float $electronic,
       
        /** Предоплата (зачёт аванса). */
        public readonly float $prePaid,
        
        /** Постоплата (кредит). */
        public readonly float $credit,
        
        /** Встречное предоставление (бартер). */
        public readonly float $barter,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            cash: $r->float('Cash'),
            electronic: $r->float('Electronic'),
            prePaid: $r->float('PrePaid'),
            credit: $r->float('Credit'),
            barter: $r->float('Barter'),
        );
    }
}
