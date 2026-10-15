<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Dto\Enums\ShiftState;
use Skkm\Connector\Support\Reader;

/**
 * Фискальный блок ответа сервера (результат печати чека и т.п.).
 */
final class FiscalResult
{
    public function __construct(
        /** Время операции. */
        public readonly ?string $dateTime,
        
        /** Название устройства. */
        public readonly ?string $deviceName,
        
        /** Идентификатор документа. */
        public readonly ?string $docId,
        
        /** Адрес сайта ФНС. */
        public readonly ?string $fnsUrl,
        
        /** Номер фискального накопителя. */
        public readonly ?string $fnNumber,
        
        /** Регистрационный номер ККТ. */
        public readonly ?string $rnNumber,
        
        /** Дата/время документа по часам ФН. */
        public readonly ?string $fiscalDateTime,
        
        /** Фискальный признак документа. */
        public readonly ?string $fiscalSign,
        
        /** Номер смены. */
        public readonly int $shiftNumber,
        
        /** Номер фискального документа. */
        public readonly int $fiscalNumber,

        /** Состояние смены. */
        public readonly ?ShiftState $shiftState = null,

        /** Сумма наличных в ящике. */
        public readonly ?float $cashSum = null,

        /** Состояние денежного ящика. */
        public readonly ?CashDrawer $cashDrawer = null,

        /** Очередь непереданных в ОФД документов. */
        public readonly ?Backlog $backlog = null,

        /** Дополнительные параметры вывода (статус ККТ, вложенный в Result). */
        public readonly ?FiscalOutputParameters $outputParameters = null,
        /** Итоги смены. */
        public readonly ?ResShiftTotal $shiftTotal = null,
        /** Необнуляемые итоги. */
        public readonly ?OverallTotals $overallTotals = null,
        /** Сведения об устройстве. */
        public readonly ?Device $deviceInfo = null,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            dateTime: $r->str('datetime'),
            deviceName: $r->str('deviceName'),
            docId: $r->str('docId'),
            fnsUrl: $r->str('fnsUrl'),
            fnNumber: $r->str('fnNumber'),
            rnNumber: $r->str('rnNumber'),
            fiscalDateTime: $r->str('fiscalDatetime'),
            fiscalSign: $r->str('fiscalSign'),
            shiftNumber: $r->int('shiftNumber'),
            fiscalNumber: $r->int('fiscalNumber'),
            shiftState: ShiftState::tryFrom($r->int('ShiftState')),
            cashSum: $r->raw('CashSum') === null ? null : $r->float('CashSum'),
            cashDrawer: $r->obj('CashDrawer', CashDrawer::fromArray(...)),
            backlog: $r->obj('Backlog', Backlog::fromArray(...)),
            outputParameters: $r->obj('OutputParameters', FiscalOutputParameters::fromArray(...)),
            shiftTotal: $r->obj('ShiftTotal', ResShiftTotal::fromArray(...)),
            overallTotals: $r->obj('OverallTotals', OverallTotals::fromArray(...)),
            deviceInfo: $r->obj('DeviceInfo', Device::fromArray(...)),
        );
    }
}
