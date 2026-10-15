<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Support\Reader;

/**
 * Код товара (маркировки) позиции.
 */
final class GoodCodeData
{
    public function __construct(
        /** Код маркировки (КиЗ/CIS). */
        public readonly ?string $markingCode,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            markingCode: $r->str('MarkingCode'),
        );
    }
}
