<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Templates;

use Skkm\Connector\Dto\DtoInterface;
use Skkm\Connector\Dto\Positions\SeparatorLine;
use Skkm\Connector\Dto\Results\Picture;
use Skkm\Connector\Dto\Results\PrintFormBarcode;
use Skkm\Connector\Support\Reader;

/**
 * Строка печатного шаблона
 */
final class PrintLine implements DtoInterface
{
    public function __construct(
        /** Тип: 0 фиск., 1 текст, 2 штрихкод, 3 картинка, 4 линия. */
        public int $type = 1,
        public int $width = 0,
        public int $scale = 0,
        public ?string $line = null,
        public ?string $lineRight = null,
        public int $alignment = 0,
        public int $font = 0,
        public bool $wrap = true,
        public ?PrintFormBarcode $barcode = null,
        public ?SeparatorLine $separatorLine = null,
        public ?Picture $picture = null,
    ) {
    }

    public function toArray(): array
    {
        return [
            'Type' => $this->type,
            'Width' => $this->width,
            'Scale' => $this->scale,
            'Line' => $this->line,
            'LineRight' => $this->lineRight,
            'Alignment' => $this->alignment,
            'Font' => $this->font,
            'Wrap' => $this->wrap,
            'Barcode' => $this->barcode?->toArray(),
            'SeparatorLine' => $this->separatorLine?->toLineArray(),
            'Picture' => $this->picture?->toArray(),
        ];
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            type: $r->int('Type', 1),
            width: $r->int('Width'),
            scale: $r->int('Scale'),
            line: $r->str('Line'),
            lineRight: $r->str('LineRight'),
            alignment: $r->int('Alignment'),
            font: $r->int('Font'),
            wrap: $r->bool('Wrap', true),
            barcode: $r->obj('Barcode', PrintFormBarcode::fromArray(...)),
            separatorLine: $r->obj('SeparatorLine', SeparatorLine::fromArray(...)),
            picture: $r->obj('Picture', Picture::fromArray(...)),
        );
    }
}
