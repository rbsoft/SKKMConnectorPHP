<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Dto\Enums\DeviceClass;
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
        /** Часовая зона */
        public readonly int $timeZone,
        /** Фискальный режим. */
        public readonly bool $isFiscal,
        /** Ширина чековой ленты. */
        public readonly int $lineLength,
        /** Ширина чековой ленты в пикселях. */
        public readonly int $lineLengthPixels,
        /** Версия ФФД. */
        public readonly ?string $ffdVersion,
        /** Версия ФФД ФН. */
        public readonly ?string $fnFfdVersion,
        /** Тип устройства (enum DeviceClass). */
        public readonly DeviceClass $deviceClass,
        /** Название модели. */
        public readonly ?string $model,
        /** Название модели для отображения. */
        public readonly ?string $modelName,
        /** Заводской номер ККТ. */
        public readonly ?string $serialNumber,
        /** Версия прошивки. */
        public readonly ?string $firmwareVersion,
        /** Версия конфигурации прошивки устройства. */
        public readonly ?string $configurationVersion,
        /** Массив лицензий ККТ. */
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
            deviceClass: DeviceClass::tryFrom($r->int('DeviceClass')) ?? DeviceClass::Kkt,
            model: $r->str('Model'),
            modelName: $r->str('ModelName'),
            serialNumber: $r->str('SerialNumber'),
            firmwareVersion: $r->str('FirmwareVersion'),
            configurationVersion: $r->str('ConfigurationVersion'),
            kktLicenses: $r->listOf('KktLicenses', KktLicense::fromArray(...)),
        );
    }
}
