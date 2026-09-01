<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Support\Reader;

/**
 * Данные о непереданных в ОФД документах.
 */
final class Backlog
{
    public function __construct(
        /** Количество непереданных документов. */
        public readonly int $documentsCounter,
        
        /** Номер первого непереданного документа. */
        public readonly int $documentFirstNumber,
        
        /** Дата/время первого из непереданных документов. */
        public readonly ?string $documentFirstDateTime,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            documentsCounter: $r->int('DocumentsCounter'),
            documentFirstNumber: $r->int('DocumentFirstNumber'),
            documentFirstDateTime: $r->str('DocumentFirstDateTime'),
        );
    }
}
