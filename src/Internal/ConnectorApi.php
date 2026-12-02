<?php

declare(strict_types=1);

namespace RBSoftSkkm\Internal;

use RBSoftSkkm\Enums\CheckType;
use RBSoftSkkm\Enums\QueueTaskStatus;
use RBSoftSkkm\Enums\ShiftState;
use RBSoftSkkm\Results\DeviceListResponse;

/**
 * Запросы к Серверу ККМ. Порт SkkmConnector.Api.cs 1.34.42.
 *
 * @internal
 */
trait ConnectorApi
{
    public function Ping(): bool
    {
        return $this->Call('GET', 'ping', null, function (mixed $r): void {
            $this->Product = JsonRead::Str($r, 'product');
            $this->ServerVersion = JsonRead::Str($r, 'version');
        });
    }

    public function GetVersion(): bool
    {
        return $this->Call('GET', 'version', null, function (mixed $r): void {
            $this->ServerVersion = JsonRead::Str($r, 'ServerVersion');
        });
    }

    public function GetDeviceList(): bool
    {
        return $this->Call('GET', 'kkt/list', null, function (mixed $r): void {
            $this->DeviceList = $this->ReadDeviceList($r);
        });
    }

    public function GetDeviceListByPool(): bool
    {
        $ok = $this->Call('GET', 'kkt/list/byPool?pool='.rawurlencode($this->Pool), null, function (mixed $r): void {
            $devices = [];
            foreach (JsonRead::Items($r) as $name) {
                $device = new DeviceListResponse();
                $device->DeviceName = JsonRead::Text($name);
                $devices[] = $device;
            }
            $this->DeviceList = $devices;
        });
        if ($ok && $this->DeviceList === []) {
            $this->ErrorCode = 400;
            $this->ErrorDescription = 'Пул пустой, либо нет такого пула!';

            return false;
        }

        return $ok;
    }

    public function GetKktInfo(): bool
    {
        return $this->Call('GET', 'kkt?'.$this->DeviceQuery(), null, $this->ReadKktInfo(...));
    }

    public function GetStatus(): bool
    {
        return $this->Call('GET', 'kkt/status?'.$this->DeviceQuery(), null, $this->ReadStatus(...));
    }

    public function GetShiftStatus(): bool
    {
        return $this->Call('GET', 'kkt/shift/status?'.$this->DeviceQuery(), null, function (mixed $r): void {
            $this->ShiftNumber = JsonRead::Int($r, 'ShiftNumber');
            $this->CheckNumber = JsonRead::Int($r, 'CheckNumber');
            $this->ShiftState = JsonRead::Enum($r, 'ShiftState', ShiftState::class);
            $this->ReadBacklog(JsonRead::Get($r, 'Backlog'));
        });
    }

    public function GetLineLength(): bool
    {
        return $this->Call('GET', 'kkt/lineLength?'.$this->DeviceQuery(), null, function (mixed $r): void {
            $this->DeviceLineLength = JsonRead::Int($r, 'LineLength');
            $this->DeviceLineLengthPixels = JsonRead::Int($r, 'LineLengthPixels');
        });
    }

    public function GetTotals(): bool
    {
        return $this->Call('GET', 'kkt/counters/shift?'.$this->DeviceQuery(), null, function (mixed $r): void {
            $this->ReadShiftTotal($r);
            $this->ShiftNumber = JsonRead::IntOr($r, 'ShiftNumber', $this->ShiftNumber);
            $drawer = JsonRead::Get($r, 'CashDrawer');
            if (JsonRead::Exists($drawer)) {
                $this->CashBalance = JsonRead::Dec($drawer, 'Sum');
            }
        });
    }

    public function GetOverall(): bool
    {
        return $this->Call('GET', 'kkt/counters/overall?'.$this->DeviceQuery(), null, function (mixed $r): void {
            $counters = JsonRead::Get($r, 'Counters');
            $this->Counter = $this->ReadCounters($counters);
            $this->NonZeroSum = JsonRead::Dec(JsonRead::Get($counters, 'Sales'), 'Sum');
            $drawer = JsonRead::Get($r, 'CashDrawer');
            if (JsonRead::Exists($drawer)) {
                $this->CashAmount = JsonRead::Dec($drawer, 'Sum');
            }
        });
    }

    public function OpenShift(): bool
    {
        return $this->Call('POST', 'shift/open', $this->CheckBase(), $this->ReadOpenShift(...));
    }

    public function OpenShiftAsync(): bool
    {
        return $this->PostTask('shift/open/async', $this->CheckBase());
    }

    public function CloseShift(): bool
    {
        return $this->Call('POST', 'shift/z', $this->CheckBase(), $this->ReadCloseShift(...));
    }

    public function CloseShiftAsync(): bool
    {
        return $this->PostTask('shift/z/async', $this->CheckBase());
    }

    public function ReportX(): bool
    {
        return $this->Call('POST', 'shift/x', $this->CheckBase(), $this->ReadReport(...));
    }

    public function ReportXAsync(): bool
    {
        return $this->PostTask('shift/x/async', $this->CheckBase());
    }

    public function ReportSettlement(): bool
    {
        return $this->Call('POST', 'report/settlement', $this->CheckBase(), $this->ReadReport(...));
    }

    public function ReportSettlementAsync(): bool
    {
        return $this->PostTask('report/settlement/async', $this->CheckBase());
    }

    public function GetOpenShiftResult(): bool
    {
        return $this->GetDocument('shift/open');
    }

    public function GetCloseShiftResult(): bool
    {
        return $this->GetDocument('shift/z');
    }

    public function GetReportXResult(): bool
    {
        return $this->GetDocument('shift/x');
    }

    public function GetReportSettlementResult(): bool
    {
        return $this->GetDocument('report/settlement');
    }

    /** Список открытий смен. Обязателен DeviceName; FromDate/ToDate/ShiftNumber/IsProcessed — по желанию. */
    public function GetOpenShiftList(): bool
    {
        return $this->GetReportList('shift/open/list');
    }

    /** Список Z-отчётов. Обязателен DeviceName; FromDate/ToDate/ShiftNumber/IsProcessed — по желанию. */
    public function GetCloseShiftList(): bool
    {
        return $this->GetReportList('shift/z/list');
    }

    /** Список X-отчётов. Обязателен DeviceName; FromDate/ToDate/ShiftNumber/IsProcessed — по желанию. */
    public function GetReportXList(): bool
    {
        return $this->GetReportList('shift/x/list');
    }

    /** Список отчётов о состоянии расчётов. Обязателен DeviceName; FromDate/ToDate/ShiftNumber/IsProcessed — по желанию. */
    public function GetReportSettlementList(): bool
    {
        return $this->GetReportList('report/settlement/list');
    }

    public function PrintCheck(): bool
    {
        return $this->Call('POST', 'check', $this->CheckBody(), $this->ReadFiscalResult(...));
    }

    public function PrintCheckAsync(): bool
    {
        return $this->PostTask('check/async', $this->CheckBody());
    }

    public function GetCheck(): bool
    {
        return $this->GetDocument('check');
    }

    /** Список чеков. Обязателен DeviceName; FromDate/ToDate/ShiftNumber/IsProcessed — по желанию. */
    public function GetCheckList(): bool
    {
        return $this->GetReportList('check/list', $this->ReadCheckList(...));
    }

    public function GetFiscalSign(): bool
    {
        return $this->Call('GET', "check/fiscalSign?docNumber={$this->CheckNumber}&".$this->DeviceQuery(), null, function (mixed $r): void {
            if ($this->ok) {
                $this->FiscalSign = JsonRead::Text($r);
            }
        });
    }

    public function PrintCheckCopy(): bool
    {
        return $this->Call('POST', 'check/copy', self::Obj([
            'DeviceName' => $this->DeviceName,
            'DocId' => $this->DocId,
        ]));
    }

    public function PrintCheckCopyLast(): bool
    {
        return $this->Call('POST', 'check/copy/last?'.$this->DeviceQuery());
    }

    public function PrintCheckCorrection120(): bool
    {
        return $this->Call('POST', 'correction120', $this->CheckBody(), $this->ReadFiscalResult(...));
    }

    public function PrintCheckCorrection120Async(): bool
    {
        return $this->PostTask('correction120/async', $this->CheckBody());
    }

    public function PrintCheckCorrection105(): bool
    {
        return $this->Call('POST', 'correction105', $this->Correction105Body(), $this->ReadFiscalResult(...));
    }

    public function PrintCheckCorrection105Async(): bool
    {
        return $this->PostTask('correction105/async', $this->Correction105Body());
    }

    public function GetCorrection120(): bool
    {
        return $this->GetDocument('correction120');
    }

    /** Список чеков коррекции ФФД 1.2. Обязателен DeviceName; FromDate/ToDate/ShiftNumber/IsProcessed — по желанию. */
    public function GetCorrection120List(): bool
    {
        return $this->GetReportList('correction120/list', $this->ReadCheckList(...));
    }

    public function GetCorrection105(): bool
    {
        return $this->GetDocument('correction105');
    }

    /** Список чеков коррекции ФФД 1.0.5. Обязателен DeviceName; FromDate/ToDate/ShiftNumber/IsProcessed — по желанию. */
    public function GetCorrection105List(): bool
    {
        return $this->GetReportList('correction105/list', $this->ReadCheckList(...));
    }

    public function CashIn(): bool
    {
        return $this->Call('POST', 'cashin', $this->CashBody(), $this->ReadCashDocument(...));
    }

    public function CashInAsync(): bool
    {
        return $this->PostTask('cashin/async', $this->CashBody());
    }

    public function CashOut(): bool
    {
        return $this->Call('POST', 'cashout', $this->CashBody(), $this->ReadCashDocument(...));
    }

    public function CashOutAsync(): bool
    {
        return $this->PostTask('cashout/async', $this->CashBody());
    }

    public function GetCashIn(): bool
    {
        return $this->GetDocument('cashin', $this->ReadCashDocument(...));
    }

    /** Список внесений. Обязателен DeviceName; FromDate/ToDate/ShiftNumber/IsProcessed — по желанию. */
    public function GetCashInList(): bool
    {
        return $this->GetReportList('cashin/list');
    }

    public function GetCashOut(): bool
    {
        return $this->GetDocument('cashout', $this->ReadCashDocument(...));
    }

    /** Список выемок. Обязателен DeviceName; FromDate/ToDate/ShiftNumber/IsProcessed — по желанию. */
    public function GetCashOutList(): bool
    {
        return $this->GetReportList('cashout/list');
    }

    public function OpenCashdrawer(): bool
    {
        return $this->Call('POST', 'cash/open', $this->CheckBase(), $this->ReadDocument(...));
    }

    public function GetCash(): bool
    {
        return $this->Call('GET', 'cash?'.$this->DeviceQuery(), null, function (mixed $r): void {
            $this->CashBalance = JsonRead::Dec($r, 'Sum');
        });
    }

    public function PrintSlip(): bool
    {
        return $this->Call('POST', 'slip', $this->SlipBody(), $this->ReadDocument(...));
    }

    public function PrintSlipAsync(): bool
    {
        return $this->PostTask('slip/async', $this->SlipBody());
    }

    public function GetSlip(): bool
    {
        return $this->GetDocument('slip');
    }

    /** Список слипов. Обязателен DeviceName; FromDate/ToDate/ShiftNumber/IsProcessed — по желанию. */
    public function GetSlipList(): bool
    {
        return $this->GetReportList('slip/list');
    }

    public function OpenSessionRegistrationKM(): bool
    {
        return $this->Call('POST', 'marking/session/open', self::Obj(['DeviceName' => $this->DeviceName]));
    }

    public function CloseSessionRegistrationKM(): bool
    {
        return $this->Call('POST', 'marking/session/close', self::Obj(['DeviceName' => $this->DeviceName]));
    }

    public function RequestKM(): bool
    {
        $this->Guid = self::NewGuid();

        return $this->Call('POST', 'marking/km/request', $this->RequestKmBody(), $this->ReadRequestKm(...));
    }

    public function GetProcessingKMResult(): bool
    {
        return $this->Call('GET', 'marking/km/result?'.$this->DeviceQuery(), null, $this->ReadProcessingKm(...));
    }

    public function ConfirmKM(): bool
    {
        return $this->Call('POST', 'marking/km/confirm', self::Obj([
            'DeviceName' => $this->DeviceName,
            'GUID' => $this->Guid,
            'ConfirmationType' => $this->ConfirmationType->value,
        ]));
    }

    public function VerifyMarking(): bool
    {
        return $this->VerifyCodes('marking/km/verify');
    }

    public function VerifyMarkingTsPiot(): bool
    {
        return $this->VerifyCodes('marking/km/tspiot/verify');
    }

    public function VerifyMarkingLmcz(): bool
    {
        return $this->VerifyCodes('marking/km/lmcz/verify');
    }

    private function VerifyCodes(string $path): bool
    {
        return $this->Call('POST', $path, self::Obj([
            'DeviceName' => $this->DeviceName,
            'Codes' => $this->CodeList(),
        ]), $this->ReadMarkingVerify(...));
    }

    public function GetTaskStatus(): bool
    {
        return $this->Call('GET', 'task/status?'.$this->IdQuery(), null, function (mixed $r): void {
            $this->DateTime = JsonRead::Date($r, 'Date');
            $this->SentToPrint = JsonRead::Enum($r, 'SentToPrint', QueueTaskStatus::class);
            $this->NumberInQueue = JsonRead::Int($r, 'NumberInQueue');
            $this->QueueSize = JsonRead::Int($r, 'QueueSize');
            $this->TaskType = JsonRead::Enum($r, 'TaskType', CheckType::class);
            $this->PoolId = JsonRead::Str($r, 'PoolId');
            $this->ResultCode = JsonRead::Int($r, 'ResultCode');
            $this->ResultDescription = JsonRead::Str($r, 'ResultDescription');
            $header = JsonRead::Get($r, 'DocumentHeader');
            $this->ReadHeader($header);
            $this->DeviceSerialNumber = JsonRead::Str($header, 'SerialNumber');
            $this->FnSerialNumber = JsonRead::Str($header, 'Fn');
            $this->FiscalSign = JsonRead::StrOr($r, 'FiscalSign', $this->FiscalSign);
            $this->CheckNumber = JsonRead::IntOr($r, 'DocNumber', $this->CheckNumber);
            $this->ShiftNumber = JsonRead::IntOr($r, 'ShiftNumber', $this->ShiftNumber);
            $docId = JsonRead::Str($r, 'DocId');
            if ($docId !== '') {
                $this->DocId = $docId;
            }
            $this->DeviceName = JsonRead::StrOr($r, 'DeviceName', $this->DeviceName);
            $cashier = JsonRead::Get($header, 'Cashier');
            if (JsonRead::Exists($cashier)) {
                $this->CashierName = JsonRead::Text($cashier);
            }
        });
    }

    public function GetQueueTask(): bool
    {
        return $this->Call('GET', 'queue/task?taskId='.rawurlencode($this->DocId), null, $this->ReadQueueTask(...));
    }
}
