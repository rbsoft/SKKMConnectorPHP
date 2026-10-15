<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto;

use Brick\Math\BigDecimal;

/**
 * Суммы НДС по ставкам для чека коррекции ФФД 1.05:
 *
 * - SumTax0 / SumTax5 / SumTax7 / SumTax10 / SumTax18 / SumTax20 / SumTax22 — Суммы по ставкам
 * - SumTaxNone — Без НДС
 * - SumTax105 / SumTax107 / SumTax110 / SumTax118 / SumTax120 / SumTax122 — Расчётные ставки
 *
 * Укажите только те ставки, которые относятся к корректируемому расчёту.
 */
final class Correction105Taxes implements DtoInterface
{
    public function __construct(
        /** Сумма по ставке НДС 0%. */
        public int|float|string|BigDecimal|null $sumTax0 = null,
        /** Сумма по ставке НДС 5%. */
        public int|float|string|BigDecimal|null $sumTax5 = null,
        /** Сумма по ставке НДС 7%. */
        public int|float|string|BigDecimal|null $sumTax7 = null,
        /** Сумма по ставке НДС 10%. */
        public int|float|string|BigDecimal|null $sumTax10 = null,
        /** Сумма по ставке НДС 18%. */
        public int|float|string|BigDecimal|null $sumTax18 = null,
        /** Сумма по ставке НДС 20%. */
        public int|float|string|BigDecimal|null $sumTax20 = null,
        /** Сумма по ставке НДС 22%. */
        public int|float|string|BigDecimal|null $sumTax22 = null,
        /** Сумма без НДС. */
        public int|float|string|BigDecimal|null $sumTaxNone = null,
        /** Сумма по расчётной ставке НДС 5/105. */
        public int|float|string|BigDecimal|null $sumTax105 = null,
        /** Сумма по расчётной ставке НДС 7/107. */
        public int|float|string|BigDecimal|null $sumTax107 = null,
        /** Сумма по расчётной ставке НДС 10/110. */
        public int|float|string|BigDecimal|null $sumTax110 = null,
        /** Сумма по расчётной ставке НДС 18/118. */
        public int|float|string|BigDecimal|null $sumTax118 = null,
        /** Сумма по расчётной ставке НДС 20/120. */
        public int|float|string|BigDecimal|null $sumTax120 = null,
        /** Сумма по расчётной ставке НДС 22/122. */
        public int|float|string|BigDecimal|null $sumTax122 = null,
    ) {
    }

    public function toArray(): array
    {
        return [
            'SumTax0' => Money::val($this->sumTax0),
            'SumTax5' => Money::val($this->sumTax5),
            'SumTax7' => Money::val($this->sumTax7),
            'SumTax10' => Money::val($this->sumTax10),
            'SumTax18' => Money::val($this->sumTax18),
            'SumTax20' => Money::val($this->sumTax20),
            'SumTax22' => Money::val($this->sumTax22),
            'SumTaxNone' => Money::val($this->sumTaxNone),
            'SumTax105' => Money::val($this->sumTax105),
            'SumTax107' => Money::val($this->sumTax107),
            'SumTax110' => Money::val($this->sumTax110),
            'SumTax118' => Money::val($this->sumTax118),
            'SumTax120' => Money::val($this->sumTax120),
            'SumTax122' => Money::val($this->sumTax122),
        ];
    }
}
