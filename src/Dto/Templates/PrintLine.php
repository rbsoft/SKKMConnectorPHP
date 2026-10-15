<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Templates;

use Skkm\Connector\Dto\DtoInterface;
use Skkm\Connector\Dto\Enums\PrintAlignment;
use Skkm\Connector\Dto\Enums\PrintFont;
use Skkm\Connector\Dto\Enums\PrintLineType;
use Skkm\Connector\Dto\Positions\SeparatorLine;
use Skkm\Connector\Dto\Results\Picture;
use Skkm\Connector\Dto\Results\PrintFormBarcode;
use Skkm\Connector\Support\EnumValue;
use Skkm\Connector\Support\Reader;

/**
 * Строка печатного шаблона
 */
final class PrintLine implements DtoInterface
{
    public function __construct(
        /** Тип строки (enum PrintLineType). */
        public PrintLineType $type = PrintLineType::Text,
        /** Ширина. Если не указано — 0 (по содержимому). */
        public int $width = 0,
        /** Масштаб в процентах. По умолчанию — 100%. */
        public int $scale = 0,
        /** Текст строки (левая часть). */
        public ?string $line = null,
        /** Текст строки (правая часть). */
        public ?string $lineRight = null,
        /** Выравнивание (enum PrintAlignment). */
        public PrintAlignment $alignment = PrintAlignment::Left,
        /** Шрифт (enum PrintFont). */
        public PrintFont $font = PrintFont::Normal,
        /** Перенос строк: false — строка обрезается; true — переносится. Если не указано — true. */
        public bool $wrap = true,
        /** Штрихкод. */
        public ?PrintFormBarcode $barcode = null,
        /** Разделительная линия. */
        public ?SeparatorLine $separatorLine = null,
        /** Изображение. */
        public ?Picture $picture = null,
    ) {
    }

    public function toArray(): array
    {
        return [
            'Type' => EnumValue::int($this->type),
            'Width' => $this->width,
            'Scale' => $this->scale,
            'Line' => $this->line,
            'LineRight' => $this->lineRight,
            'Alignment' => EnumValue::int($this->alignment),
            'Font' => EnumValue::int($this->font),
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
            type: PrintLineType::tryFrom($r->int('Type', 1)) ?? PrintLineType::Text,
            width: $r->int('Width'),
            scale: $r->int('Scale'),
            line: $r->str('Line'),
            lineRight: $r->str('LineRight'),
            alignment: PrintAlignment::tryFrom($r->int('Alignment')) ?? PrintAlignment::Left,
            font: PrintFont::tryFrom($r->int('Font')) ?? PrintFont::Normal,
            wrap: $r->bool('Wrap', true),
            barcode: $r->obj('Barcode', PrintFormBarcode::fromArray(...)),
            separatorLine: $r->obj('SeparatorLine', SeparatorLine::fromArray(...)),
            picture: $r->obj('Picture', Picture::fromArray(...)),
        );
    }
}
