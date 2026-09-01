<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Queue;

use Skkm\Connector\Support\Reader;

/**
 * Запись истории обработки документа в очереди.
 */
final class DocumentHistoryItem
{
    public function __construct(
        public readonly ?string $time,
        public readonly int $state,
        public readonly string $description,
        public readonly string $info,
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
            info: $r->string('Info'),
        );
    }
}
