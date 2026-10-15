<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Support\Reader;

/**
 * Элемент списка отчётов (смен).
 */
final class ShiftListItem
{
    public function __construct(
        /** Результат обработки. */
        public readonly int $resultCode,
        /** Описание результата. */
        public readonly ?string $resultDescription,
        /** Дата создания документа. */
        public readonly ?string $date,
        /** Идентификатор документа. */
        public readonly ?string $docId,
        /** Номер сессии (смены). */
        public readonly int $shiftNumber,
        /** Имя устройства. */
        public readonly ?string $deviceName,
        /** Идентификатор терминала, с которого пришёл документ. */
        public readonly ?string $terminalId,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            resultCode: $r->int('ResultCode'),
            resultDescription: $r->str('ResultDescription'),
            date: $r->str('Date'),
            docId: $r->str('DocId'),
            shiftNumber: $r->int('ShiftNumber'),
            deviceName: $r->str('DeviceName'),
            terminalId: $r->str('TerminalId'),
        );
    }
}
