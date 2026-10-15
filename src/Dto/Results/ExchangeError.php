<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Support\Reader;

/**
 * Код и описание ошибки обмена (ФН, сеть, ИСМ).
 */
final class ExchangeError
{
    public function __construct(
        /** Код ошибки. */
        public readonly int $code,
        /** Описание ошибки. */
        public readonly ?string $description,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            code: $r->int('Code'),
            description: $r->str('Description'),
        );
    }
}
