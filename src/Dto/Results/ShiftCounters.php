<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Support\Reader;

/**
 * Счётчики фискальных операций за смену.
 */
final class ShiftCounters
{
    public function __construct(
        /** Общая сумма коррекций за смену. */
        public readonly float $sumCorrection,
        /** Количество коррекций за смену. */
        public readonly int $numberCorrections,
        /** Приход. */
        public readonly ?DocData $sales,
        /** Возврат прихода. */
        public readonly ?DocData $salesReturn,
        /** Коррекция прихода. */
        public readonly ?DocData $salesCorrection,
        /** Коррекция возврата прихода. */
        public readonly ?DocData $salesReturnCorrection,
        /** Расход. */
        public readonly ?DocData $purchases,
        /** Возврат расхода. */
        public readonly ?DocData $purchasesReturn,
        /** Коррекция расхода. */
        public readonly ?DocData $purchasesCorrection,
        /** Коррекция возврата расхода. */
        public readonly ?DocData $purchasesReturnCorrection,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            sumCorrection: $r->float('SumCorrection'),
            numberCorrections: $r->int('NumberCorrections'),
            sales: $r->obj('Sales', DocData::fromArray(...)),
            salesReturn: $r->obj('SalesReturn', DocData::fromArray(...)),
            salesCorrection: $r->obj('SalesCorrection', DocData::fromArray(...)),
            salesReturnCorrection: $r->obj('SalesReturnCorrection', DocData::fromArray(...)),
            purchases: $r->obj('Purchases', DocData::fromArray(...)),
            purchasesReturn: $r->obj('PurchasesReturn', DocData::fromArray(...)),
            purchasesCorrection: $r->obj('PurchasesCorrection', DocData::fromArray(...)),
            purchasesReturnCorrection: $r->obj('PurchasesReturnCorrection', DocData::fromArray(...)),
        );
    }
}
