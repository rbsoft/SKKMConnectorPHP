<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Dto\Positions\SeparatorLine;
use Skkm\Connector\Support\Reader;

/**
 * Строка печатной формы документа (ответ task/form).
 */
final class PrintFormLine
{
    /**
     * @param string[] $barcodeLines
     */
    public function __construct(
        public readonly int $type,
        public readonly ?string $line,
        public readonly ?string $lineRight,
        public readonly int $alignment,
        public readonly int $font,
        public readonly bool $isFontSpecified,
        public readonly int $width,
        public readonly int $scale,
        public readonly bool $wrap,
        public readonly ?SeparatorLine $separatorLine,
        public readonly ?Picture $picture,
        public readonly ?PrintFormBarcode $barcode,
        public readonly array $barcodeLines,
        public readonly bool $isCreateFromTemplate,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            type: $r->int('Type'),
            line: $r->str('Line'),
            lineRight: $r->str('LineRight'),
            alignment: $r->int('Alignment'),
            font: $r->int('Font'),
            isFontSpecified: $r->bool('IsFontSpecified'),
            width: $r->int('Width'),
            scale: $r->int('Scale'),
            wrap: $r->bool('Wrap'),
            separatorLine: $r->obj('SeparatorLine', SeparatorLine::fromArray(...)),
            picture: $r->obj('Picture', Picture::fromArray(...)),
            barcode: $r->obj('Barcode', PrintFormBarcode::fromArray(...)),
            barcodeLines: $r->stringList('BarcodeLines'),
            isCreateFromTemplate: $r->bool('IsCreateFromTemplate'),
        );
    }
}
