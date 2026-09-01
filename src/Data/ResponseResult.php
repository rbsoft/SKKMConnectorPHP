<?php

declare(strict_types=1);

namespace Skkm\Connector\Data;

use Skkm\Connector\Support\Cast;

/**
 * Ответ Сервера ККМ: код, описание, признак успеха и полезная нагрузка
 */
final class ResponseResult
{
    public function __construct(
        public bool $success = false,
        public int $code = 0,
        public string $description = '',
        public mixed $result = null,
    ) {
    }

    /**
     * Разбор ответа сервера. Ключи Success/Code/Description/Result сопоставляются без учёта регистра
     *
     * @param array<array-key,mixed> $data
     */
    public static function fromArray(array $data): self
    {
        $lower = [];
        foreach ($data as $key => $value) {
            $lower[strtolower((string) $key)] = $value;
        }

        return new self(
            success: Cast::toBool($lower['success'] ?? false),
            code: Cast::toInt($lower['code'] ?? 0),
            description: Cast::toString($lower['description'] ?? ''),
            result: $lower['result'] ?? null,
        );
    }

    /**
     * Ответ-ошибка транспортного уровня (нет ответа сервера).
     */
    public static function fail(int $code, string $description): self
    {
        return new self(success: false, code: $code, description: $description, result: null);
    }
}
