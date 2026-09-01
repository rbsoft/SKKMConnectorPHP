<?php

declare(strict_types=1);

namespace Skkm\Connector\Support;

/**
 * Обёртка над разобранным JSON
 */
final class Reader
{
    /** @param array<array-key,mixed> $data */
    public function __construct(private readonly array $data)
    {
    }

    /**
     * Создаёт Reader, если значение — массив, иначе null.
     */
    public static function of(mixed $value): ?self
    {
        return is_array($value) ? new self($value) : null;
    }

    public function str(string $key): ?string
    {
        $value = Cast::field($this->data, $key);

        return $value === null ? null : Cast::toString($value);
    }

    public function string(string $key, string $default = ''): string
    {
        $value = Cast::field($this->data, $key);

        return $value === null ? $default : Cast::toString($value, $default);
    }

    public function int(string $key, int $default = 0): int
    {
        return Cast::toInt(Cast::field($this->data, $key), $default);
    }

    public function float(string $key, float $default = 0.0): float
    {
        $value = Cast::field($this->data, $key);
        if (is_int($value) || is_float($value)) {
            return (float) $value;
        }

        return is_string($value) && is_numeric($value) ? (float) $value : $default;
    }

    public function bool(string $key, bool $default = false): bool
    {
        return Cast::toBool(Cast::field($this->data, $key), $default);
    }

    public function raw(string $key): mixed
    {
        return Cast::field($this->data, $key);
    }

    /**
     * Вложенный объект. Фабрика получает массив полей.
     *
     * @template T
     * @param callable(array<array-key,mixed>):T $factory
     * @return T|null
     */
    public function obj(string $key, callable $factory): mixed
    {
        $value = Cast::field($this->data, $key);

        return is_array($value) ? $factory($value) : null;
    }

    /**
     * Список объектов. Элементы-не-массивы пропускаются.
     *
     * @template T
     * @param callable(array<array-key,mixed>):T $factory
     * @return list<T>
     */
    public function listOf(string $key, callable $factory): array
    {
        $value = Cast::field($this->data, $key);
        if (!is_array($value)) {
            return [];
        }

        $result = [];
        foreach ($value as $item) {
            if (is_array($item)) {
                $result[] = $factory($item);
            }
        }

        return $result;
    }

    /**
     * Список строк.
     *
     * @return list<string>
     */
    public function stringList(string $key): array
    {
        $value = Cast::field($this->data, $key);
        if (!is_array($value)) {
            return [];
        }

        $result = [];
        foreach ($value as $item) {
            $result[] = Cast::toString($item);
        }

        return $result;
    }

    /**
     * Список целых.
     *
     * @return list<int>
     */
    public function intList(string $key): array
    {
        $value = Cast::field($this->data, $key);
        if (!is_array($value)) {
            return [];
        }

        $result = [];
        foreach ($value as $item) {
            $result[] = Cast::toInt($item);
        }

        return $result;
    }
}
