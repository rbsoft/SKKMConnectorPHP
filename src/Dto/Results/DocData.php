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

        /**
         * Разбивка по ставкам НДС (ключ — ставка, значение — сумма налога).
         *
         * @var array<string,float>|null
         */
        public readonly ?array $tax = null,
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
            tax: self::readTax($r->raw('Tax')),
        );
    }

    /**
     * @return array<string,float>|null
     */
    private static function readTax(mixed $value): ?array
    {
        if (!is_array($value)) {
            return null;
        }
        $out = [];
        foreach ($value as $key => $val) {
            if (is_int($val) || is_float($val) || (is_string($val) && is_numeric($val))) {
                $out[(string) $key] = (float) $val;
            }
        }

        return $out;
    }
}
