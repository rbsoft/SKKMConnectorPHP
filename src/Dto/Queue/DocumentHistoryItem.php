<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Queue;

use Skkm\Connector\Dto\Enums\DocumentPrintState;
use Skkm\Connector\Support\Reader;

/**
 * Запись истории обработки документа в очереди.
 */
final class DocumentHistoryItem
{
    public function __construct(
        /** Время события. */
        public readonly ?string $time,
        /** Состояние документа (enum DocumentPrintState). */
        public readonly DocumentPrintState $state,
        /** Описание события. */
        public readonly string $description,
        /** Дополнительная информация о событии. */
        public readonly string $info,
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
        );
    }
}
