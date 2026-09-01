<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Support\Reader;

/**
 * Статус задания в очереди печати.
 */
final class ResponseTaskStatus
{
    public function __construct(
        public readonly ?string $deviceName,
        public readonly ?string $docId,
        public readonly ?string $date,
        public readonly int $sentToPrint,
        public readonly int $numberInQueue,
        public readonly int $queueSize,
        public readonly ?string $poolId,
        public readonly int $shiftNumber,
        public readonly int $docNumber,
        public readonly int $taskType,
        public readonly ?string $fiscalSign,
        public readonly ?DocumentHeader $documentHeader,
        public readonly int $resultCode,
        public readonly ?string $resultDescription,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            deviceName: $r->str('DeviceName'),
            docId: $r->str('DocId'),
            date: $r->str('Date'),
            sentToPrint: $r->int('SentToPrint'),
            numberInQueue: $r->int('NumberInQueue'),
            queueSize: $r->int('QueueSize'),
            poolId: $r->str('PoolId'),
            shiftNumber: $r->int('ShiftNumber'),
            docNumber: $r->int('DocNumber'),
            taskType: $r->int('TaskType'),
            fiscalSign: $r->str('FiscalSign'),
            documentHeader: $r->obj('DocumentHeader', DocumentHeader::fromArray(...)),
            resultCode: $r->int('ResultCode'),
            resultDescription: $r->str('ResultDescription'),
        );
    }
}
