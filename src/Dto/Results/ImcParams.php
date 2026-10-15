<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Support\Reader;

/**
 * Параметры проверки кода маркировки позиции.
 */
final class ImcParams
{
    public function __construct(
        /** Тип кода маркировки. */
        public readonly ?string $imcType,
        /** Код маркировки. */
        public readonly ?string $imc,
        /** Планируемый статус товара. */
        public readonly ?string $itemEstimatedStatus,
        /** Режим обработки кода маркировки. */
        public readonly int $imcModeProcessing,
        /** Результат проверки сведений о товаре. */
        public readonly ?ItemInfoCheckResult $itemInfoCheckResult,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            imcType: $r->str('imcType'),
            imc: $r->str('imc'),
            itemEstimatedStatus: $r->str('itemEstimatedStatus'),
            imcModeProcessing: $r->int('imcModeProcessing'),
            itemInfoCheckResult: $r->obj('itemInfoCheckResult', ItemInfoCheckResult::fromArray(...)),
        );
    }
}
