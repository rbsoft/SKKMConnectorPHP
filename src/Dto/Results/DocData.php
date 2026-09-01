<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Support\Reader;

/**
 * Счётчик документов одного типа (в счётчиках смены).
 */
final class DocData
{
    public function __construct(
        /** Количество документов. */
        public readonly int $count,
        
        /** Сумма по документам. */
        public readonly float $sum,
        
        /** Разбивка суммы по видам оплаты. */
        public readonly ?DocDataPayments $payments,
        
        /** Скидки. */
        public readonly ?RegData $discount,
        
        /** Надбавки (наценки). */
        public readonly ?RegData $adding,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            count: $r->int('Count'),
            sum: $r->float('Sum'),
            payments: $r->obj('Payments', DocDataPayments::fromArray(...)),
            discount: $r->obj('Discount', RegData::fromArray(...)),
            adding: $r->obj('Adding', RegData::fromArray(...)),
        );
    }
}
