<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Support\Reader;

/**
 * Ответ операций маркировки без данных: открытие/закрытие сессии регистрации КМ, подтверждение КМ.
 */
final class BooleanResponse
{
    public function __construct(
        /** Код ошибки. */
        public readonly int $code = 0,
        /** Описание результата. */
        public readonly ?string $description = null,
        /** Признак успешного выполнения операции. */
        public readonly bool $success = false,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            code: $r->int('Code'),
            description: $r->str('Description'),
            success: $r->bool('Success'),
        );
    }
}
