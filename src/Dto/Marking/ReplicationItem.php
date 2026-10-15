<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Marking;

use Skkm\Connector\Support\Reader;

/**
 * Статус репликации данных товарной группы из ГИС МТ.
 */
final class ReplicationItem
{
    public function __construct(
        /** Количество документов. */
        public readonly int $docCount,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            docCount: $r->int('DocCount'),
        );
    }
}
