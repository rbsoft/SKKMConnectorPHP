<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Support\Reader;

/**
 * Оператор фискальных данных (Ofd).
 */
final class Ofd
{
    public function __construct(
        /** Имя ОФД. */
        public readonly ?string $name,
        /** ИНН ОФД. */
        public readonly ?string $vatin,
        /** Адрес сервера ОФД. */
        public readonly ?string $host = null,
        /** Порт сервера ОФД. */
        public readonly int $port = 0,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            name: $r->str('Name'),
            vatin: $r->str('Vatin'),
            host: $r->str('Host'),
            port: $r->int('Port'),
        );
    }
}
