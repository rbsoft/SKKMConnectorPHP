<?php

declare(strict_types=1);

namespace Skkm\Connector\Facade;

use Skkm\Connector\Dto\Enums\BarcodePrintText;
use Skkm\Connector\Dto\Enums\BarcodeType;
use Skkm\Connector\Dto\Enums\LineStyle;
use Skkm\Connector\Dto\Enums\PictureAlignment;
use Skkm\Connector\Dto\Enums\PrintAlignment;
use Skkm\Connector\Dto\Enums\PrintFont;
use Skkm\Connector\Dto\Enums\PrintLineType;
use Skkm\Connector\Dto\Results\PrintFormLine;
use Skkm\Connector\Dto\Templates\PrintLine as TemplatePrintLine;

/**
 * Плоское представление одной строки печати — печатной формы или печатного шаблона.
 * Обёртка только для чтения поверх PrintFormLine: разворачивает SeparatorLine/Barcode/Picture.
 */
final class PrintLine
{
    /** Тип строки. */
    public readonly PrintLineType $type;
    /** Текст строки (левая часть). */
    public readonly ?string $line;
    /** Текст строки (правая часть). */
    public readonly ?string $lineRight;
    /** Выравнивание. */
    public readonly PrintAlignment $alignment;
    /** Шрифт. */
    public readonly PrintFont $font;
    /** Шрифт задан явно. */
    public readonly bool $isFontSpecified;
    /** Ширина. */
    public readonly int $width;
    /** Масштаб, %. */
    public readonly int $scale;
    /** Перенос строки. */
    public readonly bool $wrap;
    /** Строка создана из печатного шаблона. */
    public readonly bool $isCreateFromTemplate;

    /** Стиль разделительной линии (если строка — разделитель). */
    public readonly ?LineStyle $separatorLineStyle;

    /** Тип штрихкода (если строка — штрихкод). */
    public readonly BarcodeType|string|null $barcodeType;
    /** Значение штрихкода. */
    public readonly ?string $barcodeValue;
    /** Изображение штрихкода в Base64. */
    public readonly ?string $barcodePictureBase64;
    /** Способ печати текста штрихкода. */
    public readonly ?BarcodePrintText $barcodePrintText;
    /** Высота штрихкода, точек. */
    public readonly int $barcodeHeight;
    /** Ширина штриха, точек. */
    public readonly int $barcodeBarWidth;
    /**
     * Строки, выводимые рядом со штрихкодом.
     *
     * @var string[]
     */
    public readonly array $barcodeLines;

    /** Название изображения (если строка — картинка). */
    public readonly ?string $pictureName;
    /** Выравнивание изображения. */
    public readonly ?PictureAlignment $pictureAlignment;
    /** Изображение в Base64. */
    public readonly ?string $pictureBase64;
    /** Ширина изображения, точек. */
    public readonly int $pictureWidth;
    /** Высота изображения, точек. */
    public readonly int $pictureHeight;
    /** Номер строки начала изображения. */
    public readonly ?int $pictureStartLineNumber;
    /** Номер строки конца изображения. */
    public readonly ?int $pictureEndLineNumber;
    /** Изображение уже загружено на устройство. */
    public readonly ?bool $pictureIsUploaded;
    /** Перезаписать ранее загруженное изображение. */
    public readonly ?bool $pictureOverride;

    public function __construct(PrintFormLine|TemplatePrintLine $source)
    {
        if ($source instanceof TemplatePrintLine) {
            $source = new PrintFormLine(
                type: $source->type,
                line: $source->line,
                lineRight: $source->lineRight,
                alignment: $source->alignment,
                font: $source->font,
                isFontSpecified: false,
                width: $source->width,
                scale: $source->scale,
                wrap: $source->wrap,
                separatorLine: $source->separatorLine,
                picture: $source->picture,
                barcode: $source->barcode,
                barcodeLines: [],
                isCreateFromTemplate: true,
            );
        }

        $this->type = $source->type;
        $this->line = $source->line;
        $this->lineRight = $source->lineRight;
        $this->alignment = $source->alignment;
        $this->font = $source->font;
        $this->isFontSpecified = $source->isFontSpecified;
        $this->width = $source->width;
        $this->scale = $source->scale;
        $this->wrap = $source->wrap;
        $this->isCreateFromTemplate = $source->isCreateFromTemplate;

        $this->separatorLineStyle = $source->separatorLine?->lineStyle;

        $b = $source->barcode;
        $this->barcodeType = $b?->type;
        $this->barcodeValue = $b?->value;
        $this->barcodePictureBase64 = $b?->pictureBase64;
        $this->barcodePrintText = $b?->printText;
        $this->barcodeHeight = $b !== null ? $b->height : 0;
        $this->barcodeBarWidth = $b !== null ? $b->barWidth : 0;
        $this->barcodeLines = $source->barcodeLines;

        $p = $source->picture;
        $this->pictureName = $p?->pictureName;
        $this->pictureAlignment = $p?->alignment;
        $this->pictureBase64 = $p?->pictureBase64;
        $this->pictureWidth = $p === null ? 0 : ($p->width ?? 0);
        $this->pictureHeight = $p === null ? 0 : ($p->height ?? 0);
        $this->pictureStartLineNumber = $p?->startLineNumber;
        $this->pictureEndLineNumber = $p?->endLineNumber;
        $this->pictureIsUploaded = $p?->isUploaded;
        $this->pictureOverride = $p?->override;
    }
}
