<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto;

use Brick\Math\BigDecimal;

/**
 * Суммы оплаты по способам расчёта:
 *
 * - Cash — Наличными
 * - ElectronicPayment — Безналичными
 * - AdvancePayment — Предоплатой (зачётом аванса)
 * - Credit — Постоплатой (в кредит)
 * - CashProvision — Встречным предоставлением
 *
 * Заполните одну или несколько сумм; итог должен соответствовать сумме позиций чека.
 */
final class Payments implements DtoInterface
{
    public function __construct(
        /** Сумма наличной оплаты. */
        public int|float|string|BigDecimal|null $cash = 0,
        
        /** Сумма безналичными средствами. */
        public int|float|string|BigDecimal|null $electronicPayment = 0,
        
        /** Сумма предоплатой (зачётом аванса). */
        public int|float|string|BigDecimal|null $advancePayment = 0,
        
        /** Сумма постоплатой (в кредит). */
        public int|float|string|BigDecimal|null $credit = 0,
        
        /** Сумма встречным предоставлением. */
        public int|float|string|BigDecimal|null $cashProvision = 0,
    ) {
    }

    public function toArray(): array
    {
        return [
            'Cash' => Money::val($this->cash),
            'ElectronicPayment' => Money::val($this->electronicPayment),
            'AdvancePayment' => Money::val($this->advancePayment),
            'Credit' => Money::val($this->credit),
            'CashProvision' => Money::val($this->cashProvision),
        ];
    }
}
