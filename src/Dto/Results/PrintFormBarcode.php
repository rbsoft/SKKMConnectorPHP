<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Dto\DtoInterface;
use Skkm\Connector\Support\Reader;

/**
 * Штрихкод в печатной форме / шаблоне. Вход и выход.
 */
final class PrintFormBarcode implements DtoInterface
{
    public function __construct(
        public ?string $type = null,
        public ?string $value = null,
        public ?string $pictureBase64 = null,
        public int $printText = 0,
        public int $height = 0,
        public int $barWidth = 0,
    ) {
    }

    public function toArray(): array
    {
        return [
            'Type' => $this->type,
            'Value' => $this->value,
            'PictureBase64' => $this->pictureBase64,
            'PrintText' => $this->printText,
            'Height' => $this->height,
            'BarWidth' => $this->barWidth,
        ];
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            type: $r->str('Type'),
            value: $r->str('Value'),
            pictureBase64: $r->str('PictureBase64'),
            printText: $r->int('PrintText'),
            height: $r->int('Height'),
            barWidth: $r->int('BarWidth'),
        );
    }
}
