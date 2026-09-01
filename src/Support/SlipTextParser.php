<?php

declare(strict_types=1);

namespace Skkm\Connector\Support;

use Skkm\Connector\Dto\Enums\BarcodeType;
use Skkm\Connector\Dto\Enums\LineStyle;
use Skkm\Connector\Dto\Enums\PrintAlignment;
use Skkm\Connector\Dto\Enums\PrintFont;

/**
 * Разбор текста с разметкой в строки нефискального документа.
 *
 * Префиксы: [big], [center], [QR], [line], [line,dotted], [dotted];.
 * Каждая строка превращается в обёртку позиции: TextString / Barcode / SeparatorLine.
 */
final class SlipTextParser
{
    /**
     * @return list<array<string,mixed>>
     */
    public static function parse(string $text): array
    {
        $positions = [];
        foreach (explode("\n", str_replace("\r\n", "\n", $text)) as $rawLine) {
            $positions[] = self::parseLine($rawLine);
        }

        return $positions;
    }

    /**
     * @return array<string,mixed>
     */
    public static function parseLine(string $line, ?string $font = null, ?string $alignment = null): array
    {
        $parsedAlignment = self::enumByName(PrintAlignment::cases(), $alignment);
        $parsedFont = self::enumByName(PrintFont::cases(), $font);
        $barcodeType = null;
        $lineStyle = null;
        $hasLineTag = false;

        $close = strpos($line, ']');
        if (str_starts_with($line, '[') && $close !== false) {
            $tags = array_map('trim', array_filter(explode(',', substr($line, 1, $close - 1)), static fn ($t) => $t !== ''));
            $recognized = false;

            foreach ($tags as $tag) {
                if (strcasecmp($tag, 'line') === 0) {
                    $hasLineTag = true;
                    $recognized = true;
                }
            }

            foreach ($tags as $tag) {
                if ($tag === '' || ctype_digit($tag[0])) {
                    continue;
                }

                $style = self::tryLineStyle($tag, $hasLineTag);
                if ($style !== null) {
                    $lineStyle = $style;
                } elseif (($b = self::enumByName(BarcodeType::cases(), $tag)) !== null) {
                    $barcodeType = $b;
                } elseif (($a = self::enumByName(PrintAlignment::cases(), $tag)) !== null) {
                    $parsedAlignment = $a;
                } elseif (($f = self::enumByName(PrintFont::cases(), $tag)) !== null) {
                    $parsedFont = $f;
                } else {
                    continue;
                }

                $recognized = true;
            }

            // Срезаем префикс только если внутри распознан тег.
            if ($recognized) {
                $line = substr($line, $close + 1);
            }
        }

        if ($hasLineTag || ($lineStyle !== null && $line === '')) {
            return ['SeparatorLine' => ['lineStyle' => ($lineStyle ?? LineStyle::Solid)->value]];
        }

        if ($barcodeType !== null) {
            return [
                'Barcode' => [
                    'Type' => $barcodeType->name,
                    'Barcode' => trim($line),
                    'Alignment' => $parsedAlignment === null ? null : strtolower($parsedAlignment->name),
                ],
            ];
        }

        return [
            'TextString' => [
                'Text' => $line,
                'Font' => $parsedFont?->name,
                'Alignment' => $parsedAlignment === null ? null : strtolower($parsedAlignment->name),
            ],
        ];
    }

    private static function tryLineStyle(string $tag, bool $hasLineTag): ?LineStyle
    {
        $style = self::enumByName(LineStyle::cases(), $tag);
        if ($style === null) {
            return null;
        }
        if ($style === LineStyle::Bold && !$hasLineTag) {
            return null;
        }

        return $style;
    }

    /**
     * @template T of \BackedEnum
     * @param array<int,T> $cases
     * @return T|null
     */
    private static function enumByName(array $cases, ?string $value): mixed
    {
        if ($value === null || $value === '') {
            return null;
        }
        foreach ($cases as $case) {
            if (strcasecmp($case->name, $value) === 0) {
                return $case;
            }
        }

        return null;
    }
}
