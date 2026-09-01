<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Support\Reader;

/**
 * Подробные данные ККТ (ответ GET kkt).
 */
final class DataKkt
{
    public function __construct(
        /** Версия сервера ККМ. */
        public readonly ?string $serverVersion,
        
        /** Описание фискального накопителя. */
        public readonly ?FnInfo $fn,
        
        /** Описание ККМ. */
        public readonly ?Device $device,
        
        /** Описание драйвера ККМ. */
        public readonly ?Driver $driver,
        
        /** Состояние ККТ. */
        public readonly ?KktStatus $status,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            serverVersion: $r->str('ServerVersion'),
            fn: $r->obj('Fn', FnInfo::fromArray(...)),
            device: $r->obj('Device', Device::fromArray(...)),
            driver: $r->obj('Driver', Driver::fromArray(...)),
            status: $r->obj('Status', KktStatus::fromArray(...)),
        );
    }
}
