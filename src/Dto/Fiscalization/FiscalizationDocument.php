<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Fiscalization;

use Skkm\Connector\Dto\Enums\FiscalizationOperationType;
use Skkm\Connector\Support\Reader;

/**
 * Результат фискализации (ответ).
 */
final class FiscalizationDocument
{
    public function __construct(
        /** Тип операции фискализации (enum FiscalizationOperationType). */
        public readonly FiscalizationOperationType $operationType,
        /** Регистрационный номер ККТ. */
        public readonly string $rnNumber,
        /** Коды систем налогообложения. */
        public readonly string $taxationSystems,
        /** ИНН организации. */
        public readonly string $vatin,
        /** Название организации. */
        public readonly string $companyName,
        /** Версия ФФД ККТ. */
        public readonly string $ffdVersionKkt,
        /** Версия ФФД ФН. */
        public readonly string $ffdVersionFn,
        /** Признак фискального режима. */
        public readonly bool $isFiscal,
        /** Идентификатор документа фискализации. */
        public readonly string $docId,
        /** Название устройства. */
        public readonly string $deviceName,
        /** Номер смены. */
        public readonly int $shiftNumber,
        /** Номер фискального документа. */
        public readonly int $docNumber,
        /** Фискальный признак документа. */
        public readonly string $fiscalSign,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            operationType: FiscalizationOperationType::tryFrom($r->int('OperationType')) ?? FiscalizationOperationType::Registration,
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
