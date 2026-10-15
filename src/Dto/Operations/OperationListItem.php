<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Operations;

use Skkm\Connector\Dto\Enums\CheckType;
use Skkm\Connector\Support\Reader;

/**
 * Краткая информация об операции (элемент списка).
 */
final class OperationListItem
{
    public function __construct(
        /** Идентификатор документа. */
        public readonly string $docId,
        /** Идентификатор документа-основания. */
        public readonly string $baseDocId,
        /** Идентификатор запроса. */
        public readonly string $requestId,
        /** Идентификатор терминала. */
        public readonly string $terminalId,
        /** Имя устройства. */
        public readonly string $deviceName,
        /** Идентификатор пула. */
        public readonly string $poolId,
        /** Дата операции. */
        public readonly ?string $date,
        /** Дата создания записи. */
        public readonly ?string $createdAt,
        /** Дата последнего обновления. */
        public readonly ?string $updateAt,
        /** Тип задания (enum CheckType). */
        public readonly CheckType $taskType,
        /** Наименование типа задания. */
        public readonly string $taskName,
        /** Сумма операции. */
        public readonly float $sum,
        /** Номер смены. */
        public readonly int $sessionNumber,
        /** Номер документа в смене. */
        public readonly int $docNumberInShift,
        /** Номер фискального документа. */
        public readonly int $docNumber,
        /** Дата документа по ФН. */
        public readonly ?string $fnDate,
        /** Фискальный признак документа. */
        public readonly string $fiscalSign,
        /** Номер фискального накопителя. */
        public readonly string $fn,
        /** Контакт покупателя. */
        public readonly string $clientContact,
        /** Имя кассира. */
        public readonly string $cashierName,
        /** Регистрационный номер ККТ. */
        public readonly string $rnKKT,
        /** Заводской номер ККТ. */
        public readonly string $znKKT,
        /** Код результата (0 — успех). */
        public readonly int $resultCode,
        /** Описание результата. */
        public readonly string $resultDescription,
        /** Признак успешной обработки операции. */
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
            taskType: CheckType::tryFrom($r->int('TaskType')) ?? CheckType::Text,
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
