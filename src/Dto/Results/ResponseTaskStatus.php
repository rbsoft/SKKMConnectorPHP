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
        /** Имя устройства. */
        public readonly ?string $deviceName,
        /** Идентификатор документа. */
        public readonly ?string $docId,
        /** Дата и время постановки задания в обработку. */
        public readonly ?string $date,
        /** Статус отправки: 0 — задача новая, в очереди; 1 — отправлена на выполнение; 2 — удачно обработана; −1 — вернулась с ошибкой. */
        public readonly int $sentToPrint,
        /** Позиция задания в очереди на момент запроса. −1 — задание уже покинуло очередь. */
        public readonly int $numberInQueue,
        /** Размер очереди. */
        public readonly int $queueSize,
        /** Идентификатор пула. Если устройство не входит в пул — не заполняется. */
        public readonly ?string $poolId,
        /** Номер смены. */
        public readonly int $shiftNumber,
        /** Номер чека. */
        public readonly int $docNumber,
        /** Тип чека (<see cref="CheckType"/>). */
        public readonly int $taskType,
        /** Фискальный признак документа. Заполняется только для фискальных документов. */
        public readonly ?string $fiscalSign,
        /** Заголовок документа. */
        public readonly ?DocumentHeader $documentHeader,
        /** Код результата обработки задания. */
        public readonly int $resultCode,
        /** Описание результата обработки задания. */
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
