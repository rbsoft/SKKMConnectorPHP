<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Support\Reader;

/**
 * Описание ККМ.
 */
final class Device
{
    /**
     * @param KktLicense[] $kktLicenses
     */
    public function __construct(
        public readonly int $timeZone,
        public readonly bool $isFiscal,
        public readonly int $lineLength,
        public readonly int $lineLengthPixels,
        public readonly ?string $ffdVersion,
        public readonly ?string $fnFfdVersion,
        public readonly int $deviceClass,
        public readonly ?string $model,
        public readonly ?string $serialNumber,
        public readonly ?string $firmwareVersion,
        public readonly ?string $configurationVersion,
        public readonly array $kktLicenses,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            timeZone: $r->int('TimeZone'),
            isFiscal: $r->bool('IsFiscal'),
            lineLength: $r->int('LineLength'),
            lineLengthPixels: $r->int('LineLengthPixels'),
            ffdVersion: $r->str('FfdVersion'),
            fnFfdVersion: $r->str('FnFfdVersion'),
            deviceClass: $r->int('DeviceClass'),
            model: $r->str('Model'),
            serialNumber: $r->str('SerialNumber'),
            firmwareVersion: $r->str('FirmwareVersion'),
            configurationVersion: $r->str('ConfigurationVersion'),
            kktLicenses: $r->listOf('KktLicenses', KktLicense::fromArray(...)),
        );
    }
}
