<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Support\Reader;

/**
 * Предупреждения ФН.
 */
final class Warnings
{
    public function __construct(
        /** Критическая ошибка ФН. */
        public readonly bool $criticalError,
        /** Память ФН переполнена. */
        public readonly bool $memoryOverflow,
        /** Требуется срочная замена ФН. */
        public readonly bool $needReplacement,
        /** Превышено время ожидания ответа от ОФД. */
        public readonly bool $ofdTimeout,
        /** Исчерпан ресурс ФН. */
        public readonly bool $resourceExhausted,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            criticalError: $r->bool('CriticalError'),
            memoryOverflow: $r->bool('MemoryOverflow'),
            needReplacement: $r->bool('NeedReplacement'),
            ofdTimeout: $r->bool('OfdTimeout'),
            resourceExhausted: $r->bool('ResourceExhausted'),
        );
    }
}
