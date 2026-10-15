<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Dto\Enums\MeasureOfQuantity;
use Skkm\Connector\Dto\Enums\SignCalculationObject;
use Skkm\Connector\Dto\Enums\SignMethodCalculation;
use Skkm\Connector\Dto\Positions\Industry;
use Skkm\Connector\Support\Reader;

/**
 * Позиция сохранённого чека.
 *
 * Вычисляемые свойства-обёртки (как в C#):
 *
 * @property-read ?SignMethodCalculation $signMethodCalculation Признак способа расчёта (из paymentMode).
 * @property-read ?SignCalculationObject $signCalculationObject Признак предмета расчёта (из itemType).
 * @property-read ?string $markingCode Код маркировки (из GoodCodeData, иначе верхнеуровневый).
 * @property-read ?string $industryIdentifierFoiv Отраслевой реквизит: идентификатор ФОИВ.
 * @property-read ?string $industryDocumentDate Отраслевой реквизит: дата документа-основания.
 * @property-read ?string $industryDocumentNumber Отраслевой реквизит: номер документа-основания.
 * @property-read ?string $industryAttributeValue Отраслевой реквизит: значение.
 * @property-read bool $imcCheckFlag Признак проверки КМ.
 * @property-read bool $imcCheckResult Результат проверки КМ.
 * @property-read bool $imcStatusInfo Статус информации о КМ (ОК).
 * @property-read bool $imcEstimatedStatusCorrect Планируемый статус КМ корректен.
 */
final class CheckItem
{
    public function __construct(
        /** Название. */
        public readonly ?string $name,
        /** Количество товара. */
        public readonly float $quantity,
        /** Цена позиции. */
        public readonly float $price,
        /** Сумма с учётом скидки. */
        public readonly float $sum,
        /** Отдел. */
        public readonly ?int $department,
        /** Фискальный режим. */
        public readonly bool $isFiscal,
        /** Ставка НДС. */
        public readonly int $taxValue,
        /** Сумма НДС. */
        public readonly float $taxSum,
        /** Признак способа расчёта */
        public readonly int $paymentMode,
        /** Признак предмета расчёта (тег 1030 / 1212). */
        public readonly int $itemType,
        /** Сумма акциза с учётом копеек, включённая в стоимость предмета расчёта. */
        public readonly ?float $exciseAmount,
        /** Мера количества предмета расчёта (тег 2108) */
        public readonly ?MeasureOfQuantity $measureOfQuantity,
        /** Скидка (>0) или наценка (<0). */
        public readonly float $discountInfoValue,
        /** Дополнительный реквизит предмета расчёта. */
        public readonly ?string $additionalAttribute,
        /** Код маркировки верхнего уровня (JSON: MarkingCode). */
        public readonly ?string $markingCodeRaw = null,
        /** Код товара. */
        public readonly ?string $productCode = null,
        /** Код товара (маркировки). */
        public readonly ?GoodCodeData $goodCodeData = null,
        /** Отраслевой реквизит позиции. */
        public readonly ?Industry $industryAttribute = null,
        /** Параметры проверки кода маркировки позиции. */
        public readonly ?ImcParams $imcParams = null,
    ) {
    }

    /** Код маркировки: из GoodCodeData, иначе верхнеуровневый. */
    public function markingCode(): ?string
    {
        if ($this->goodCodeData !== null && $this->goodCodeData->markingCode !== null) {
            return $this->goodCodeData->markingCode;
        }

        return $this->markingCodeRaw;
    }

    /** Вычисляемые свойства-обёртки (как в C#). */
    public function __get(string $name): mixed
    {
        $icr = $this->imcParams !== null ? $this->imcParams->itemInfoCheckResult : null;

        return match ($name) {
            'signMethodCalculation' => SignMethodCalculation::tryFrom($this->paymentMode),
            'signCalculationObject' => SignCalculationObject::tryFrom($this->itemType),
            'markingCode' => $this->markingCode(),
            'industryIdentifierFoiv' => $this->industryAttribute !== null ? $this->industryAttribute->identifierFoiv : null,
            'industryDocumentDate' => $this->industryAttribute !== null ? $this->industryAttribute->documentDate : null,
            'industryDocumentNumber' => $this->industryAttribute !== null ? $this->industryAttribute->documentNumber : null,
            'industryAttributeValue' => $this->industryAttribute !== null ? $this->industryAttribute->attributeValue : null,
            'imcCheckFlag' => $icr !== null && $icr->imcCheckFlag,
            'imcCheckResult' => $icr !== null && $icr->imcCheckResult,
            'imcStatusInfo' => $icr !== null && $icr->imcStatusInfo,
            'imcEstimatedStatusCorrect' => $icr !== null && $icr->imcEstimatedStatusCorrect,
            default => throw new \LogicException('Undefined property: ' . self::class . '::$' . $name),
        };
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
            measureOfQuantity: $r->raw('MeasureOfQuantity') === null ? null : MeasureOfQuantity::tryFrom($r->int('MeasureOfQuantity')),
            discountInfoValue: $r->float('DiscountInfoValue'),
            additionalAttribute: $r->str('AdditionalAttribute'),
            markingCodeRaw: $r->str('MarkingCode'),
            productCode: $r->str('ProductCode'),
            goodCodeData: $r->obj('GoodCodeData', GoodCodeData::fromArray(...)),
            industryAttribute: $r->obj('IndustryAttribute', Industry::fromArray(...)),
            imcParams: $r->obj('ImcParams', ImcParams::fromArray(...)),
        );
    }
}
