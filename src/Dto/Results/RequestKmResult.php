<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Support\Reader;

/**
 * Результат локальной проверки кода маркировки.
 */
final class RequestKmResult
{
    public function __construct(
        /** Связь с ОИСМ на момент запроса. */
        public readonly bool $ismConnected,
        /** Проверка формата КМ прошла успешно. */
        public readonly bool $formatChecking,
        /** Проверка КМ поставлена в обработку. */
        public readonly bool $checking,
        /** Результат проверки, если уже доступен. */
        public readonly bool $checkingResult,
        /** Штрихкод после приведения (со спецсимволами GS). */
        public readonly ?string $barcode,
        /** Код ошибки (0 — проверка проведена успешно). */
        public readonly int $code = 0,
        /** Описание результата. */
        public readonly ?string $description = null,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            ismConnected: $r->bool('ISMConnected'),
            formatChecking: $r->bool('FormatChecking'),
            checking: $r->bool('Checking'),
            checkingResult: $r->bool('CheckingResult'),
            barcode: $r->str('Barcode'),
            code: $r->int('Code'),
            description: $r->str('Description'),
        );
    }
}
