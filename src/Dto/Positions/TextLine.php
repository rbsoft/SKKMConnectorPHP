<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Positions;

use Skkm\Connector\Dto\Enums\PrintAlignment;
use Skkm\Connector\Dto\Enums\PrintFont;
use Skkm\Connector\Support\SlipTextParser;

/**
 * Текстовая строка чека:
 *
 * - Text — Текст (левая часть)
 * - LineRight — Текст (правая часть)
 * - Font — Шрифт (enum PrintFont)
 * - Alignment — Выравнивание (enum PrintAlignment)
 * - Wrap — Перенос строк (по умолчанию true)
 */
final class TextLine extends Position
{
    public function __construct(
        /** Текст строки (левая часть). */
        public string $text = '',
        /** Текст строки (правая часть). */
        public ?string $lineRight = null,
        /** Шрифт (enum PrintFont). Если не задан — Normal. */
        public ?PrintFont $font = null,
        /** Выравнивание (enum PrintAlignment). Если не задано — Left. */
        public ?PrintAlignment $alignment = null,
        /** Перенос строк: false — обрезать; true — переносить. */
        public bool $wrap = true,
    ) {
    }

    public function toApiPosition(): array
    {
        return SlipTextParser::parseLine($this->text, $this->font?->name, $this->alignment?->name);
    }
}
