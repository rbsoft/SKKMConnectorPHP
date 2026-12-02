<?php

declare(strict_types=1);

namespace RBSoftSkkm\Internal;

use BackedEnum;
use DateTimeImmutable;
use DateTimeZone;
use stdClass;

/**
 * Чтение полей ответа (порт JsonRead.cs). Ответ разобран json_decode без assoc:
 * объект — stdClass, массив — list, отсутствующее поле — null.
 *
 * @internal
 */
final class JsonRead
{
    /** Вложенное поле по имени без учёта регистра; нет поля — null. */
    public static function Get(mixed $e, string $name): mixed
    {
        if (!$e instanceof stdClass) {
            return null;
        }
        if (property_exists($e, $name)) {
            return $e->{$name};
        }
        foreach (get_object_vars($e) as $key => $value) {
            if (strcasecmp((string) $key, $name) === 0) {
                return $value;
            }
        }

        return null;
    }

    /** Поле присутствует и не null. */
    public static function Exists(mixed $e): bool
    {
        return $e !== null;
    }

    /** @return list<mixed> */
    public static function Items(mixed $e): array
    {
        return is_array($e) ? array_values($e) : [];
    }

    /** Значение текстом: строка как есть, число как в ответе, логическое — True / False. */
    public static function Text(mixed $e): string
    {
        return match (true) {
            $e === null => '',
            is_string($e) => $e,
            $e === true => 'True',
            $e === false => 'False',
            is_int($e) => (string) $e,
            is_float($e) => self::number($e),
            default => '',
        };
    }

    public static function Str(mixed $e, string $name): string
    {
        return self::Text(self::Get($e, $name));
    }

    public static function StrOr(mixed $e, string $name, string $current): string
    {
        $value = self::Str($e, $name);

        return $value !== '' ? $value : $current;
    }

    public static function Dec(mixed $e, string $name): float
    {
        $text = trim(self::Str($e, $name));

        return is_numeric($text) ? (float) $text : 0.0;
    }

    public static function Int(mixed $e, string $name): int
    {
        return (int) self::Dec($e, $name);
    }

    public static function IntOr(mixed $e, string $name, int $current): int
    {
        $value = self::Int($e, $name);

        return $value > 0 ? $value : $current;
    }

    public static function Bool(mixed $e, string $name): bool
    {
        return self::Get($e, $name) === true;
    }

    public static function OptionalInt(mixed $e, string $name): ?int
    {
        $value = self::Get($e, $name);

        return is_int($value) || is_float($value) ? (int) $value : null;
    }

    public static function OptionalBool(mixed $e, string $name): ?bool
    {
        $value = self::Get($e, $name);

        return is_bool($value) ? $value : null;
    }

    public static function Raw(mixed $e, string $name): string
    {
        $value = self::Get($e, $name);
        if ($value instanceof \stdClass || is_array($value)) {
            return (string) json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }

        return self::Text($value);
    }

    private static function number(float $value): string
    {
        $text = rtrim(rtrim(sprintf('%.10F', $value), '0'), '.');

        return $text === '' || $text === '-' ? '0' : $text;
    }

    /** Дата в локальном часовом поясе; не разобрали — 0001-01-01 (DateTime.MinValue). */
    public static function Date(mixed $e, string $name): DateTimeImmutable
    {
        return self::ParseDate(self::Str($e, $name)) ?? self::MinValue();
    }

    public static function DateOrNull(mixed $e, string $name): ?DateTimeImmutable
    {
        return self::Exists(self::Get($e, $name)) ? self::Date($e, $name) : null;
    }

    /**
     * Перечисление по числовому значению поля; нет поля или неизвестное значение — null.
     *
     * @template T of BackedEnum
     * @param class-string<T> $enum
     * @return T|null
     */
    public static function Enum(mixed $e, string $name, string $enum): ?BackedEnum
    {
        $text = trim(self::Str($e, $name));
        if (!preg_match('/^[+-]?\d+$/', $text)) {
            return null;
        }

        return $enum::tryFrom((int) $text);
    }

    public static function MinValue(): DateTimeImmutable
    {
        return new DateTimeImmutable('0001-01-01 00:00:00');
    }

    private static function ParseDate(string $text): ?DateTimeImmutable
    {
        $text = trim($text);
        if ($text === '') {
            return null;
        }
        if (preg_match('/^\d{14}$/', $text) === 1) {
            $exact = DateTimeImmutable::createFromFormat('!YmdHis', $text);

            return $exact === false ? null : $exact;
        }
        // .NET отдаёт до 7 знаков долей секунды — PHP понимает только 6.
        $text = (string) preg_replace('/(\.\d{6})\d+/', '$1', $text);
        try {
            $date = new DateTimeImmutable($text);
        } catch (\Exception) {
            return null;
        }

        return $date->setTimezone(new DateTimeZone(date_default_timezone_get()));
    }
}
