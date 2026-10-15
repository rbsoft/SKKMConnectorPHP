<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Dto\Enums\PrintAlignment;
use Skkm\Connector\Dto\Enums\PrintFont;
use Skkm\Connector\Dto\Enums\PrintLineType;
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
        /** Тип строки (enum PrintLineType). */
        public readonly PrintLineType $type,
        /** Текст строки (левая часть). */
        public readonly ?string $line,
        /** Текст строки (правая часть). */
        public readonly ?string $lineRight,
        /** Выравнивание (enum PrintAlignment). */
        public readonly PrintAlignment $alignment,
        /** Шрифт (enum PrintFont). */
        public readonly PrintFont $font,
        /** Признак, что шрифт задан явно во входящих данных или при создании строки. */
        public readonly bool $isFontSpecified,
        /** Ширина. Если не указано — 0 (по содержимому). */
        public readonly int $width,
        /** Масштаб. Если не указано — 100%. */
        public readonly int $scale,
        /** Признак переноса строк: false — строка обрезается; true — переносится. Если не указано — true. */
        public readonly bool $wrap,
        /** Разделительная линия. */
        public readonly ?SeparatorLine $separatorLine,
        /** Изображение. */
        public readonly ?Picture $picture,
        /** Штрихкод. */
        public readonly ?PrintFormBarcode $barcode,
        /** Строки, выводимые справа или слева от штрихкода. */
        public readonly array $barcodeLines,
        /** Признак создания строки из печатного шаблона. */
        public readonly bool $isCreateFromTemplate,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            type: PrintLineType::tryFrom($r->int('Type')) ?? PrintLineType::Fiscal,
            line: $r->str('Line'),
            lineRight: $r->str('LineRight'),
            alignment: PrintAlignment::tryFrom($r->int('Alignment')) ?? PrintAlignment::Left,
            font: PrintFont::tryFrom($r->int('Font')) ?? PrintFont::Normal,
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
