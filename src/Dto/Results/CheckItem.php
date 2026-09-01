<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Support\Reader;

/**
 * Позиция сохранённого чека.
 */
final class CheckItem
{
    public function __construct(
        public readonly ?string $name,
        public readonly float $quantity,
        public readonly float $price,
        public readonly float $sum,
        public readonly ?int $department,
        public readonly bool $isFiscal,
        public readonly int $taxValue,
        public readonly float $taxSum,
        public readonly int $paymentMode,
        public readonly int $itemType,
        public readonly ?float $exciseAmount,
        public readonly ?int $measureOfQuantity,
        public readonly float $discountInfoValue,
        public readonly ?string $additionalAttribute,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            name: $r->str('Name'),
            quantity: $r->float('Quantity'),
            price: $r->float('Price'),
            sum: $r->float('Sum'),
            department: $r->raw('Department') === null ? null : $r->int('Department'),
            isFiscal: $r->bool('IsFiscal'),
            taxValue: $r->int('TaxValue'),
            taxSum: $r->float('TaxSum'),
            paymentMode: $r->int('PaymentMode'),
            itemType: $r->int('ItemType'),
            exciseAmount: $r->raw('ExciseAmount') === null ? null : $r->float('ExciseAmount'),
            measureOfQuantity: $r->raw('MeasureOfQuantity') === null ? null : $r->int('MeasureOfQuantity'),
            discountInfoValue: $r->float('DiscountInfoValue'),
            additionalAttribute: $r->str('AdditionalAttribute'),
        );
    }
}
