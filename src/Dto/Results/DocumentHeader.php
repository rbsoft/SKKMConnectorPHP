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
        /** Название организации. */
        public readonly ?string $organizationInfo,
        /** Заводской номер ККТ. */
        public readonly ?string $serialNumber,
        /** ИНН организации. */
        public readonly ?string $vatin,
        /** Кассир. */
        public readonly ?string $cashier,
        /** Регистрационный номер ККТ. */
        public readonly ?string $rnNumber,
        /** Фискальный накопитель. */
        public readonly ?string $fn,
        /** Адрес сайта уполномоченного органа (ФНС) в сети «Интернет». */
        public readonly ?string $fnsUrl,
        /** Номер смены. */
        public readonly int $shiftNumber,
        /** Номер фискального документа. */
        public readonly int $docNumber,
        /** Фискальный признак документа. */
        public readonly ?string $fiscalSign,
        /** Наименование провайдера ОФД. */
        public readonly ?string $ofdOrganizationName,
        /** ИНН провайдера ОФД. */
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
