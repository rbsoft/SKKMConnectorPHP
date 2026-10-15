<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Dto\Enums\ShiftState;
use Skkm\Connector\Support\Reader;

/**
 * Вложенный блок OutputParameters в ответе сервера.
 */
final class FiscalOutputParameters
{
    public function __construct(
        /** Номер чека за смену. */
        public readonly int $numberOfChecks,

        /** Дата и время ККТ. */
        public readonly ?string $dateTime,

        /** Номер смены. */
        public readonly int $shiftNumber,

        /** Номер фискального документа / чека. */
        public readonly int $checkNumber,

        /** Остаток наличных в ящике. */
        public readonly float $cashBalance,

        /** Срок действия ФН. */
        public readonly ?string $fnValidityDate,

        /** Очередь непереданных документов. */
        public readonly ?Backlog $backlog,

        /** Предупреждения ФН. */
        public readonly ?Warnings $fnWarnings,

        /** Остаток ресурса ФН в днях. */
        public readonly int $resourcesFn,
        /** Количество документов в смене. */
        public readonly int $numberOfDocuments = 0,
        /** Номер чека закрытия смены. */
        public readonly int $shiftClosingCheckNumber = 0,
        /** Состояние смены. */
        public readonly ?ShiftState $shiftState = null,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            numberOfChecks: $r->int('NumberOfChecks'),
            dateTime: $r->str('DateTime'),
            shiftNumber: $r->int('ShiftNumber'),
            checkNumber: $r->int('CheckNumber'),
            cashBalance: $r->float('CashBalance'),
            fnValidityDate: $r->str('FnValidityDate'),
            backlog: $r->obj('Backlog', Backlog::fromArray(...)),
            fnWarnings: $r->obj('FnWarnings', Warnings::fromArray(...)),
            resourcesFn: $r->int('ResourcesFn'),
            numberOfDocuments: $r->int('NumberOfDocuments'),
            shiftClosingCheckNumber: $r->int('ShiftClosingCheckNumber'),
            shiftState: ShiftState::tryFrom($r->int('ShiftState')),
        );
    }
}
