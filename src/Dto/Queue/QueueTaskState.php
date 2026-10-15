<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Queue;

use Skkm\Connector\Dto\Enums\DocumentPrintState;
use Skkm\Connector\Dto\Enums\QueueState;
use Skkm\Connector\Support\Reader;

/**
 * Состояние задания в очереди печати.
 */
final class QueueTaskState
{
    /**
     * @param DocumentHistoryItem[] $history
     */
    public function __construct(
        /** Название устройства. */
        public readonly string $deviceName,
        /** Идентификатор документа. */
        public readonly string $docId,
        /** Состояние документа (enum DocumentPrintState). */
        public readonly DocumentPrintState $docState,
        /** Состояние очереди (enum QueueState). */
        public readonly QueueState $queueState,
        /** Код результата. */
        public readonly int $resultCode,
        /** Описание результата. */
        public readonly string $resultDescription,
        /** Позиция задания в очереди на момент запроса. */
        public readonly int $numberInQueue,
        /** Дата и время последнего изменения статуса. */
        public readonly ?string $date,
        /** Фискальный признак документа (для успешно обработанных фискальных заданий). */
        public readonly string $fiscalSign,
        /** Описание текущего этапа обработки задания. */
        public readonly string $printStatusDescription,
        /** История обработки задания. */
        public readonly array $history,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            deviceName: $r->string('DeviceName'),
            docId: $r->string('DocId'),
            docState: DocumentPrintState::tryFrom($r->int('DocState')) ?? DocumentPrintState::BeginPrinting,
            queueState: QueueState::tryFrom($r->int('QueueState')) ?? QueueState::Stopped,
            resultCode: $r->int('ResultCode'),
            resultDescription: $r->string('ResultDescription'),
            numberInQueue: $r->int('NumberInQueue'),
            date: $r->str('Date'),
            fiscalSign: $r->string('FiscalSign'),
            printStatusDescription: $r->string('PrintStatusDescription'),
            history: $r->listOf('History', DocumentHistoryItem::fromArray(...)),
        );
    }
}
