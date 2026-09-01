<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Positions;

use Skkm\Connector\Support\SlipTextParser;

/**
 * Текстовая строка. Оборачивается в ключ TextString
 */
final class TextLine extends Position
{
    public function __construct(
        /** Текст строки. */
        public string $text = '',
        /** Шрифт: Normal, Bold, Small, Medium, Big, H1..H5. */
        public ?string $font = null,
        /** Выравнивание: left, right, center, width. */
        public ?string $alignment = null,
    ) {
    }

    public function toApiPosition(): array
    {
        return SlipTextParser::parseLine($this->text, $this->font, $this->alignment);
    }
}
