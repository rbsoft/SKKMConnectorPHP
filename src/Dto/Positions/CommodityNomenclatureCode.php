<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Positions;

/**
 * Код товарной номенклатуры позиции (wire: GoodCodeData).
 * Собирается из плоских полей GoodCode* позиции FiscalLine.
 */
final class CommodityNomenclatureCode
{
    public function __construct(
        /** Код контрольной марки в кодировке Base64. */
        public ?string $markingCode = null,
        /** GTIN. */
        public ?string $gtin = null,
        /** Тип маркировки: "02" — мех, "05" — табак, "1520" — обувь. */
        public ?string $stampType = null,
        /** КиЗ. */
        public ?string $stamp = null,
        /** Серийный номер. */
        public ?string $serialNumber = null,
        /** Штрихкод. */
        public ?string $barcode = null,
        /** Код неидентифицированного формата в кодировке Base64. */
        public ?string $notIdentified = null,
        /** EAN-8 в кодировке Base64. */
        public ?string $ean8 = null,
        /** EAN-13 в кодировке Base64. */
        public ?string $ean13 = null,
        /** ITF-14 в кодировке Base64. */
        public ?string $itf14 = null,
        /** GS10 (без маркировки) в кодировке Base64. */
        public ?string $gs10 = null,
        /** GS1 (с маркировкой) в кодировке Base64. */
        public ?string $gs1m = null,
        /** Короткий код маркировки в кодировке Base64. */
        public ?string $kmk = null,
        /** КиЗ мехового изделия. */
        public ?string $mi = null,
        /** ЕГАИС-2.0 в кодировке Base64. */
        public ?string $egais20 = null,
        /** ЕГАИС-3.0 в кодировке Base64. */
        public ?string $egais30 = null,
        /** Код формата Ф.1 в кодировке Base64. */
        public ?string $f1 = null,
        /** Код формата Ф.2 в кодировке Base64. */
        public ?string $f2 = null,
        /** Код формата Ф.3 в кодировке Base64. */
        public ?string $f3 = null,
        /** Код формата Ф.4 в кодировке Base64. */
        public ?string $f4 = null,
        /** Код формата Ф.5 в кодировке Base64. */
        public ?string $f5 = null,
        /** Код формата Ф.6 в кодировке Base64. */
        public ?string $f6 = null,
    ) {
    }

    /** Все поля пусты — объект не нужно сериализовать. */
    public function isEmpty(): bool
    {
        foreach (get_object_vars($this) as $value) {
            if ($value !== null && $value !== '') {
                return false;
            }
        }

        return true;
    }

    /** @return array<string,mixed> */
    public function toArray(): array
    {
        $map = [
            'MarkingCode' => $this->markingCode,
            'Gtin' => $this->gtin,
            'StampType' => $this->stampType,
            'Stamp' => $this->stamp,
            'SerialNumber' => $this->serialNumber,
            'Barcode' => $this->barcode,
            'NotIdentified' => $this->notIdentified,
            'EAN8' => $this->ean8,
            'EAN13' => $this->ean13,
            'ITF14' => $this->itf14,
            'GS10' => $this->gs10,
            'GS1M' => $this->gs1m,
            'KMK' => $this->kmk,
            'MI' => $this->mi,
            'EGAIS20' => $this->egais20,
            'EGAIS30' => $this->egais30,
            'F1' => $this->f1,
            'F2' => $this->f2,
            'F3' => $this->f3,
            'F4' => $this->f4,
            'F5' => $this->f5,
            'F6' => $this->f6,
        ];

        return array_filter($map, static fn ($v) => $v !== null && $v !== '');
    }
}
