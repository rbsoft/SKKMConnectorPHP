<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Templates;

use Skkm\Connector\Support\Reader;

/**
 * Элемент списка шаблонов чека.
 */
final class CheckTemplateListItem
{
    public function __construct(
        public readonly string $name,
        public readonly int $taskType,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            name: $r->string('Name'),
            taskType: $r->int('TaskType'),
        );
    }
}
