<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Support\Reader;

/**
 * Результат проверки кода маркировки.
 */
final class ItemInfoCheckResult
{
    public function __construct(
        /** Признак выполнения проверки КМ. */
        public readonly bool $imcCheckFlag,
        /** Результат проверки КМ. */
        public readonly bool $imcCheckResult,
        /** Корректность статуса информации о КМ. */
        public readonly bool $imcStatusInfo,
        /** Корректность планируемого статуса товара. */
        public readonly bool $imcEstimatedStatusCorrect,
        /** Признак автономного режима ККТ при проверке. */
        public readonly bool $ecrStandAloneFlag,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            imcCheckFlag: $r->bool('imcCheckFlag'),
            imcCheckResult: $r->bool('imcCheckResult'),
            imcStatusInfo: $r->bool('imcStatusInfo'),
            imcEstimatedStatusCorrect: $r->bool('imcEstimatedStatusCorrect'),
            ecrStandAloneFlag: $r->bool('ecrStandAloneFlag'),
        );
    }
}
