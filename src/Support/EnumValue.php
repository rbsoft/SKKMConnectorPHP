<?php

declare(strict_types=1);

namespace Skkm\Connector\Support;

/**
 * Нормализация значений-перечислений для сериализации запросов.
 *
 * Входные свойства DTO принимают и enum, и «голый» int (как в C#).
 * Здесь enum приводится к скалярному значению для тела запроса.
 */
final class EnumValue
{
    /** enum-или-int → int (или null). */
    public static function int(int|\BackedEnum|null $value): ?int
    {
        return $value instanceof \BackedEnum ? (int) $value->value : $value;
    }
}
