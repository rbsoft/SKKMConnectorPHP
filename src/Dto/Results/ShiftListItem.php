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
        public readonly int $resultCode,
        public readonly ?string $resultDescription,
        public readonly ?string $date,
        public readonly ?string $docId,
        public readonly int $shiftNumber,
        public readonly ?string $deviceName,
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
