<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Dto\DtoInterface;
use Skkm\Connector\Dto\Enums\PictureAlignment;
use Skkm\Connector\Support\EnumValue;
use Skkm\Connector\Support\Reader;

/**
 * Элемент списка изображений на сервере. Также используется как строка шаблона.
 */
final class Picture implements DtoInterface
{
    public function __construct(
        /** Название изображения. */
        public readonly ?string $pictureName,
        /** Выравнивание (enum PictureAlignment). */
        public readonly PictureAlignment $alignment,
        /** Изображение в Base64. */
        public readonly ?string $pictureBase64,
        /** Ширина при печати, в точках. */
        public readonly ?int $width,
        /** Высота при печати, в точках. */
        public readonly ?int $height,
        /** Номер первой строки печати изображения. */
        public readonly ?int $startLineNumber = null,
        /** Номер последней строки печати изображения. */
        public readonly ?int $endLineNumber = null,
        /** Изображение загружено в память ККТ. */
        public readonly ?bool $isUploaded = null,
        /** Изображение перезаписывается в памяти ККТ. */
        public readonly ?bool $override = null,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            pictureName: $r->str('PictureName'),
            alignment: PictureAlignment::tryFrom($r->int('Alignment')) ?? PictureAlignment::Center,
            pictureBase64: $r->str('PictureBase64'),
            width: $r->raw('Width') === null ? null : $r->int('Width'),
            height: $r->raw('Height') === null ? null : $r->int('Height'),
            startLineNumber: $r->raw('StartLineNumber') === null ? null : $r->int('StartLineNumber'),
            endLineNumber: $r->raw('EndLineNumber') === null ? null : $r->int('EndLineNumber'),
            isUploaded: $r->raw('IsUploaded') === null ? null : $r->bool('IsUploaded'),
            override: $r->raw('Override') === null ? null : $r->bool('Override'),
        );
    }

    public function toArray(): array
    {
        return [
            'PictureName' => $this->pictureName,
            'Alignment' => EnumValue::int($this->alignment),
            'PictureBase64' => $this->pictureBase64,
            'Width' => $this->width,
            'Height' => $this->height,
        ];
    }
}
