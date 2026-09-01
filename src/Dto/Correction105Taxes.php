<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto;

use Brick\Math\BigDecimal;

/**
 * Суммы НДС по ставкам для чека коррекции ФФД 1.05.
 */
final class Correction105Taxes implements DtoInterface
{
    public function __construct(
        public int|float|string|BigDecimal|null $sumTax0 = null,
        public int|float|string|BigDecimal|null $sumTax5 = null,
        public int|float|string|BigDecimal|null $sumTax7 = null,
        public int|float|string|BigDecimal|null $sumTax10 = null,
        public int|float|string|BigDecimal|null $sumTax18 = null,
        public int|float|string|BigDecimal|null $sumTax20 = null,
        public int|float|string|BigDecimal|null $sumTax22 = null,
        public int|float|string|BigDecimal|null $sumTaxNone = null,
        public int|float|string|BigDecimal|null $sumTax105 = null,
        public int|float|string|BigDecimal|null $sumTax107 = null,
        public int|float|string|BigDecimal|null $sumTax110 = null,
        public int|float|string|BigDecimal|null $sumTax118 = null,
        public int|float|string|BigDecimal|null $sumTax120 = null,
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
