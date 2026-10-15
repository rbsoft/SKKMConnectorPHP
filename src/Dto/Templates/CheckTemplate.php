<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Templates;

use Skkm\Connector\Support\Reader;

/**
 * Шаблон чека, полученный с сервера.
 */
final class CheckTemplate
{
    public function __construct(
        /** Идентификатор шаблона. */
        public readonly string $id,
        /** Имя шаблона чека. Уникальный идентификатор на сервере. */
        public readonly string $name,
        /** Сохранённый документ шаблона. */
        public readonly ?CheckTemplateDocument $document,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            id: $r->string('Id'),
            name: $r->string('Name'),
            document: $r->obj('Document', CheckTemplateDocument::fromArray(...)),
        );
    }
}
