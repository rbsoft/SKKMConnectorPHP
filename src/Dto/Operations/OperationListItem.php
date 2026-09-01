<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Operations;

use Skkm\Connector\Support\Reader;

/**
 * Краткая информация об операции (элемент списка).
 */
final class OperationListItem
{
    public function __construct(
        public readonly string $docId,
        public readonly string $baseDocId,
        public readonly string $requestId,
        public readonly string $terminalId,
        public readonly string $deviceName,
        public readonly string $poolId,
        public readonly ?string $date,
        public readonly ?string $createdAt,
        public readonly ?string $updateAt,
        public readonly int $taskType,
        public readonly string $taskName,
        public readonly float $sum,
        public readonly int $sessionNumber,
        public readonly int $docNumberInShift,
        public readonly int $docNumber,
        public readonly ?string $fnDate,
        public readonly string $fiscalSign,
        public readonly string $fn,
        public readonly string $clientContact,
        public readonly string $cashierName,
        public readonly string $rnKKT,
        public readonly string $znKKT,
        public readonly int $resultCode,
        public readonly string $resultDescription,
        public readonly bool $processed,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            docId: $r->string('DocId'),
            baseDocId: $r->string('BaseDocId'),
            requestId: $r->string('RequestId'),
            terminalId: $r->string('TerminalId'),
            deviceName: $r->string('DeviceName'),
            poolId: $r->string('PoolId'),
            date: $r->str('Date'),
            createdAt: $r->str('CreatedAt'),
            updateAt: $r->str('UpdateAt'),
            taskType: $r->int('TaskType'),
            taskName: $r->string('TaskName'),
            sum: $r->float('Sum'),
            sessionNumber: $r->int('SessionNumber'),
            docNumberInShift: $r->int('DocNumberInShift'),
            docNumber: $r->int('DocNumber'),
            fnDate: $r->str('FnDate'),
            fiscalSign: $r->string('FiscalSign'),
            fn: $r->string('Fn'),
            clientContact: $r->string('ClientContact'),
            cashierName: $r->string('CashierName'),
            rnKKT: $r->string('RnKKT'),
            znKKT: $r->string('ZnKKT'),
            resultCode: $r->int('ResultCode'),
            resultDescription: $r->string('ResultDescription'),
            processed: $r->bool('Processed'),
        );
    }
}
