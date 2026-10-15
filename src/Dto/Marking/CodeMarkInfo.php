<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Marking;

use Skkm\Connector\Support\Reader;

/**
 * Сведения о коде маркировки (результат проверки).
 */
final class CodeMarkInfo
{
    /**
     * @param int[] $groupIds
     * @param string[] $ogvs
     */
    public function __construct(
        /** Полный код маркировки (КиЗ). */
        public readonly string $cis,
        /** Признак валидности структуры кода. */
        public readonly bool $valid,
        /** Код маркировки без крипто-подписи. */
        public readonly string $printView,
        /** Идентификаторы товарных групп. */
        public readonly array $groupIds,
        /** Результат криптографической проверки кода. */
        public readonly bool $verified,
        /** Признак статуса «В обороте». */
        public readonly bool $realizable,
        /** Признак нанесения кода на упаковку. */
        public readonly bool $utilised,
        /** Признак наличия кода в ГИС МТ. */
        public readonly bool $found,
        /** Код ошибки проверки. */
        public readonly int $errorCode,
        /** Сообщение об ошибке. */
        public readonly string $message,
        /** Признак старта прослеживаемости в товарной группе. */
        public readonly bool $isTracking,
        /** Признак того, что товар с данным кодом уже продан. */
        public readonly bool $sold,
        /** Код товара (GTIN). */
        public readonly string $gtin,
        /** Тип упаковки. */
        public readonly string $packageType,
        /** ИНН производителя. */
        public readonly string $producerInn,
        /** Признак нахождения продукции в «серой зоне». */
        public readonly bool $grayZone,
        /** Признак блокировки кода по решению ОГВ. */
        public readonly bool $isBlocked,
        /** Признак некорректного (незарегистрированного) GTIN. */
        public readonly bool $isGreyGtin,
        /** Органы государственной власти, установившие блокировку. */
        public readonly array $ogvs,
        /** Ёмкость КИГУ (количество потенциальных вложений). */
        public readonly int $packageQuantity,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            cis: $r->string('Cis'),
            valid: $r->bool('Valid'),
            printView: $r->string('PrintView'),
            groupIds: $r->intList('GroupIds'),
            verified: $r->bool('Verified'),
            realizable: $r->bool('Realizable'),
            utilised: $r->bool('Utilised'),
            found: $r->bool('Found'),
            errorCode: $r->int('ErrorCode'),
            message: $r->string('Message'),
            isTracking: $r->bool('IsTracking'),
            sold: $r->bool('Sold'),
            gtin: $r->string('Gtin'),
            packageType: $r->string('PackageType'),
            producerInn: $r->string('ProducerInn'),
            grayZone: $r->bool('GrayZone'),
            isBlocked: $r->bool('IsBlocked'),
            isGreyGtin: $r->bool('IsGreyGtin'),
            ogvs: $r->stringList('Ogvs'),
            packageQuantity: $r->int('PackageQuantity'),
        );
    }
}
