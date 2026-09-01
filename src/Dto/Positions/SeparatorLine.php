<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Positions;

use Skkm\Connector\Dto\Enums\LineStyle;
use Skkm\Connector\Support\Cast;

/**
 * Разделительная линия. Оборачивается в ключ SeparatorLine.
 * (значением enum).
 */
final class SeparatorLine extends Position
{
    public function __construct(
        /** Стиль линии. */
        public LineStyle $lineStyle = LineStyle::Solid,
    ) {
    }

    public function toApiPosition(): array
    {
        return ['SeparatorLine' => $this->toLineArray()];
    }

    /**
     * Плоское представление линии (без обёртки) — для строк шаблонов/печатных форм.
     *
     * @return array<string,mixed>
     */
    public function toLineArray(): array
    {
        return ['lineStyle' => $this->lineStyle->value];
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $value = Cast::toInt($data['lineStyle'] ?? $data['LineStyle'] ?? 0);

        return new self(LineStyle::tryFrom($value) ?? LineStyle::Solid);
    }
}
