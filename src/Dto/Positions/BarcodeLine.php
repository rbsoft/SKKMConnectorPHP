<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Positions;

use Skkm\Connector\Dto\Enums\BarcodePrintText;
use Skkm\Connector\Dto\Enums\BarcodeType;
use Skkm\Connector\Dto\Enums\PrintAlignment;

/**
 * Строка штрихкода в чеке:
 *
 * - Type — Тип штрихкода (enum BarcodeType, на проводе имя: "QR", "EAN13" …)
 * - Value — Значение
 * - Alignment — Выравнивание (enum PrintAlignment)
 * - Height / BarWidth — Размеры в точках
 * - PrintText — Печать текста штрихкода (enum BarcodePrintText)
 */
final class BarcodeLine extends Position
{
    public function __construct(
        /** Тип штрихкода (enum BarcodeType). */
        public BarcodeType $type = BarcodeType::QR,
        /** Значение штрихкода (JSON: Value). */
        public string $barcode = '',
        /** Значение штрихкода в Base64. */
        public ?string $valueBase64 = null,
        /** Выравнивание (enum PrintAlignment). Если не задано — по центру. */
        public ?PrintAlignment $alignment = null,
        /** Высота штрихкода в точках (0 — по умолчанию устройства). */
        public int $height = 0,
        /** Ширина штриха в точках (0 — по умолчанию устройства). */
        public int $barWidth = 0,
        /** Печать текста штрихкода (enum BarcodePrintText, только для одномерных). */
        public BarcodePrintText $printText = BarcodePrintText::None,
    ) {
    }

    public function toApiPosition(): array
    {
        return [
            'Barcode' => [
                'Type' => $this->type->name,
                'Value' => $this->barcode,
                'ValueBase64' => $this->valueBase64,
                'Alignment' => $this->alignment === null ? null : strtolower($this->alignment->name),
                'Height' => $this->height,
                'BarWidth' => $this->barWidth,
                'PrintText' => $this->printText->value,
            ],
        ];
    }
}
