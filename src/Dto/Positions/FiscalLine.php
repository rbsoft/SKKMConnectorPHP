<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Positions;

use Brick\Math\BigDecimal;
use Skkm\Connector\Dto\Enums\AgentType;
use Skkm\Connector\Dto\Enums\MeasureOfQuantity;
use Skkm\Connector\Dto\Enums\SignCalculationObject;
use Skkm\Connector\Dto\Enums\SignMethodCalculation;
use Skkm\Connector\Dto\Enums\TaxRate;
use Skkm\Connector\Dto\Money;

/**
 * Фискальная строка чека (товар / услуга). Основные поля: name, quantity, price, sum,
 * tax, signMethodCalculation, signCalculationObject.
 *
 * Данные агента, поставщика, отраслевого реквизита, дробного количества и кода
 * товарной номенклатуры задаются плоскими полями (payingAgent…, vendor…, industry…,
 * fractionalQuantity…, goodCode…) и собираются в wire-объекты автоматически — как в C#.
 */
final class FiscalLine extends Position
{
    /**
     * @param string[]|null $payingAgentPhone
     * @param string[]|null $receivePaymentsOperatorPhone
     * @param string[]|null $moneyTransferOperatorPhone
     * @param string[]|null $vendorPhones
     */
    public function __construct(
        /** Наименование товара. */
        public string $name = '',
        /** Ставка НДС предмета расчёта (enum TaxRate). */
        public TaxRate $tax = TaxRate::None,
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
        /** Признак способа расчёта (enum SignMethodCalculation). */
        public ?SignMethodCalculation $signMethodCalculation = null,
        /** Признак предмета расчёта (enum SignCalculationObject). */
        public ?SignCalculationObject $signCalculationObject = null,
        /** Мера количества предмета расчёта (enum MeasureOfQuantity). */
        public ?MeasureOfQuantity $measureOfQuantity = null,
        /** Сумма акциза. */
        public int|float|string|BigDecimal|null $exciseAmount = null,
        /** Цифровой код страны происхождения товара. */
        public ?string $countryOfOrigin = null,
        /** Регистрационный номер таможенной декларации. */
        public ?string $customsDeclaration = null,
        /** Признак агента по предмету расчёта (JSON: SignSubjectCalculationAgent). Enum AgentType. */
        public ?AgentType $agentSign = null,
        /** Код маркировки товара (строка в любом формате, JSON: MarkingCode). */
        public ?string $markingCode = null,
        /** Дополнительный реквизит предмета расчёта. */
        public ?string $additionalAttribute = null,

        // --- Данные агента (wire: AgentData) ---
        /** Операция платёжного агента. */
        public ?string $payingAgentOperation = null,
        /** Телефон(ы) платёжного агента. */
        public ?array $payingAgentPhone = null,
        /** Телефон(ы) оператора по приёму платежей. */
        public ?array $receivePaymentsOperatorPhone = null,
        /** Телефон(ы) оператора перевода. */
        public ?array $moneyTransferOperatorPhone = null,
        /** Наименование оператора перевода. */
        public ?string $moneyTransferOperatorName = null,
        /** Адрес оператора перевода. */
        public ?string $moneyTransferOperatorAddress = null,
        /** ИНН оператора перевода. */
        public ?string $moneyTransferOperatorVatin = null,

        // --- Данные поставщика (wire: Vendor) ---
        /** Наименование поставщика. */
        public ?string $vendorName = null,
        /** Телефон(ы) поставщика. */
        public ?array $vendorPhones = null,
        /** ИНН поставщика. */
        public ?string $vendorVatin = null,

        // --- Отраслевой реквизит (wire: IndustryAttribute) ---
        /** Идентификатор ФОИВ. */
        public ?string $industryIdentifierFoiv = null,
        /** Дата документа-основания. */
        public ?string $industryAttributeDocumentDate = null,
        /** Номер документа-основания. */
        public ?string $industryAttributeDocumentNumber = null,
        /** Значение отраслевого реквизита. */
        public ?string $industryAttributeValue = null,

        // --- Дробное количество (wire: FractionalQuantity) ---
        /** Числитель дробного количества. */
        public int $fractionalQuantityNumerator = 0,
        /** Знаменатель дробного количества. */
        public int $fractionalQuantityDenominator = 0,

        // --- Код товарной номенклатуры (wire: GoodCodeData) ---
        /** Код контрольной марки в кодировке Base64. */
        public ?string $goodCodeMarkingCode = null,
        /** GTIN. */
        public ?string $goodCodeGtin = null,
        /** Тип маркировки ("02" мех, "05" табак, "1520" обувь). */
        public ?string $goodCodeStampType = null,
        /** КиЗ. */
        public ?string $goodCodeStamp = null,
        /** Серийный номер. */
        public ?string $goodCodeSerialNumber = null,
        /** Штрихкод. */
        public ?string $goodCodeBarcode = null,
        /** Код неидентифицированного формата (Base64). */
        public ?string $goodCodeNotIdentified = null,
        /** EAN-8 (Base64). */
        public ?string $goodCodeEan8 = null,
        /** EAN-13 (Base64). */
        public ?string $goodCodeEan13 = null,
        /** ITF-14 (Base64). */
        public ?string $goodCodeItf14 = null,
        /** GS10 (Base64). */
        public ?string $goodCodeGs10 = null,
        /** GS1M (Base64). */
        public ?string $goodCodeGs1m = null,
        /** Короткий код маркировки (Base64). */
        public ?string $goodCodeKmk = null,
        /** КиЗ мехового изделия. */
        public ?string $goodCodeMi = null,
        /** ЕГАИС-2.0 (Base64). */
        public ?string $goodCodeEgais20 = null,
        /** ЕГАИС-3.0 (Base64). */
        public ?string $goodCodeEgais30 = null,
        /** Ф.1 (Base64). */
        public ?string $goodCodeF1 = null,
        /** Ф.2 (Base64). */
        public ?string $goodCodeF2 = null,
        /** Ф.3 (Base64). */
        public ?string $goodCodeF3 = null,
        /** Ф.4 (Base64). */
        public ?string $goodCodeF4 = null,
        /** Ф.5 (Base64). */
        public ?string $goodCodeF5 = null,
        /** Ф.6 (Base64). */
        public ?string $goodCodeF6 = null,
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
            'Quantity' => Money::val($this->quantity),
            'PriceWithDiscount' => Money::val($this->price),
            'SumWithDiscount' => Money::val($this->sum),
            'DiscountSum' => Money::val($this->discountSum),
            'Tax' => $this->tax->value,
            'TaxSum' => Money::val($this->taxSum),
            'Department' => $this->department,
            'SignMethodCalculation' => self::enumInt($this->signMethodCalculation),
            'SignCalculationObject' => self::enumInt($this->signCalculationObject),
            'MeasureOfQuantity' => self::enumInt($this->measureOfQuantity),
            'ExciseAmount' => Money::val($this->exciseAmount),
            'CountryOfOrigin' => $this->countryOfOrigin,
            'CustomsDeclaration' => $this->customsDeclaration,
            'SignSubjectCalculationAgent' => self::enumInt($this->agentSign),
            'AgentData' => $this->buildAgent(),
            'Vendor' => $this->buildVendor(),
            'MarkingCode' => $this->markingCode,
            'FractionalQuantity' => $this->buildFractional(),
            'GoodCodeData' => $this->buildGoodCode(),
            'IndustryAttribute' => $this->buildIndustry(),
            'AdditionalAttribute' => $this->additionalAttribute,
        ];
    }

    /** Нормализует enum-или-null в int (или null). */
    private static function enumInt(?\BackedEnum $value): ?int
    {
        return $value === null ? null : (int) $value->value;
    }

    /** @return array<string,mixed>|null */
    private function buildAgent(): ?array
    {
        if (($this->payingAgentOperation ?? '') === ''
            && ($this->payingAgentPhone === null || $this->payingAgentPhone === [])
            && ($this->receivePaymentsOperatorPhone === null || $this->receivePaymentsOperatorPhone === [])
            && ($this->moneyTransferOperatorPhone === null || $this->moneyTransferOperatorPhone === [])
            && ($this->moneyTransferOperatorName ?? '') === ''
            && ($this->moneyTransferOperatorAddress ?? '') === ''
            && ($this->moneyTransferOperatorVatin ?? '') === ''
        ) {
            return null;
        }

        return (new Agent(
            payingAgentOperation: $this->payingAgentOperation,
            payingAgentPhone: $this->payingAgentPhone,
            receivePaymentsOperatorPhone: $this->receivePaymentsOperatorPhone,
            moneyTransferOperatorPhone: $this->moneyTransferOperatorPhone,
            moneyTransferOperatorName: $this->moneyTransferOperatorName,
            moneyTransferOperatorAddress: $this->moneyTransferOperatorAddress,
            moneyTransferOperatorVatin: $this->moneyTransferOperatorVatin,
        ))->toArray();
    }

    /** @return array<string,mixed>|null */
    private function buildVendor(): ?array
    {
        if (($this->vendorName ?? '') === ''
            && ($this->vendorVatin ?? '') === ''
            && ($this->vendorPhones === null || $this->vendorPhones === [])
        ) {
            return null;
        }

        return (new Vendor(
            name: $this->vendorName,
            phones: $this->vendorPhones,
            vatin: $this->vendorVatin,
        ))->toArray();
    }

    /** @return array<string,mixed>|null */
    private function buildIndustry(): ?array
    {
        if (($this->industryIdentifierFoiv ?? '') === ''
            && ($this->industryAttributeDocumentDate ?? '') === ''
            && ($this->industryAttributeDocumentNumber ?? '') === ''
            && ($this->industryAttributeValue ?? '') === ''
        ) {
            return null;
        }

        return (new Industry(
            identifierFoiv: $this->industryIdentifierFoiv,
            documentDate: $this->industryAttributeDocumentDate,
            documentNumber: $this->industryAttributeDocumentNumber,
            attributeValue: $this->industryAttributeValue,
        ))->toArray();
    }

    /** @return array<string,mixed>|null */
    private function buildFractional(): ?array
    {
        if ($this->fractionalQuantityNumerator <= 0 || $this->fractionalQuantityDenominator <= 0) {
            return null;
        }

        return (new FractionalQuantity(
            numerator: $this->fractionalQuantityNumerator,
            denominator: $this->fractionalQuantityDenominator,
        ))->toArray();
    }

    /** @return array<string,mixed>|null */
    private function buildGoodCode(): ?array
    {
        $code = new CommodityNomenclatureCode(
            markingCode: $this->goodCodeMarkingCode,
            gtin: $this->goodCodeGtin,
            stampType: $this->goodCodeStampType,
            stamp: $this->goodCodeStamp,
            serialNumber: $this->goodCodeSerialNumber,
            barcode: $this->goodCodeBarcode,
            notIdentified: $this->goodCodeNotIdentified,
            ean8: $this->goodCodeEan8,
            ean13: $this->goodCodeEan13,
            itf14: $this->goodCodeItf14,
            gs10: $this->goodCodeGs10,
            gs1m: $this->goodCodeGs1m,
            kmk: $this->goodCodeKmk,
            mi: $this->goodCodeMi,
            egais20: $this->goodCodeEgais20,
            egais30: $this->goodCodeEgais30,
            f1: $this->goodCodeF1,
            f2: $this->goodCodeF2,
            f3: $this->goodCodeF3,
            f4: $this->goodCodeF4,
            f5: $this->goodCodeF5,
            f6: $this->goodCodeF6,
        );

        return $code->isEmpty() ? null : $code->toArray();
    }
}
