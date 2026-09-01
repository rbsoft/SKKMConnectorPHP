<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Positions;

use Brick\Math\BigDecimal;

/**
 * Фискальная строка чека (товар/услуга)
 */
final class FiscalLine extends Position
{
    public function __construct(
        /** Наименование товара. Обязательно. */
        public string $name = '',
        /** Ставка НДС. Обязательна — сервер отклоняет позицию без ставки. */
        public string $tax = '',
        /** Количество товара. */
        public int|float|string|BigDecimal $quantity = 1,
        /** Цена единицы с учётом скидок/наценок (JSON: PriceWithDiscount). */
        public int|float|string|BigDecimal $price = 0,
        /** Конечная сумма по позиции (JSON: SumWithDiscount). */
        public int|float|string|BigDecimal $sum = 0,
        /** Сумма скидок и наценок. */
        public int|float|string|BigDecimal $discountSum = 0,
        /** Сумма НДС за предмет расчёта. */
        public int|float|string|BigDecimal $taxSum = 0,
        /** Код товара. */
        public ?string $productCode = null,
        /** Отдел. */
        public int $department = 0,
        /** Признак способа расчёта. */
        public ?int $signMethodCalculation = null,
        /** Признак предмета расчёта. */
        public ?int $signCalculationObject = null,
        /** Единица измерения предмета расчёта. */
        public ?string $measurementUnit = null,
        /** Мера количества предмета расчёта. */
        public ?int $measureOfQuantity = null,
        /** Сумма акциза. */
        public int|float|string|BigDecimal|null $exciseAmount = null,
        /** Цифровой код страны происхождения товара. */
        public ?string $countryOfOrigin = null,
        /** Регистрационный номер таможенной декларации. */
        public ?string $customsDeclaration = null,
        /** Признак агента по предмету расчёта (JSON: SignSubjectCalculationAgent). */
        public ?int $agentSign = null,
        /** Данные агента (JSON: AgentData). */
        public ?Agent $agent = null,
        /** Данные поставщика. */
        public ?Vendor $vendor = null,
        /** Данные кода товарной номенклатуры (JSON: GoodCodeData). */
        public ?Marking $marking = null,
        /** Код контрольной марки. */
        public ?string $markingCode = null,
        /** Описание частичного выбытия (JSON: FractionalQuantity). */
        public ?FractionalQuantity $fractional = null,
        /** Отраслевой реквизит (JSON: IndustryAttribute). */
        public ?Industry $industry = null,
        /** Дополнительный реквизит предмета расчёта. */
        public ?string $additionalAttribute = null,
    ) {
    }

    public function toApiPosition(): array
    {
        return ['FiscalString' => $this->toArray()];
    }

    /** @return array<string,mixed> */
    private function toArray(): array
    {
        return [
            'Name' => $this->name,
            'ProductCode' => $this->productCode,
            'Quantity' => \Skkm\Connector\Dto\Money::val($this->quantity),
            'PriceWithDiscount' => \Skkm\Connector\Dto\Money::val($this->price),
            'SumWithDiscount' => \Skkm\Connector\Dto\Money::val($this->sum),
            'DiscountSum' => \Skkm\Connector\Dto\Money::val($this->discountSum),
            'Tax' => $this->tax,
            'TaxSum' => \Skkm\Connector\Dto\Money::val($this->taxSum),
            'Department' => $this->department,
            'SignMethodCalculation' => $this->signMethodCalculation,
            'SignCalculationObject' => $this->signCalculationObject,
            'MeasurementUnit' => $this->measurementUnit,
            'MeasureOfQuantity' => $this->measureOfQuantity,
            'ExciseAmount' => \Skkm\Connector\Dto\Money::val($this->exciseAmount),
            'CountryOfOrigin' => $this->countryOfOrigin,
            'CustomsDeclaration' => $this->customsDeclaration,
            'SignSubjectCalculationAgent' => $this->agentSign,
            'AgentData' => $this->agent?->toArray(),
            'Vendor' => $this->vendor?->toArray(),
            'GoodCodeData' => $this->marking?->toArray(),
            'MarkingCode' => $this->markingCode,
            'FractionalQuantity' => $this->fractional?->toArray(),
            'IndustryAttribute' => $this->industry?->toArray(),
            'AdditionalAttribute' => $this->additionalAttribute,
        ];
    }
}
