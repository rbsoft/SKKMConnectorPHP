<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Dto\Enums\DeviceType;
use Skkm\Connector\Support\Reader;

/**
 * Элемент списка ККТ (ответ GET kkt/list).
 */
final class DeviceListResponse
{
    public function __construct(
        /** Имя устройства. */
        public readonly ?string $deviceName,
        
        /** Тип драйвера. */
        public readonly ?DeviceType $driver,
        
        /** Имя пула. */
        public readonly ?string $pool,
        
        /** Описание статуса устройства. */
        public readonly ?string $deviceStatusDescription,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            deviceName: $r->str('DeviceName'),
            driver: DeviceType::tryFrom($r->int('Driver')),
            pool: $r->str('Pool'),
            deviceStatusDescription: $r->str('DeviceStatusDescription'),
        );
    }
}
