<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Operations;

use Skkm\Connector\Dto\Results\Device;
use Skkm\Connector\Support\Reader;

/**
 * Задача устройства (операция).
 */
final class DeviceTaskInfo
{
    public function __construct(
        public readonly int $taskType,
        public readonly string $docId,
        public readonly ?string $date,
        public readonly string $baseDocId,
        public readonly string $requestId,
        public readonly string $terminalId,
        public readonly string $deviceName,
        public readonly string $poolId,
        public readonly int $resultCode,
        public readonly string $resultDescription,
        public readonly bool $processed,
        public readonly string $clientVersion,
        public readonly string $serverVersion,
        public readonly ?Device $deviceInfo,
        public readonly string $xml,
        public readonly ?SenderInfo $senderInfo,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            taskType: $r->int('TaskType'),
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
