<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Operations;

use Skkm\Connector\Dto\Results\CheckDocument;
use Skkm\Connector\Support\Reader;

/**
 * Элемент истории операции.
 */
final class OperationHistoryItem
{
    public function __construct(
        public readonly ?string $time,
        public readonly int $state,
        public readonly string $description,
        public readonly ?CheckDocument $document,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            time: $r->str('Time'),
            state: $r->int('State'),
            description: $r->string('Description'),
            document: $r->obj('Document', CheckDocument::fromArray(...)),
        );
    }
}
