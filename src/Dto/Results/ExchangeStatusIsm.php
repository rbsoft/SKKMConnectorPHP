<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Support\Reader;

/**
 * Состояние обмена с информационной системой маркировки (ИСМ).
 */
final class ExchangeStatusIsm
{
    public function __construct(
        /** Адрес сервера ИСМ. */
        public readonly ?string $address,
        /** Порт сервера ИСМ. */
        public readonly int $port,
        /** Сведения об ошибках обмена данными. */
        public readonly ?ErrorsIsm $errors,
        /** Сведения о непереданных в ИСМ документах. */
        public readonly ?Backlog $backlog,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            address: $r->str('Address'),
            port: $r->int('Port'),
            errors: $r->obj('Errors', ErrorsIsm::fromArray(...)),
            backlog: $r->obj('Backlog', Backlog::fromArray(...)),
        );
    }
}
