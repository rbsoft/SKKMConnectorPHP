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
        /** Исполнение ФН. */
        public readonly ?string $execution,
        /** ФН содержит URI сервера обновления ключей (ОКП). */
        public readonly bool $fnContainsKeysUpdaterServerUri,
        /** Количество оставшихся регистраций. */
        public readonly int $fiscalizationsFree,
        /** Номер документа регистрации фискального накопителя. */
        public readonly ?string $fiscalizationDocumentNumber,
        /** Фаза жизни ФН: init, configured, fiscalMode, postFiscalMode, accessArchive, unknown. */
        public readonly ?string $livePhase,
        /** Версия ФН. */
        public readonly ?string $version,
        /** Количество проведённых фискализаций */
        public readonly int $fiscalizationsCount,
        /** Дата и время последней фискализации. */
        public readonly ?string $fiscalizationDateTime,
        /** Регистрационный номер ККТ (РНМ). */
        public readonly ?string $rnNumber,
        /** Адрес сайта ФНС, напечатанный на чеке. */
        public readonly ?string $fnsUrl,
        /** Email отправителя электронных чеков. */
        public readonly ?string $senderEmail,
        /** Код систем налогообложения */
        public readonly int $taxVariant,
        /** Код причины перерегистрации / изменения параметров. */
        public readonly int $reasonCode,
        /** Версия ФФД */
        public readonly ?string $ffdVersion,
        /** Заводской номер фискального накопителя. */
        public readonly ?string $serialNumber,
        /** Наименование организации */
        public readonly ?string $organizationName,
        /** ИНН владельца ККТ. */
        public readonly ?string $vatin,
        /** Дата окончания срока действия ФН. */
        public readonly ?string $validityDate,
        /** Адрес расчётов */
        public readonly ?string $saleAddress,
        /** Место расчётов */
        public readonly ?string $saleLocation,
        /** Признак агента (тег 1057). */
        public readonly int $signOfAgent,
        /** Номер автомата */
        public readonly ?string $automaticNumber,
        /** Оператор фискальных данных */
        public readonly ?Ofd $ofd,
        /** Предупреждения ФН */
        public readonly ?Warnings $warnings,
        /** Разрешённые режимы работы ККТ */
        public readonly ?FnModes $modes,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            execution: $r->str('Execution'),
            fnContainsKeysUpdaterServerUri: $r->bool('FnContainsKeysUpdaterServerUri'),
            fiscalizationsFree: $r->int('FiscalizationsFree'),
            fiscalizationDocumentNumber: $r->str('FiscalizationDocumentNumber'),
            livePhase: $r->str('LivePhase'),
            version: $r->str('Version'),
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
