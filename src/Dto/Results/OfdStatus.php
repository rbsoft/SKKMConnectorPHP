<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Support\Reader;

/**
 * Состояние обмена с ОФД на момент документа (X/Z-отчёт, открытие смены).
 */
final class OfdStatus
{
    public function __construct(
        /** Обмен с ОФД завершён. */
        public readonly bool $isCompleted,
        /** Соединение с ОФД установлено. */
        public readonly bool $isConnectedOFD,
        /** Есть документы для отправки в ОФД. */
        public readonly bool $isExistDocsToSend,
        /** Ожидается запрос от ОФД. */
        public readonly bool $isWaitRequestFromOFD,
        /** Есть команда от ОФД. */
        public readonly bool $isExistCommandFromOFD,
        /** Изменены параметры соединения. */
        public readonly bool $isConnectionParametersChanged,
        /** Ожидается ответ на команду от ОФД. */
        public readonly bool $waitingForResponseToCommandFromOFD,
        /** Количество непереданных документов. */
        public readonly int $documentsCount,
        /** Номер первого непереданного документа. */
        public readonly int $firstDocumentNumber,
        /** Дата первого непереданного документа. */
        public readonly ?string $firstDocumentDate,
        /** Сообщение ОФД прочитано. */
        public readonly bool $ofdMessageRead,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            isCompleted: $r->bool('IsCompleted'),
            isConnectedOFD: $r->bool('IsConnectedOFD'),
            isExistDocsToSend: $r->bool('IsExistDocsToSend'),
            isWaitRequestFromOFD: $r->bool('IsWaitRequestFromOFD'),
            isExistCommandFromOFD: $r->bool('IsExistCommandFromOFD'),
            isConnectionParametersChanged: $r->bool('IsConnectionParametersChanged'),
            waitingForResponseToCommandFromOFD: $r->bool('WaitingForResponseToCommandFromOFD'),
            documentsCount: $r->int('DocumentsCount'),
            firstDocumentNumber: $r->int('FirstDocumentNumber'),
            firstDocumentDate: $r->str('FirstDocumentDate'),
            ofdMessageRead: $r->bool('OfdMessageRead'),
        );
    }
}
