<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Positions;

use Skkm\Connector\Dto\DtoInterface;

/**
 * Код товарной номенклатуры (данные кода маркировки)
 */
final class Marking implements DtoInterface
{
    public function __construct(
        /** GTIN. */
        public ?string $gtin = null,
        
        /** Тип маркировки ("02" мех, "05" табак, "1520" обувь). */
        public ?string $stampType = null,
        
        /** Контрольный идентификационный знак (КиЗ). */
        public ?string $stamp = null,
        
        /** Серийный номер. */
        public ?string $serialNumber = null,
        
        /** Код контрольной марки (Base64). JSON: MarkingCode. */
        public ?string $code = null,
        
        /** Штрихкод. */
        public ?string $barcode = null,
        
        /** Тип (группа) товара. */
        public ?string $commodityGroup = null,
        
        /** Код товара неидентифицированного формата (Base64). */
        public ?string $notIdentified = null,
        
        /** EAN-8 (Base64). */
        public ?string $ean8 = null,
        
        /** EAN-13 (Base64). */
        public ?string $ean13 = null,
        
        /** ITF-14 (Base64). */
        public ?string $itf14 = null,
        
        /** GS1, товар не подлежит маркировке (Base64). JSON: GS10. */
        public ?string $gs10 = null,
        
        /** GS1, товар подлежит маркировке (Base64). JSON: GS1M. */
        public ?string $gs1m = null,
        
        /** Короткий код маркировки (Base64). JSON: KMK. */
        public ?string $kmk = null,
        
        /** КиЗ мехового изделия. JSON: MI. */
        public ?string $mi = null,
        
        /** ЕГАИС-2.0 (Base64). */
        public ?string $egais20 = null,
        
        /** ЕГАИС-3.0 (Base64). */
        public ?string $egais30 = null,
        
        /** Ф.1 (Base64). */
        public ?string $f1 = null,
        
        /** Ф.2 (Base64). */
        public ?string $f2 = null,
        
        /** Ф.3 (Base64). */
        public ?string $f3 = null,
        
        /** Ф.4 (Base64). */
        public ?string $f4 = null,
        
        /** Ф.5 (Base64). */
        public ?string $f5 = null,
        
        /** Ф.6 (Base64). */
        public ?string $f6 = null,
    ) {
    }

    public function toArray(): array
    {
        return [
            'Gtin' => $this->gtin,
            'StampType' => $this->stampType,
            'Stamp' => $this->stamp,
            'SerialNumber' => $this->serialNumber,
            'MarkingCode' => $this->code,
            'Barcode' => $this->barcode,
            'CommodityGroup' => $this->commodityGroup,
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
    }
}
