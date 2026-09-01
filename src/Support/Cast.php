<?php

declare(strict_types=1);

namespace Skkm\Connector\Support;

/**
 * Безопасное приведение значений из разобранного JSON к нужным типам.
 *
 * json_decode отдаёт mixed, а PHPStan справедливо не даёт
 * кастовать mixed напрямую. Эти помощники дают предсказуемый результат:
 * нечисловое/несовместимое значение превращается в значение по умолчанию.
 */
final class Cast
{
    public static function toInt(mixed $value, int $default = 0): int
    {
        if (is_int($value)) {
            return $value;
        }
        if (is_float($value) || (is_string($value) && is_numeric($value))) {
            return (int) $value;
        }

        return $default;
    }

    public static function toString(mixed $value, string $default = ''): string
    {
        if (is_string($value)) {
            return $value;
        }
        if (is_int($value) || is_float($value)) {
            return (string) $value;
        }

        return $default;
    }

    public static function toBool(mixed $value, bool $default = false): bool
    {
        return is_bool($value) ? $value : $default;
    }

    /**
     * Возвращает значение, если это массив, иначе null.
     *
     * @return array<array-key,mixed>|null
     */
    public static function toArrayOrNull(mixed $value): ?array
    {
        return is_array($value) ? $value : null;
    }

    /**
     * Регистронезависимое чтение поля из разобранного JSON.
     *
     * Сервер ККМ отдаёт ключи в разном регистре на разных эндпоинтах
     *
     * @param array<array-key,mixed> $data
     */
    public static function field(array $data, string $key): mixed
    {
        if (array_key_exists($key, $data)) {
            return $data[$key];
        }

        $needle = strtolower($key);
        foreach ($data as $k => $value) {
            if (strtolower((string) $k) === $needle) {
                return $value;
            }
        }

        return null;
    }
}
