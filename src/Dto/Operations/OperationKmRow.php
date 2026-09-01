<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Operations;

use Skkm\Connector\Support\Reader;

/**
 * Строка журнала кодов маркировки операции.
 */
final class OperationKmRow
{
    /**
     * @param string[] $docIds
     */
    public function __construct(
        public readonly string $cis,
        public readonly ?string $checkedAt,
        public readonly string $printView,
        public readonly string $message,
        public readonly int $checkStatus,
        public readonly string $positionName,
        public readonly array $docIds,
        public readonly int $salePrice,
        public readonly string $deviceName,
        public readonly string $markId,
        public readonly int $kmVerificationMethod,
        public readonly int $kmCheckInitiator,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            cis: $r->string('Cis'),
            checkedAt: $r->str('CheckedAt'),
            printView: $r->string('PrintView'),
            message: $r->string('Message'),
            checkStatus: $r->int('CheckStatus'),
            positionName: $r->string('PositionName'),
            docIds: $r->stringList('DocIds'),
            salePrice: $r->int('SalePrice'),
            deviceName: $r->string('DeviceName'),
            markId: $r->string('MarkId'),
            kmVerificationMethod: $r->int('KmVerificationMethod'),
            kmCheckInitiator: $r->int('KmCheckInitiator'),
        );
    }
}
