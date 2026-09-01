<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Support\Reader;

/**
 * Оператор фискальных данных.
 */
final class Ofd
{
    public function __construct(
        /** Имя ОФД. */
        public readonly ?string $name,
        /** ИНН ОФД. */
        public readonly ?string $vatin,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            name: $r->str('Name'),
            vatin: $r->str('Vatin'),
        );
    }
}
