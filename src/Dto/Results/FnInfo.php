<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Support\Reader;

/**
 * Описание фискального накопителя (в C# — класс Fn; переименован, т.к. `Fn`
 * конфликтует с ключевым словом `fn` PHP).
 */
final class FnInfo
{
    public function __construct(
        public readonly int $fiscalizationsCount,
        public readonly ?string $fiscalizationDateTime,
        public readonly ?string $rnNumber,
        public readonly ?string $fnsUrl,
        public readonly ?string $senderEmail,
        public readonly int $taxVariant,
        public readonly int $reasonCode,
        public readonly ?string $ffdVersion,
        public readonly ?string $serialNumber,
        public readonly ?string $organizationName,
        public readonly ?string $vatin,
        public readonly ?string $validityDate,
        public readonly ?string $saleAddress,
        public readonly ?string $saleLocation,
        public readonly int $signOfAgent,
        public readonly ?string $automaticNumber,
        public readonly ?Ofd $ofd,
        public readonly ?Warnings $warnings,
        public readonly ?FnModes $modes,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            fiscalizationsCount: $r->int('FiscalizationsCount'),
            fiscalizationDateTime: $r->str('FiscalizationDateTime'),
            rnNumber: $r->str('RnNumber'),
            fnsUrl: $r->str('FnsUrl'),
            senderEmail: $r->str('SenderEmail'),
            taxVariant: $r->int('TaxVariant'),
            reasonCode: $r->int('ReasonCode'),
            ffdVersion: $r->str('FfdVersion'),
            serialNumber: $r->str('SerialNumber'),
            organizationName: $r->str('OrganizationName'),
            vatin: $r->str('Vatin'),
            validityDate: $r->str('ValidityDate'),
            saleAddress: $r->str('SaleAddress'),
            saleLocation: $r->str('SaleLocation'),
            signOfAgent: $r->int('SignOfAgent'),
            automaticNumber: $r->str('AutomaticNumber'),
            ofd: $r->obj('Ofd', Ofd::fromArray(...)),
            warnings: $r->obj('Warnings', Warnings::fromArray(...)),
            modes: $r->obj('Modes', FnModes::fromArray(...)),
        );
    }
}
