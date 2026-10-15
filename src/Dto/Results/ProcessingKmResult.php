<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Support\Reader;

/**
 * Результат проверки кода маркировки в ОИСМ.
 */
final class ProcessingKmResult
{
    public function __construct(
        /** Идентификатор запроса КМ. */
        public readonly ?string $guid,
        /** Итог проверки кода маркировки. */
        public readonly bool $result,
        /** Код результата проверки (тег 2106). */
        public readonly int $resultCode,
        /** Статус информации о КМ (тег 2109). */
        public readonly ?int $statusInfo,
        /** Код обработки запроса (тег 2105). */
        public readonly int $handleCode,
        /** Статус получения результата от ОИСМ. */
        public readonly int $requestStatus,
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
            guid: $r->str('Guid'),
            result: $r->bool('Result'),
            resultCode: $r->int('ResultCode'),
            statusInfo: $r->raw('StatusInfo') === null ? null : $r->int('StatusInfo'),
            handleCode: $r->int('HandleCode'),
            requestStatus: $r->int('RequestStatus'),
            code: $r->int('Code'),
            description: $r->str('Description'),
        );
    }
}
