<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Marking;

use Skkm\Connector\Support\Reader;

/**
 * Результат проверки кодов маркировки через внешний сервис.
 */
final class MarkingVerifyResult
{
    /**
     * @param CodeMarkInfo[] $codes
     */
    public function __construct(
        public readonly int $code,
        public readonly string $description,
        public readonly array $codes,
        public readonly string $reqId,
        public readonly int $reqTimestamp,
        public readonly bool $isCheckedOffline,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            code: $r->int('Code'),
            description: $r->string('Description'),
            codes: $r->listOf('Codes', CodeMarkInfo::fromArray(...)),
            reqId: $r->string('ReqId'),
            reqTimestamp: $r->int('ReqTimestamp'),
            isCheckedOffline: $r->bool('IsCheckedOffline'),
        );
    }
}
