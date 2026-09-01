<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto;

use Brick\Math\BigDecimal;

/**
 * Нормализация денежных сумм для сериализации.
 */
final class Money
{
    /**
     * Приводит значение к числу для JSON. null остаётся null (и вырезается
     * транспортом). Числовая строка ("100.00") и BigDecimal превращаются в число.
     */
    public static function val(int|float|string|BigDecimal|null $value): int|float|null
    {
        if ($value === null) {
            return null;
        }
        if ($value instanceof BigDecimal) {
            return $value->toFloat();
        }
        if (is_string($value)) {
            return is_numeric($value) ? $value + 0 : 0;
        }

        return $value;
    }
}
