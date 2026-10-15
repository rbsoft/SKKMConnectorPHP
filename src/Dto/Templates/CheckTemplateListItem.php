<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Templates;

use Skkm\Connector\Dto\Enums\CheckType;
use Skkm\Connector\Support\Reader;

/**
 * Элемент списка шаблонов чека.
 */
final class CheckTemplateListItem
{
    public function __construct(
        /** Имя шаблона чека. */
        public readonly string $name,
        /** Тип задания (enum CheckType). */
        public readonly CheckType $taskType,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            name: $r->string('Name'),
            taskType: CheckType::tryFrom($r->int('TaskType')) ?? CheckType::Text,
        );
    }
}
