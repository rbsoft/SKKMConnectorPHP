<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Templates;

use Skkm\Connector\Dto\Enums\PrintTemplateType;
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
        /** Имя шаблона. Уникальный идентификатор на сервере. */
        public readonly string $name,
        /** Тип шаблона (enum PrintTemplateType). */
        public readonly PrintTemplateType $type,
        /** Строки шаблона в том виде, в каком их хранит сервер (каждая обёрнута в <see cref="TemplateItem"/>). Для чтения удобнее <see cref="Lines"/>. */
        public readonly array $templateItems,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            name: $r->string('Name'),
            type: PrintTemplateType::tryFrom($r->int('Type')) ?? PrintTemplateType::Advertisement,
            templateItems: $r->listOf('TemplateItems', TemplateItem::fromArray(...)),
        );
    }
}
