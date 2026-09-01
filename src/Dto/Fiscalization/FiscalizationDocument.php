<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Fiscalization;

use Skkm\Connector\Support\Reader;

/**
 * Результат фискализации (ответ).
 */
final class FiscalizationDocument
{
    public function __construct(
        public readonly int $operationType,
        public readonly string $rnNumber,
        public readonly string $taxationSystems,
        public readonly string $vatin,
        public readonly string $companyName,
        public readonly string $ffdVersionKkt,
        public readonly string $ffdVersionFn,
        public readonly bool $isFiscal,
        public readonly string $docId,
        public readonly string $deviceName,
        public readonly int $shiftNumber,
        public readonly int $docNumber,
        public readonly string $fiscalSign,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            operationType: $r->int('OperationType'),
            rnNumber: $r->string('RnNumber'),
            taxationSystems: $r->string('TaxationSystems'),
            vatin: $r->string('Vatin'),
            companyName: $r->string('CompanyName'),
            ffdVersionKkt: $r->string('FfdVersionKkt'),
            ffdVersionFn: $r->string('FfdVersionFn'),
            isFiscal: $r->bool('IsFiscal'),
            docId: $r->string('DocId'),
            deviceName: $r->string('DeviceName'),
            shiftNumber: $r->int('ShiftNumber'),
            docNumber: $r->int('DocNumber'),
            fiscalSign: $r->string('FiscalSign'),
        );
    }
}
