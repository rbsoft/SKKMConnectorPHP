<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Positions;

/**
 * Штрихкод. Оборачивается в ключ Barcode.
 */
final class BarcodeLine extends Position
{
    public function __construct(
        /** Тип штрихкода. */
        public string $type = '',
        
        /** Значение штрихкода. */
        public string $barcode = '',
        
        /** Значение штрихкода в Base64. */
        public ?string $valueBase64 = null,
        
        /** Выравнивание штрихкода. */
        public ?string $alignment = null,
    ) {
    }

    public function toApiPosition(): array
    {
        return [
            'Barcode' => [
                'Type' => $this->type,
                'Barcode' => $this->barcode,
                'ValueBase64' => $this->valueBase64,
                'Alignment' => $this->alignment,
            ],
        ];
    }
}
