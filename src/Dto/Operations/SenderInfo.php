<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Operations;

use Skkm\Connector\Support\Reader;

/**
 * Источник запроса операции.
 */
final class SenderInfo
{
    public function __construct(
        /** Название приложения. */
        public readonly string $appName,
        /** Версия приложения. */
        public readonly string $appVersion,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            appName: $r->string('AppName'),
            appVersion: $r->string('AppVersion'),
        );
    }
}
