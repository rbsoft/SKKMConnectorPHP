<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Queue;

use Skkm\Connector\Support\Reader;

/**
 * Элемент очереди печати.
 */
final class QueueItem
{
    public function __construct(
        public readonly string $docId,
        public readonly string $deviceName,
        public readonly string $poolId,
        public readonly bool $sentToPrint,
        public readonly ?string $time,
        public readonly ?string $printedTime,
        public readonly bool $printed,
        public readonly float $sum,
        public readonly string $errorDescription,
        public readonly int $session,
        public readonly int $docNumber,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            docId: $r->string('DocId'),
            deviceName: $r->string('DeviceName'),
            poolId: $r->string('PoolId'),
            sentToPrint: $r->bool('SentToPrint'),
            time: $r->str('Time'),
            printedTime: $r->str('PrintedTime'),
            printed: $r->bool('Printed'),
            sum: $r->float('Sum'),
            errorDescription: $r->string('ErrorDescription'),
            session: $r->int('Session'),
            docNumber: $r->int('DocNumber'),
        );
    }
}
