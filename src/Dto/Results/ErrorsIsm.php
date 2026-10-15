<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Support\Reader;

/**
 * Ошибки обмена с ИСМ.
 */
final class ErrorsIsm
{
    public function __construct(
        /** Код команды фискального накопителя. */
        public readonly int $fnCommandCode,
        /** Номер документа. */
        public readonly int $documentNumber,
        /** Время последнего успешного подключения. */
        public readonly ?string $lastSuccessConnectionDateTime,
        /** Ошибка фискального накопителя. */
        public readonly ?ExchangeError $fn,
        /** Ошибка сети. */
        public readonly ?ExchangeError $network,
        /** Ошибка ИСМ. */
        public readonly ?ExchangeError $ism,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            fnCommandCode: $r->int('FnCommandCode'),
            documentNumber: $r->int('DocumentNumber'),
            lastSuccessConnectionDateTime: $r->str('LastSuccessConnectionDateTime'),
            fn: $r->obj('Fn', ExchangeError::fromArray(...)),
            network: $r->obj('Network', ExchangeError::fromArray(...)),
            ism: $r->obj('Ism', ExchangeError::fromArray(...)),
        );
    }
}
