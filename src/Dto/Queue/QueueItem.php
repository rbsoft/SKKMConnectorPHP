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
        /** Идентификатор документа задания. */
        public readonly string $docId,
        /** Название устройства, которому адресовано задание. */
        public readonly string $deviceName,
        /** Идентификатор пула (если задание адресовано пулу, а не конкретному устройству). */
        public readonly string $poolId,
        /** Признак отправки задания на устройство. */
        public readonly bool $sentToPrint,
        /** Время постановки задания в очередь. */
        public readonly ?string $time,
        /** Время успешной печати. */
        public readonly ?string $printedTime,
        /** Признак успешной печати задания. */
        public readonly bool $printed,
        /** Сумма документа. */
        public readonly float $sum,
        /** Описание текущего состояния или ошибки задания. */
        public readonly string $errorDescription,
        /** Номер кассовой смены. */
        public readonly int $session,
        /** Номер документа (заполняется после успешной обработки). */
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
