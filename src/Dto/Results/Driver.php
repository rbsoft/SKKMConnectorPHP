<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Support\Reader;

/**
 * Описание драйвера ККМ.
 */
final class Driver
{
    public function __construct(
        /** Тип драйвера. */
        public readonly ?string $type,
        
        /** Версия драйвера. */
        public readonly ?string $version,
        
        /** Поставщик. */
        public readonly ?string $vendor,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            type: $r->str('Type'),
            version: $r->str('Version'),
            vendor: $r->str('Vendor'),
        );
    }
}
