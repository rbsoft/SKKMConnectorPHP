<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Templates;

use Skkm\Connector\Support\Reader;

/**
 * Шаблон печати, полученный с сервера.
 */
final class PrintTemplate
{
    /**
     * @param TemplateItem[] $templateItems
     */
    public function __construct(
        public readonly string $name,
        public readonly int $type,
        public readonly array $templateItems,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            name: $r->string('Name'),
            type: $r->int('Type'),
            templateItems: $r->listOf('TemplateItems', TemplateItem::fromArray(...)),
        );
    }
}
