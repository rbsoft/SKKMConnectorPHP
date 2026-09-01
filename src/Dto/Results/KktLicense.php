<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Support\Reader;

/**
 * Лицензия ККТ.
 */
final class KktLicense
{
    public function __construct(
        /** Номер лицензии. */
        public readonly int $number,
        /** Наименование лицензии. */
        public readonly ?string $name,
        /** Действует с. */
        public readonly ?string $validFrom,
        /** Действует до. */
        public readonly ?string $validUntil,
        /** Версия узла. */
        public readonly ?string $unitVersion,
        /** Описание лицензии. */
        public readonly ?string $description,
        /** Признак активной лицензии. */
        public readonly bool $isActive,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            number: $r->int('Number'),
            name: $r->str('Name'),
            validFrom: $r->str('ValidFrom'),
            validUntil: $r->str('ValidUntil'),
            unitVersion: $r->str('UnitVersion'),
            description: $r->str('Description'),
            isActive: $r->bool('IsActive'),
        );
    }
}
