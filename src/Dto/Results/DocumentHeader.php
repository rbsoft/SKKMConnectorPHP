<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Support\Reader;

/**
 * Заголовок фискального документа.
 */
final class DocumentHeader
{
    public function __construct(
        public readonly ?string $organizationInfo,
        public readonly ?string $serialNumber,
        public readonly ?string $vatin,
        public readonly ?string $cashier,
        public readonly ?string $rnNumber,
        public readonly ?string $fn,
        public readonly ?string $fnsUrl,
        public readonly int $shiftNumber,
        public readonly int $docNumber,
        public readonly ?string $fiscalSign,
        public readonly ?string $ofdOrganizationName,
        public readonly ?string $ofdVatin,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            organizationInfo: $r->str('OrganizationInfo'),
            serialNumber: $r->str('SerialNumber'),
            vatin: $r->str('Vatin'),
            cashier: $r->str('Cashier'),
            rnNumber: $r->str('RnNumber'),
            fn: $r->str('Fn'),
            fnsUrl: $r->str('FnsUrl'),
            shiftNumber: $r->int('ShiftNumber'),
            docNumber: $r->int('DocNumber'),
            fiscalSign: $r->str('FiscalSign'),
            ofdOrganizationName: $r->str('OfdOrganizationName'),
            ofdVatin: $r->str('OfdVatin'),
        );
    }
}
