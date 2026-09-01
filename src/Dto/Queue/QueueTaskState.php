<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Queue;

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
        public readonly string $deviceName,
        public readonly string $docId,
        public readonly int $docState,
        public readonly int $queueState,
        public readonly int $resultCode,
        public readonly string $resultDescription,
        public readonly int $numberInQueue,
        public readonly ?string $date,
        public readonly string $fiscalSign,
        public readonly string $printStatusDescription,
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
            docState: $r->int('DocState'),
            queueState: $r->int('QueueState'),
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
