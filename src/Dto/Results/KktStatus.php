<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Dto\Enums\ShiftState;
use Skkm\Connector\Support\Reader;

/**
 * Состояние ККТ.
 */
final class KktStatus
{
    public function __construct(
        /** Присутствует ли фискальный накопитель. */
        public readonly bool $isFnPresent,
        /** Находится ли фискальный накопитель в состоянии ошибки. */
        public readonly bool $isFnError,
        /** Доступна ли информационная система маркировки. */
        public readonly bool $isIsmDisconnected,
        /** Доступен ли оператор фискальных данных. */
        public readonly bool $isOfdDisconnected,
        /** Предупреждения ФН. */
        public readonly ?Warnings $warnings,
        /** Номер смены. */
        public readonly int $shiftNumber,
        /** Номер фискального документа. */
        public readonly int $docNumber,
        /** Фискальный режим. */
        public readonly bool $isFiscal,
        /** Смена открыта. */
        public readonly bool $isShiftOpened,
        /** Смена истекла. */
        public readonly bool $isShiftExpired,
        /** Время получения данных. */
        public readonly ?string $computerTime,
        /** Время в часах устройства. */
        public readonly ?string $deviceTime,
        /** Открыт денежный ящик. */
        public readonly bool $isDrawerOpened,
        /** Наличие чековой ленты. */
        public readonly bool $isCheckPaperPresent,
        /** Открыта ли крышка. */
        public readonly bool $isCoverOpened,
        /** Аккумулятор разряжен. */
        public readonly bool $isBatteryLow,
        /** Открытый документ. */
        public readonly bool $isOpenDocument,
        /** Ширина чековой ленты. */
        public readonly int $lineLength,
        /** Данные о непереданных в ОФД документах. */
        public readonly ?Backlog $backlog = null,
        /** Состояние обмена с информационной системой маркировки. */
        public readonly ?ExchangeStatusIsm $ism = null,
        /** Номер фискального документа за смену. */
        public readonly int $docNumberInShift = 0,
        /** Сумма наличных в денежном ящике. */
        public readonly float $cashSum = 0.0,
        /** Сумма выручки. */
        public readonly float $totalSum = 0.0,
        /** Время открытия кассовой смены. */
        public readonly ?string $openShiftTime = null,
        /** Наличие контрольной ленты. */
        public readonly bool $isControlPaperPresent = false,
        /** Ожидание продолжения печати. */
        public readonly bool $isWaitContinuePrint = false,
        /** Ширина чековой ленты в пикселях. */
        public readonly int $lineLengthPixels = 0,
        /** Идентификатор текущей задачи. */
        public readonly ?string $taskId = null,
        /** Код ошибки. */
        public readonly int $error = 0,
        /** Признак занятости устройства. */
        public readonly bool $isBusy = false,
        /** Код ошибки устройства по данным драйвера. */
        public readonly int $errorCode = 0,
        /** Описание ошибки устройства по данным драйвера. */
        public readonly ?string $errorCodeDescription = null,
        /** Режим по данным драйвера. */
        public readonly int $driverMode = 0,
        /** Описание режима по данным драйвера. */
        public readonly ?string $driverModeDescription = null,
        /** Специальный режим по данным драйвера. */
        public readonly int $driverAdvancedMode = 0,
        /** Описание специального режима по данным драйвера. */
        public readonly ?string $driverAdvancedModeDescription = null,
        /** Статус состояния лицензии. */
        public readonly int $licenseStatus = 0,
        /** Описание лицензии. */
        public readonly ?ServerLicense $license = null,
        /** Время последней проверки лицензии. */
        public readonly ?string $licenseUpdated = null,
    ) {
    }

    /** Состояние смены по флагам: закрыта / открыта / истекла. */
    public function shiftState(): ShiftState
    {
        if ($this->isShiftExpired) {
            return ShiftState::Expired;
        }

        return $this->isShiftOpened ? ShiftState::Opened : ShiftState::Closed;
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            isFnPresent: $r->bool('IsFnPresent'),
            isFnError: $r->bool('IsFnError'),
            isIsmDisconnected: $r->bool('IsIsmDisconnected'),
            isOfdDisconnected: $r->bool('IsOfdDisconnected'),
            warnings: $r->obj('Warnings', Warnings::fromArray(...)),
            shiftNumber: $r->int('ShiftNumber'),
            docNumber: $r->int('DocNumber'),
            isFiscal: $r->bool('IsFiscal'),
            isShiftOpened: $r->bool('IsShiftOpened'),
            isShiftExpired: $r->bool('IsShiftExpired'),
            computerTime: $r->str('ComputerTime'),
            deviceTime: $r->str('DeviceTime'),
            isDrawerOpened: $r->bool('IsDrawerOpened'),
            isCheckPaperPresent: $r->bool('IsCheckPaperPresent'),
            isCoverOpened: $r->bool('IsCoverOpened'),
            isBatteryLow: $r->bool('IsBatteryLow'),
            isOpenDocument: $r->bool('IsOpenDocument'),
            lineLength: $r->int('LineLength'),
            backlog: $r->obj('Backlog', Backlog::fromArray(...)),
            ism: $r->obj('Ism', ExchangeStatusIsm::fromArray(...)),
            docNumberInShift: $r->int('DocNumberInShift'),
            cashSum: $r->float('CashSum'),
            totalSum: $r->float('TotalSum'),
            openShiftTime: $r->str('OpenShiftTime'),
            isControlPaperPresent: $r->bool('IsControlPaperPresent'),
            isWaitContinuePrint: $r->bool('IsWaitContinuePrint'),
            lineLengthPixels: $r->int('LineLengthPixels'),
            taskId: $r->str('TaskId'),
            error: $r->int('Error'),
            isBusy: $r->bool('IsBusy'),
            errorCode: $r->int('ErrorCode'),
            errorCodeDescription: $r->str('ErrorCodeDescription'),
            driverMode: $r->int('DriverMode'),
            driverModeDescription: $r->str('DriverModeDescription'),
            driverAdvancedMode: $r->int('DriverAdvancedMode'),
            driverAdvancedModeDescription: $r->str('DriverAdvancedModeDescription'),
            licenseStatus: $r->int('LicenseStatus'),
            license: $r->obj('License', ServerLicense::fromArray(...)),
            licenseUpdated: $r->str('LicenseUpdated'),
        );
    }
}
