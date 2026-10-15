<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Positions;

use Skkm\Connector\Dto\Enums\PictureAlignment;
use Skkm\Connector\Support\EnumValue;

/**
 * Изображение в чеке:
 *
 * - Value — Картинка в Base64
 * - Alignment — Выравнивание (enum PictureAlignment)
 * - Width / Height — Размер (при необходимости)
 */
final class PictureLine extends Position
{
    public function __construct(
        /** Изображение в Base64. */
        public string $value = '',

        /** Выравнивание изображения (enum PictureAlignment). */
        public PictureAlignment $alignment = PictureAlignment::Center,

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
                'Alignment' => EnumValue::int($this->alignment),
                'Width' => $this->width,
                'Height' => $this->height,
            ],
        ];
    }
}
