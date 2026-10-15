<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Operations;

use Skkm\Connector\Dto\Enums\CheckType;
use Skkm\Connector\Dto\Results\Device;
use Skkm\Connector\Support\Reader;

/**
 * Задача устройства (операция).
 */
final class DeviceTaskInfo
{
    public function __construct(
        /** Тип задания (enum CheckType). */
        public readonly CheckType $taskType,
        /** Идентификатор документа. */
        public readonly string $docId,
        /** Дата создания / выполнения операции. */
        public readonly ?string $date,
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
        /** Код результата (0 — успех). */
        public readonly int $resultCode,
        /** Описание результата. */
        public readonly string $resultDescription,
        /** Признак успешного завершения обработки. */
        public readonly bool $processed,
        /** Версия клиента. */
        public readonly string $clientVersion,
        /** Версия сервера. */
        public readonly string $serverVersion,
        /** Сведения об устройстве, обработавшем задание. */
        public readonly ?Device $deviceInfo,
        /** XML-представление документа. */
        public readonly string $xml,
        /** Сведения о приложении-источнике запроса. */
        public readonly ?SenderInfo $senderInfo,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            taskType: CheckType::tryFrom($r->int('TaskType')) ?? CheckType::Text,
            docId: $r->string('DocId'),
            date: $r->str('Date'),
            baseDocId: $r->string('BaseDocId'),
            requestId: $r->string('RequestId'),
            terminalId: $r->string('TerminalId'),
            deviceName: $r->string('DeviceName'),
            poolId: $r->string('PoolId'),
            resultCode: $r->int('ResultCode'),
            resultDescription: $r->string('ResultDescription'),
            processed: $r->bool('Processed'),
            clientVersion: $r->string('ClientVersion'),
            serverVersion: $r->string('ServerVersion'),
            deviceInfo: $r->obj('DeviceInfo', Device::fromArray(...)),
            xml: $r->string('Xml'),
            senderInfo: $r->obj('SenderInfo', SenderInfo::fromArray(...)),
        );
    }
}
