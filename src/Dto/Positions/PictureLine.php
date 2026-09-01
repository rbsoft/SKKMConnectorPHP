<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Positions;

/**
 * Изображение. Оборачивается в ключ Picture.
 */
final class PictureLine extends Position
{
    public function __construct(
        /** Изображение в Base64. */
        public string $value = '',
        
        /** Выравнивание изображения (по умолчанию 2 — по центру). */
        public int $alignment = 2,
        
        /** Ширина изображения. */
        public ?int $width = null,
        
        /** Высота изображения. */
        public ?int $height = null,
    ) {
    }

    public function toApiPosition(): array
    {
        return [
            'Picture' => [
                'Value' => $this->value,
                'Alignment' => $this->alignment,
                'Width' => $this->width,
                'Height' => $this->height,
            ],
        ];
    }
}
