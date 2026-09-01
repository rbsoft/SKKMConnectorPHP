<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Dto\Enums\ShiftState;
use Skkm\Connector\Support\Reader;

/**
 * Краткий статус смены и очереди ОФД.
 */
final class ResponseCurrentStatus
{
    public function __construct(
        /** Номер смены. */
        public readonly int $shiftNumber,
        /** Номер последнего фискального документа. */
        public readonly int $checkNumber,
        /** Состояние смены. */
        public readonly ?ShiftState $shiftState,
        /** Статус обмена с ОФД. */
        public readonly ?Backlog $backlog,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            shiftNumber: $r->int('ShiftNumber'),
            checkNumber: $r->int('CheckNumber'),
            shiftState: ShiftState::tryFrom($r->int('ShiftState')),
            backlog: $r->obj('Backlog', Backlog::fromArray(...)),
        );
    }
}
