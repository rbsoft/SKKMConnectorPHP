<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Operations;

use Skkm\Connector\Dto\Enums\DocumentPrintState;
use Skkm\Connector\Dto\Results\CheckDocument;
use Skkm\Connector\Support\Reader;

/**
 * Элемент истории обработки операции.
 */
final class OperationHistoryItem
{
    public function __construct(
        /** Время события. */
        public readonly ?string $time,
        /** Состояние документа в очереди печати (enum DocumentPrintState). */
        public readonly DocumentPrintState $state,
        /** Описание события. */
        public readonly string $description,
        /** Дополнительная информация о событии. */
        public readonly string $info,
        /** Состояние документа на этом шаге. */
        public readonly ?CheckDocument $document,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            time: $r->str('Time'),
            state: DocumentPrintState::tryFrom($r->int('State')) ?? DocumentPrintState::BeginPrinting,
            description: $r->string('Description'),
            info: $r->string('Info'),
            document: $r->obj('Document', CheckDocument::fromArray(...)),
        );
    }
}
