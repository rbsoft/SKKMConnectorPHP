<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Support\Reader;

/**
 * Данные для отображения QR-кода чека.
 */
final class QrCheckData
{
    public function __construct(
        /** Дата создания документа. */
        public readonly ?string $date,
        /** Сумма чека. */
        public readonly float $amount,
        /** Фискальный накопитель. */
        public readonly ?string $fn,
        /** Фискальный документ. */
        public readonly int $fd,
        /** Фискальный признак. */
        public readonly ?string $fp,
        /** Тип операции. */
        public readonly int $n,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            date: $r->str('Date'),
            amount: $r->float('Amount'),
            fn: $r->str('Fn'),
            fd: $r->int('Fd'),
            fp: $r->str('Fp'),
            n: $r->int('N'),
        );
    }
}
