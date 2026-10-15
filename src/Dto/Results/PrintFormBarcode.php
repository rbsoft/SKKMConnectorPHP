<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Dto\DtoInterface;
use Skkm\Connector\Dto\Enums\BarcodePrintText;
use Skkm\Connector\Dto\Enums\BarcodeType;
use Skkm\Connector\Support\EnumValue;
use Skkm\Connector\Support\Reader;

/**
 * Штрихкод в печатной форме / шаблоне. Вход и выход.
 *
 * Тип штрихкода на проводе — строка-имя (как в C# с JsonStringEnumConverter),
 * поэтому принимается enum BarcodeType или строка.
 */
final class PrintFormBarcode implements DtoInterface
{
    public function __construct(
        /** Тип штрихкода. Enum BarcodeType либо строка-имя ("QR", "EAN13" …). */
        public BarcodeType|string|null $type = null,
        /** Значение штрихкода. */
        public ?string $value = null,
        /** Изображение штрихкода, закодированное в Base64. */
        public ?string $pictureBase64 = null,
        /** Способ печати текста штрихкода (enum BarcodePrintText). */
        public BarcodePrintText $printText = BarcodePrintText::None,
        /** Высота штрихкода в точках. Допустимые значения: 0..1199. */
        public int $height = 0,
        /** Ширина штриха в точках. Допустимые значения: 0..1199. Рекомендуемое значение — 2. */
        public int $barWidth = 0,
    ) {
    }

    public function toArray(): array
    {
        return [
            'Type' => $this->type instanceof BarcodeType ? $this->type->name : $this->type,
            'Value' => $this->value,
            'PictureBase64' => $this->pictureBase64,
            'PrintText' => EnumValue::int($this->printText),
            'Height' => $this->height,
            'BarWidth' => $this->barWidth,
        ];
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            type: self::barcodeType($r->str('Type')),
            value: $r->str('Value'),
            pictureBase64: $r->str('PictureBase64'),
            printText: BarcodePrintText::tryFrom($r->int('PrintText')) ?? BarcodePrintText::None,
            height: $r->int('Height'),
            barWidth: $r->int('BarWidth'),
        );
    }

    /** Ищет BarcodeType по имени; при неудаче возвращает исходную строку. */
    private static function barcodeType(?string $name): BarcodeType|string|null
    {
        if ($name === null || $name === '') {
            return $name;
        }
        foreach (BarcodeType::cases() as $case) {
            if (strcasecmp($case->name, $name) === 0) {
                return $case;
            }
        }

        return $name;
    }
}
