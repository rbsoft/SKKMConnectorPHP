<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Dto\DtoInterface;
use Skkm\Connector\Support\Reader;

/**
 * Элемент списка изображений на сервере. Также используется как строка шаблона.
 */
final class Picture implements DtoInterface
{
    public function __construct(
        /** Название изображения. */
        public readonly ?string $pictureName,
        /** Выравнивание: 1 — слева, 2 — центр, 3 — справа. */
        public readonly int $alignment,
        /** Изображение в Base64. */
        public readonly ?string $pictureBase64,
        /** Ширина при печати, в точках. */
        public readonly ?int $width,
        /** Высота при печати, в точках. */
        public readonly ?int $height,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            pictureName: $r->str('PictureName'),
            alignment: $r->int('Alignment'),
            pictureBase64: $r->str('PictureBase64'),
            width: $r->raw('Width') === null ? null : $r->int('Width'),
            height: $r->raw('Height') === null ? null : $r->int('Height'),
        );
    }

    public function toArray(): array
    {
        return [
            'PictureName' => $this->pictureName,
            'Alignment' => $this->alignment,
            'PictureBase64' => $this->pictureBase64,
            'Width' => $this->width,
            'Height' => $this->height,
        ];
    }
}
