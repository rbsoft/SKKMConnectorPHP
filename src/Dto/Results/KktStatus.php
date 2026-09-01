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
        public readonly bool $isFnPresent,
        public readonly bool $isFnError,
        public readonly bool $isIsmDisconnected,
        public readonly bool $isOfdDisconnected,
        public readonly ?Warnings $warnings,
        public readonly int $shiftNumber,
        public readonly int $docNumber,
        public readonly bool $isFiscal,
        public readonly bool $isShiftOpened,
        public readonly bool $isShiftExpired,
        public readonly ?string $computerTime,
        public readonly ?string $deviceTime,
        public readonly bool $isDrawerOpened,
        public readonly bool $isCheckPaperPresent,
        public readonly bool $isCoverOpened,
        public readonly bool $isBatteryLow,
        public readonly bool $isOpenDocument,
        public readonly int $lineLength,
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
        );
    }
}
