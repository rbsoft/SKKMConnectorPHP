<?php

declare(strict_types=1);

namespace RBSoftSkkm\Results;

use RBSoftSkkm\Enums\DeviceType;

/**
 * Элемент списка ККТ (SkkmConnector::$DeviceList).
 */
final class DeviceListResponse
{
    /** Имя устройства. */
    public ?string $DeviceName = null;

    /** Тип драйвера. */
    public ?DeviceType $Driver = null;

    /** Имя пула, в который входит устройство. */
    public ?string $Pool = null;

    /** Описание статуса устройства. */
    public ?string $DeviceStatusDescription = null;
}
