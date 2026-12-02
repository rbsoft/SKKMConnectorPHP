<?php

declare(strict_types=1);

namespace RBSoftSkkm\Internal;

use RBSoftSkkm\Enums\AgentType;
use RBSoftSkkm\Enums\CheckTimeZone;
use RBSoftSkkm\Enums\CheckType;
use RBSoftSkkm\Enums\CorrectionTypes;
use RBSoftSkkm\Enums\DeviceClass;
use RBSoftSkkm\Enums\DeviceType;
use RBSoftSkkm\Enums\ElectronicPaymentMethod;
use RBSoftSkkm\Enums\KmConfirmationType;
use RBSoftSkkm\Enums\LicenseStatus;
use RBSoftSkkm\Enums\LineStyle;
use RBSoftSkkm\Enums\LocalModuleStatus;
use RBSoftSkkm\Enums\MarkingPlannedStatus;
use RBSoftSkkm\Enums\MeasureOfQuantity;
use RBSoftSkkm\Enums\QueueTaskStatus;
use RBSoftSkkm\Enums\ShiftState;
use RBSoftSkkm\Enums\SignCalculationObject;
use RBSoftSkkm\Enums\SignMethodCalculation;
use RBSoftSkkm\Enums\TaxSystem;
use RBSoftSkkm\Results\CodeMarkInfo;
use RBSoftSkkm\Results\Counter;
use RBSoftSkkm\Results\DeviceListResponse;
use RBSoftSkkm\Results\KktLicense;
use RBSoftSkkm\Results\ReportValue;

/**
 * Разбор ответа Сервера ККМ в свойства. Порт SkkmConnector.Response.cs 1.34.42.
 *
 * @internal
 */
trait ConnectorResponse
{
    private function ReadDevice(mixed $d): void
    {
        if (!JsonRead::Exists($d)) {
            return;
        }
        $this->DeviceModel = JsonRead::Str($d, 'Model');
        $this->DeviceSerialNumber = JsonRead::Str($d, 'SerialNumber');
        $this->DeviceFirmwareVersion = JsonRead::Str($d, 'FirmwareVersion');
        $this->DeviceConfigurationVersion = JsonRead::Str($d, 'ConfigurationVersion');
        $this->DeviceFfdVersion = JsonRead::Str($d, 'FfdVersion');
        $this->DeviceFnFfdVersion = JsonRead::Str($d, 'FnFfdVersion');
        $this->DeviceClass = JsonRead::Enum($d, 'DeviceClass', DeviceClass::class);
        $this->DeviceTimeZone = JsonRead::Enum($d, 'TimeZone', CheckTimeZone::class);
        $this->DeviceIsFiscal = JsonRead::Bool($d, 'IsFiscal');
        $licenses = [];
        foreach (JsonRead::Items(JsonRead::Get($d, 'KktLicenses')) as $license) {
            $item = new KktLicense();
            $item->Number = JsonRead::Int($license, 'Number');
            $item->Name = JsonRead::Str($license, 'Name');
            $item->ValidFrom = JsonRead::Date($license, 'ValidFrom');
            $item->ValidUntil = JsonRead::Date($license, 'ValidUntil');
            $item->UnitVersion = JsonRead::Str($license, 'UnitVersion');
            $item->Description = JsonRead::Str($license, 'Description');
            $item->IsActive = JsonRead::Bool($license, 'IsActive');
            $licenses[] = $item;
        }
        $this->KktLicenses = $licenses;
        $this->DeviceLineLength = JsonRead::IntOr($d, 'LineLength', $this->DeviceLineLength);
        $this->DeviceLineLengthPixels = JsonRead::IntOr($d, 'LineLengthPixels', $this->DeviceLineLengthPixels);
    }

    private function ReadStatus(mixed $s): void
    {
        $this->ShiftNumber = JsonRead::Int($s, 'ShiftNumber');
        $this->CheckNumber = JsonRead::Int($s, 'DocNumber');
        $this->CheckNumberInShift = JsonRead::Int($s, 'DocNumberInShift');
        $this->IsShiftOpened = JsonRead::Bool($s, 'IsShiftOpened');
        $this->IsShiftExpired = JsonRead::Bool($s, 'IsShiftExpired');
        $this->ShiftState = $this->IsShiftExpired ? ShiftState::Expired
            : ($this->IsShiftOpened ? ShiftState::Opened : ShiftState::Closed);
        $this->CashBalance = JsonRead::Dec($s, 'CashSum');
        $this->TotalSum = JsonRead::Dec($s, 'TotalSum');
        $this->OpenShiftDate = JsonRead::DateOrNull($s, 'OpenShiftTime');
        $this->ServerTime = JsonRead::Date($s, 'ComputerTime');
        $this->DeviceTime = JsonRead::Date($s, 'DeviceTime');
        $this->DeviceLineLength = JsonRead::Int($s, 'LineLength');
        $this->DeviceLineLengthPixels = JsonRead::Int($s, 'LineLengthPixels');
        $this->DeviceIsFiscal = JsonRead::Bool($s, 'IsFiscal');
        $this->IsFnPresent = JsonRead::Bool($s, 'IsFnPresent');
        $this->IsFnError = JsonRead::Bool($s, 'IsFnError');
        $this->IsIsmDisconnected = JsonRead::Bool($s, 'IsIsmDisconnected');
        $this->IsOfdDisconnected = JsonRead::Bool($s, 'IsOfdDisconnected');
        $this->IsDrawerOpened = JsonRead::Bool($s, 'IsDrawerOpened');
        $this->IsCheckPaperPresent = JsonRead::Bool($s, 'IsCheckPaperPresent');
        $this->IsControlPaperPresent = JsonRead::Bool($s, 'IsControlPaperPresent');
        $this->ErrorCodeDescription = JsonRead::Str($s, 'ErrorCodeDescription');
        $errorCode = JsonRead::Get($s, 'ErrorCode');
        if (JsonRead::Exists($errorCode)) {
            $text = trim(JsonRead::Text($errorCode));
            $this->ErrorCode = is_numeric($text) ? (int) (float) $text : 0;
        }
        $this->LicenseStatus = JsonRead::Enum($s, 'LicenseStatus', LicenseStatus::class);
        $this->ReadWarnings(JsonRead::Get($s, 'Warnings'));
        $this->ReadBacklog(JsonRead::Get($s, 'Backlog'));
    }

    private function ReadWarnings(mixed $w): void
    {
        if (!JsonRead::Exists($w)) {
            return;
        }
        $this->FnWarningsIsCriticalError = JsonRead::Bool($w, 'CriticalError');
        $this->FnWarningsIsMemoryOverflow = JsonRead::Bool($w, 'MemoryOverflow');
        $this->FnWarningsIsNeedReplacement = JsonRead::Bool($w, 'NeedReplacement');
        $this->FnWarningsIsOfdTimeout = JsonRead::Bool($w, 'OfdTimeout');
        $this->FnWarningsIsResourceExhausted = JsonRead::Bool($w, 'ResourceExhausted');
    }

    private function ReadBacklog(mixed $b): void
    {
        if (!JsonRead::Exists($b)) {
            return;
        }
        $this->BacklogDocumentsCounter = JsonRead::Int($b, 'DocumentsCounter');
        $this->BacklogDocumentFirstNumber = JsonRead::Int($b, 'DocumentFirstNumber');
        $this->BacklogDocumentFirstDateTime = JsonRead::Date($b, 'DocumentFirstDateTime');
    }

    private function ReadKktInfo(mixed $r): void
    {
        $this->ServerVersion = JsonRead::Str($r, 'ServerVersion');
        $status = JsonRead::Get($r, 'Status');
        if (JsonRead::Exists($status)) {
            $this->ReadStatus($status);
        }
        $this->ReadDevice(JsonRead::Get($r, 'Device'));
        $fn = JsonRead::Get($r, 'Fn');
        $this->FnSerialNumber = JsonRead::Str($fn, 'SerialNumber');
        $this->RnNumber = JsonRead::Str($fn, 'RnNumber');
        $this->FnFnsUrl = JsonRead::Str($fn, 'FnsUrl');
        $validity = JsonRead::Date($fn, 'ValidityDate');
        if ($validity != JsonRead::MinValue()) {
            $this->FnValidityDate = $validity->format('Y-m-d');
        }
        $this->OrganizationInfo = JsonRead::Str($fn, 'OrganizationName');
        $this->FnVatin = JsonRead::Str($fn, 'Vatin');
        $ofd = JsonRead::Get($fn, 'Ofd');
        $this->FnOfdName = JsonRead::Str($ofd, 'Name');
        $this->FnOfdVatin = JsonRead::Str($ofd, 'Vatin');
        $this->FnSaleAddress = JsonRead::Str($fn, 'SaleAddress');
        $this->FnSaleLocation = JsonRead::Str($fn, 'SaleLocation');
        $driver = JsonRead::Get($r, 'Driver');
        $this->DriverType = JsonRead::Str($driver, 'Type');
        $this->DriverVersion = JsonRead::Str($driver, 'Version');
        $this->DriverVendor = JsonRead::Str($driver, 'Vendor');
    }

    private function ReadOutputParameters(mixed $o): void
    {
        if (!JsonRead::Exists($o)) {
            return;
        }
        $shiftState = JsonRead::Enum($o, 'ShiftState', ShiftState::class);
        if ($shiftState !== null) {
            $this->ShiftState = $shiftState;
        }
        $this->ShiftNumber = JsonRead::IntOr($o, 'ShiftNumber', $this->ShiftNumber);
        $checkNumber = JsonRead::Int($o, 'CheckNumber');
        if ($checkNumber > 0) {
            $this->CheckNumber = $this->LastCheckNumber = $checkNumber;
        }
        $this->NumberOfChecks = JsonRead::IntOr($o, 'NumberOfChecks', $this->NumberOfChecks);
        $this->NumberOfDocuments = JsonRead::IntOr($o, 'NumberOfDocuments', $this->NumberOfDocuments);
        $this->DocumentsCounter = JsonRead::Int($o, 'DocumentsCounter');
        $this->DateTime = JsonRead::DateOrNull($o, 'DateTime');
        $this->ShiftClosingCheckNumber = JsonRead::IntOr($o, 'ShiftClosingCheckNumber', $this->ShiftClosingCheckNumber);
        $this->ResourcesFn = JsonRead::IntOr($o, 'ResourcesFn', $this->ResourcesFn);
        $this->FnValidityDate = JsonRead::StrOr($o, 'FnValidityDate', $this->FnValidityDate);
        $this->CashBalance = JsonRead::Dec($o, 'CashBalance');
        $this->ReadBacklog(JsonRead::Get($o, 'Backlog'));
        $this->ReadWarnings(JsonRead::Get($o, 'FnWarnings') ?? JsonRead::Get($o, 'Warnings'));
    }

    private function ReadHeader(mixed $h): void
    {
        $this->OrganizationInfo = JsonRead::Str($h, 'OrganizationInfo');
        $this->FnVatin = JsonRead::Str($h, 'Vatin');
        $this->RnNumber = JsonRead::Str($h, 'RnNumber');
        $this->FnFnsUrl = JsonRead::Str($h, 'FnsUrl');
        $this->FnOfdName = JsonRead::Str($h, 'OfdOrganizationName');
        $this->FnOfdVatin = JsonRead::Str($h, 'OfdVatin');
    }

    private function ReadShiftTotal(mixed $t): void
    {
        $this->Counter = $this->ReadCounters(JsonRead::Get($t, 'Counters'));
        $this->ReadShiftIncomeOutcome($t);
    }

    /** Внесения и выемки за смену: ShiftIncome и ShiftOutcome. */
    private function ReadShiftIncomeOutcome(mixed $t): void
    {
        $income = JsonRead::Get($t, 'ShiftIncome');
        $outcome = JsonRead::Get($t, 'ShiftOutcome');
        $this->ShiftIncomeSum = JsonRead::Dec($income, 'Sum');
        $this->ShiftIncomeCount = JsonRead::Int($income, 'Count');
        $this->ShiftOutcomeSum = JsonRead::Dec($outcome, 'Sum');
        $this->ShiftOutcomeCount = JsonRead::Int($outcome, 'Count');
    }

    /** @return list<Counter> */
    private function ReadCounters(mixed $c): array
    {
        $rows = [];
        $operations = [
            'Приход' => ['Sales', 'SalesCorrection'],
            'Возврат прихода' => ['SalesReturn', 'SalesReturnCorrection'],
            'Расход' => ['Purchases', 'PurchasesCorrection'],
            'Возврат расхода' => ['PurchasesReturn', 'PurchasesReturnCorrection'],
        ];
        foreach ($operations as $operation => [$dataName, $correctionName]) {
            $data = JsonRead::Get($c, $dataName);
            $correction = JsonRead::Get($c, $correctionName);
            if (!JsonRead::Exists($data) && !JsonRead::Exists($correction)) {
                continue;
            }
            $payments = JsonRead::Get($data, 'Payments');
            // Скидка и надбавка коррекции затирают скидку операции.
            $discount = JsonRead::Get($correction, 'Discount') ?? JsonRead::Get($data, 'Discount');
            $adding = JsonRead::Get($correction, 'Adding') ?? JsonRead::Get($data, 'Adding');
            $rows[] = new Counter(
                Operation: $operation,
                Count: JsonRead::Int($data, 'Count'),
                Sum: JsonRead::Dec($data, 'Sum'),
                SalesCorrectionCount: JsonRead::Int($correction, 'Count'),
                SalesCorrectionSum: JsonRead::Dec($correction, 'Sum'),
                Cash: JsonRead::Dec($payments, 'Cash'),
                Electronically: JsonRead::Dec($payments, 'Electronically'),
                Prepaid: JsonRead::Dec($payments, 'Prepaid'),
                Credit: JsonRead::Dec($payments, 'Credit'),
                Barter: JsonRead::Dec($payments, 'Barter'),
                DiscountSum: JsonRead::Dec($discount, 'Sum'),
                DiscountCount: JsonRead::Int($discount, 'Count'),
                AddingSum: JsonRead::Dec($adding, 'Sum'),
                AddingCount: JsonRead::Int($adding, 'Count'),
            );
        }

        return $rows;
    }

    private function ReadDocument(mixed $d): void
    {
        $this->ServerTime = JsonRead::Date($d, 'Date');
        $this->FiscalDatetime = JsonRead::Date($d, 'FiscalDate');
        $this->ReadOutputParameters(JsonRead::Get($d, 'OutputParameters'));
        $this->DocId = JsonRead::Str($d, 'DocId');
        $this->FiscalSign = JsonRead::Str($d, 'FiscalSign');
        $this->FnSerialNumber = JsonRead::Str($d, 'Fn');
        $this->TaskType = JsonRead::Enum($d, 'TaskType', CheckType::class);
        $this->PoolId = JsonRead::Str($d, 'PoolId');
        $this->ResultCode = JsonRead::Int($d, 'ResultCode');
        $this->ResultDescription = JsonRead::Str($d, 'ResultDescription');
        $this->IsProcessed = JsonRead::Bool($d, 'IsProcessed');
        $this->FnFFDVersion = JsonRead::Str($d, 'FfdVersion');
        $this->DrawerNumber = JsonRead::Int($d, 'DrawerNumber');
        $this->ServerVersion = JsonRead::Str($d, 'ServerVersion');
        $this->FnSaleAddress = JsonRead::Str($d, 'SaleAddress');
        $this->FnSaleLocation = JsonRead::Str($d, 'SaleLocation');
        $header = JsonRead::Get($d, 'DocumentHeader');
        $this->ReadHeader($header);
        $this->ReadDevice(JsonRead::Get($d, 'DeviceInfo'));
        $this->ReadShiftTotal(JsonRead::Get($d, 'ShiftTotal'));

        $correction = JsonRead::Get($d, 'CorrectionData');
        if (JsonRead::Exists($correction)) {
            $this->CorrectionDataType = JsonRead::Enum($correction, 'Type', CorrectionTypes::class);
            $this->CorrectionDataDescription = JsonRead::Str($correction, 'Description');
            $this->CorrectionDataDate = JsonRead::DateOrNull($correction, 'Date');
            $this->CorrectionDataNumber = JsonRead::Str($correction, 'Number');
        }
        $this->ShiftNumber = JsonRead::IntOr($d, 'ShiftNumber', $this->ShiftNumber);
        $this->CheckNumber = JsonRead::IntOr($d, 'DocNumber', $this->CheckNumber);
        $this->CheckNumberInShift = JsonRead::IntOr($d, 'DocNumberInShift', $this->CheckNumberInShift);
        $cashSum = JsonRead::Get($d, 'CashSum');
        if (JsonRead::Exists($cashSum)) {
            $text = trim(JsonRead::Text($cashSum));
            $this->CashBalance = is_numeric($text) ? (float) $text : 0.0;
        }
        $deviceName = JsonRead::Get($d, 'DeviceName');
        if (JsonRead::Exists($deviceName)) {
            $this->DeviceName = JsonRead::Text($deviceName);
        }
        $terminalId = JsonRead::Get($d, 'TerminalId');
        if (JsonRead::Exists($terminalId)) {
            $this->TerminalId = JsonRead::Text($terminalId);
        }
        $cashierName = JsonRead::Get($d, 'CashierName');
        if (JsonRead::Exists($cashierName)) {
            $this->CashierName = JsonRead::Text($cashierName);
        } else {
            $cashier = JsonRead::Get($header, 'Cashier');
            if (JsonRead::Exists($cashier)) {
                $this->CashierName = JsonRead::Text($cashier);
            }
        }
        $cashierVatin = JsonRead::Get($d, 'CashierVatin');
        if (JsonRead::Exists($cashierVatin)) {
            $this->CashierVatin = JsonRead::Text($cashierVatin);
        }
        $electronically = JsonRead::Get($d, 'Electronically');
        if (JsonRead::Exists($electronically)) {
            $this->IsElectronically = $electronically === true;
        }
        $taxType = JsonRead::Enum($d, 'TaxType', TaxSystem::class);
        $taxVariant = JsonRead::Enum($d, 'TaxVariant', TaxSystem::class);
        if ($taxType !== null) {
            $this->TaxVariant = $taxType;
        } elseif ($taxVariant !== null) {
            $this->TaxVariant = $taxVariant;
        }
        $payments = JsonRead::Get($d, 'Payments');
        if (JsonRead::Exists($payments)) {
            $this->Cash = $this->Pay($payments, 'Cash', 'Cash');
            $this->ElectronicPayment = $this->Pay($payments, 'Electronic', 'ElectronicPayment');
            $this->AdvancePayment = $this->Pay($payments, 'PrePaid', 'AdvancePayment');
            $this->Credit = $this->Pay($payments, 'Credit', 'Credit');
            $this->CashProvision = $this->Pay($payments, 'Barter', 'CashProvision');
        }
        foreach ([
            'TaxSumNone' => 'SumTaxNone',
            'TaxSum0' => 'SumTax0',
            'TaxSum5' => 'SumTax5',
            'TaxSum7' => 'SumTax7',
            'TaxSum10' => 'SumTax10',
            'TaxSum18' => 'SumTax18',
            'TaxSum20' => 'SumTax20',
            'TaxSum22' => 'SumTax22',
            'TaxSum105' => 'SumTax105',
            'TaxSum107' => 'SumTax107',
            'TaxSum110' => 'SumTax110',
            'TaxSum118' => 'SumTax118',
            'TaxSum120' => 'SumTax120',
            'TaxSum122' => 'SumTax122',
        ] as $name => $property) {
            $this->ReadTax($d, $name, $property);
        }
    }

    private function Pay(mixed $payments, string $stored, string $request): float
    {
        return JsonRead::Exists(JsonRead::Get($payments, $stored))
            ? JsonRead::Dec($payments, $stored)
            : JsonRead::Dec($payments, $request);
    }

    private function ReadTax(mixed $d, string $name, string $property): void
    {
        $value = JsonRead::Get($d, $name);
        if (!JsonRead::Exists($value)) {
            return;
        }
        $text = trim(JsonRead::Text($value));
        $this->{$property} = is_numeric($text) ? (float) $text : 0.0;
    }

    private function ReadCashDocument(mixed $d): void
    {
        $this->ReadDocument($d);
        $this->CashAmount = JsonRead::Dec($d, 'Sum');
    }

    private function ReadOperationResult(mixed $r): void
    {
        $this->DocId = JsonRead::Str($r, 'docId');
        $this->ShiftNumber = JsonRead::Int($r, 'shiftNumber');
        $this->FnSerialNumber = JsonRead::Str($r, 'fnNumber');
        $this->RnNumber = JsonRead::Str($r, 'rnNumber');
        $this->FnFnsUrl = JsonRead::Str($r, 'fnsUrl');
        $this->ServerTime = JsonRead::Date($r, 'datetime');
        $this->FiscalDatetime = JsonRead::Date($r, 'fiscalDatetime');
    }

    /** Результат чека и чеков коррекции (блока устройства в ответе нет). */
    private function ReadFiscalResult(mixed $r): void
    {
        $this->ReadOperationResult($r);
        $this->FiscalSign = JsonRead::Str($r, 'fiscalSign');
        $this->CheckNumber = JsonRead::Int($r, 'fiscalNumber');
    }

    /** Открытие смены: идентификатор, ФН и устройство; outputParameters нет. */
    private function ReadOpenShift(mixed $r): void
    {
        $this->ReadOperationResult($r);
        $this->ReadDevice(JsonRead::Get($r, 'deviceInfo'));
    }

    /** X-отчёт и отчёт о расчётах: идентификатор операции и outputParameters. */
    private function ReadReport(mixed $r): void
    {
        $this->ReadOperationResult($r);
        $this->ReadOutputParameters(JsonRead::Get($r, 'outputParameters'));
    }

    /** Z-отчёт: Counter только из overallTotals.Counters, ShiftIncome/ShiftOutcome из shiftTotal. */
    private function ReadCloseShift(mixed $r): void
    {
        $this->ReadOperationResult($r);
        $this->Counter = $this->ReadCounters(JsonRead::Get(JsonRead::Get($r, 'overallTotals'), 'Counters'));
        $this->ReadShiftIncomeOutcome(JsonRead::Get($r, 'shiftTotal'));
        $this->ReadDevice(JsonRead::Get($r, 'deviceInfo'));
    }

    private function ReadQueueTask(mixed $r): void
    {
        $docId = JsonRead::Str($r, 'DocId');
        if ($docId !== '') {
            $this->DocId = $docId;
        }
        $numberInQueue = JsonRead::Get($r, 'NumberInQueue');
        $this->NumberInQueue = self::WholeNumber($numberInQueue);
        $resultCode = JsonRead::Get($r, 'ResultCode');
        $this->ResultCode = self::WholeNumber($resultCode);
        $this->ResultDescription = JsonRead::Str($r, 'ResultDescription');
        $fiscalSign = JsonRead::Str($r, 'FiscalSign');
        if ($fiscalSign !== '') {
            $this->FiscalSign = $fiscalSign;
        }
        $date = JsonRead::Date($r, 'Date');
        $dateText = $date == JsonRead::MinValue() ? JsonRead::Str($r, 'Date') : $date->format('d.m.Y H:i:s');
        $this->ReportValues = [
            self::QueueRow('DocId', $docId, 'Идентификатор документа'),
            self::QueueRow('DocState', JsonRead::Text(JsonRead::Get($r, 'DocState')), 'Код состояния документа'),
            self::QueueRow('QueueState', JsonRead::Text(JsonRead::Get($r, 'QueueState')), 'Код состояния очереди'),
            self::QueueRow('NumberInQueue', JsonRead::Text($numberInQueue), 'Позиция задания в очереди на момент запроса'),
            self::QueueRow('ResultCode', JsonRead::Text($resultCode), 'Код результата'),
            self::QueueRow('ResultDescription', $this->ResultDescription, 'Описание результата'),
            self::QueueRow('Date', $dateText, 'Дата и время последнего изменения статуса задачи'),
            self::QueueRow('FiscalSign', $fiscalSign, 'Фискальный признак документа'),
            self::QueueRow('PrintStatusDescription', JsonRead::Str($r, 'PrintStatusDescription'), 'Описание текущего этапа обработки задания'),
        ];
        $this->reportValuesReady = true;
    }

    /** Целое из уже прочитанного поля: как JsonRead::Int, без повторного поиска. */
    private static function WholeNumber(mixed $value): int
    {
        $text = trim(JsonRead::Text($value));

        return is_numeric($text) ? (int) (float) $text : 0;
    }

    /** Ответ RequestKM: связь с ОИСМ и результат проверки; Barcode и CodeMarkInfo не читаются. */
    private function ReadRequestKm(mixed $r): void
    {
        $this->IsmConnected = JsonRead::Bool($r, 'ISMConnected');
        $this->FormatChecking = JsonRead::Bool($r, 'FormatChecking');
        $this->Checking = JsonRead::Bool($r, 'Checking');
        $this->CheckingResult = JsonRead::Bool($r, 'CheckingResult');
        if (JsonRead::Exists(JsonRead::Get($r, 'Code'))) {
            $this->ErrorCode = JsonRead::Int($r, 'Code');
        }
        if (JsonRead::Exists(JsonRead::Get($r, 'Description'))) {
            $this->ErrorDescription = JsonRead::Str($r, 'Description');
        }
    }

    private function ReadProcessingKm(mixed $r): void
    {
        $this->Guid = JsonRead::StrOr($r, 'Guid', $this->Guid);
        $this->KmResult = JsonRead::Bool($r, 'Result');
        $this->ResultCode = JsonRead::Int($r, 'ResultCode');
        $this->StatusInfo = JsonRead::OptionalInt($r, 'StatusInfo');
        $this->HandleCode = JsonRead::Int($r, 'HandleCode');
        $this->RequestStatus = JsonRead::Int($r, 'RequestStatus');
        $this->CodeMarkInfo = $this->ReadCodeMark(JsonRead::Get($r, 'CodeMarkInfo'));
    }

    private function ReadMarkingVerify(mixed $r): void
    {
        $this->MarkingAnswerCode = JsonRead::Int($r, 'code');
        $this->MarkingDescription = JsonRead::Str($r, 'description');
        $this->ReqId = JsonRead::Str($r, 'reqId');
        $this->ReqTimestamp = JsonRead::Int($r, 'reqTimestamp');
        $this->MarkingModuleStatus = JsonRead::Enum($r, 'status', LocalModuleStatus::class);
        $this->RequiresDownload = JsonRead::Bool($r, 'requiresDownload');
        $this->MarkingLastUpdate = JsonRead::Int($r, 'lastUpdate');
        $this->MarkingLastSync = JsonRead::Int($r, 'lastSync');
        $this->IsCheckedOffline = JsonRead::Bool($r, 'isCheckedOffline');
        $this->MarkingModuleVersion = JsonRead::Str($r, 'version');
        $this->MarkingModuleId = JsonRead::Str($r, 'inst');
        $this->MarkingServiceUrl = JsonRead::Str($r, 'serviceUrl');
        $codes = [];
        foreach (JsonRead::Items(JsonRead::Get($r, 'codes')) as $item) {
            $mark = $this->ReadCodeMark($item);
            if ($mark !== null) {
                $codes[] = $mark;
            }
        }
        $this->MarkingCodes = $codes;
    }

    private function ReadCodeMark(mixed $e): ?CodeMarkInfo
    {
        if (!$e instanceof \stdClass) {
            return null;
        }
        $mark = new CodeMarkInfo();
        $mark->Cis = JsonRead::Str($e, 'cis');
        $mark->DataMatrix = JsonRead::Str($e, 'dataMatrix');
        $mark->Valid = JsonRead::Bool($e, 'valid');
        $mark->PrintView = JsonRead::Str($e, 'printView');
        $mark->GroupIds = array_map(
            static function (mixed $item): int {
                $text = JsonRead::Text($item);

                return is_numeric($text) ? (int) $text : 0;
            },
            JsonRead::Items(JsonRead::Get($e, 'groupIds')),
        );
        $mark->Verified = JsonRead::Bool($e, 'verified');
        $mark->Realizable = JsonRead::Bool($e, 'realizable');
        $mark->Utilised = JsonRead::Bool($e, 'utilised');
        $mark->Found = JsonRead::Bool($e, 'found');
        $mark->ExpireDate = JsonRead::Str($e, 'expireDate');
        $mark->VariableExpirations = JsonRead::Raw($e, 'variableExpirations');
        $mark->ProductionDate = JsonRead::Str($e, 'productionDate');
        $mark->ProductWeight = JsonRead::OptionalInt($e, 'productWeight');
        $mark->PrVetDocument = JsonRead::Str($e, 'prVetDocument');
        $mark->IsOwner = JsonRead::OptionalBool($e, 'isOwner');
        $mark->ErrorCode = JsonRead::OptionalInt($e, 'errorCode');
        $mark->ServiceCode = JsonRead::Str($e, 'code');
        $mark->Message = JsonRead::Str($e, 'message');
        $mark->IsTracking = JsonRead::Bool($e, 'isTracking');
        $mark->Sold = JsonRead::Bool($e, 'sold');
        $mark->Gtin = JsonRead::Str($e, 'gtin');
        $mark->PackageType = JsonRead::Str($e, 'packageType');
        $mark->Parent = JsonRead::Str($e, 'parent');
        $mark->ProducerInn = JsonRead::Str($e, 'producerInn');
        $mark->Mrp = JsonRead::OptionalInt($e, 'mrp');
        $mark->GrayZone = JsonRead::Bool($e, 'grayZone');
        $mark->Smp = JsonRead::OptionalInt($e, 'smp');
        $mark->IsBlocked = JsonRead::Bool($e, 'isBlocked');
        $mark->IsGreyGtin = JsonRead::Bool($e, 'isGreyGtin');
        $mark->Ogvs = array_map(
            static fn (mixed $item): string => JsonRead::Text($item),
            JsonRead::Items(JsonRead::Get($e, 'ogvs')),
        );
        $mark->InnerUnitCount = JsonRead::OptionalInt($e, 'innerUnitCount');
        $mark->SoldUnitCount = JsonRead::OptionalInt($e, 'soldUnitCount');
        $mark->ProductionSerialNumber = JsonRead::Str($e, 'productionSerialNumber');
        $mark->ProductionBatchNumber = JsonRead::Str($e, 'productionBatchNumber');
        $mark->FactorySerialNumber = JsonRead::Str($e, 'factorySerialNumber');
        $mark->PackageQuantity = JsonRead::OptionalInt($e, 'packageQuantity');
        $mark->EliminationState = JsonRead::OptionalInt($e, 'eliminationState');

        return $mark;
    }

    private static function QueueRow(string $key, string $value, string $description): ReportValue
    {
        return new ReportValue(Key: $key, Value: $value, Description: $description);
    }

    /** Список чеков: строка «Чек N», затем поля чека. */
    private function ReadCheckList(mixed $r): void
    {
        $rows = [];
        $number = 1;
        foreach (JsonRead::Items($r) as $check) {
            $rows[] = new ReportValue(Key: 'Чек '.$number++);
            if (!$check instanceof \stdClass) {
                continue;
            }
            foreach (get_object_vars($check) as $name => $value) {
                $name = (string) $name;
                $rows[] = new ReportValue(
                    Key: $name,
                    Value: self::EnumText($name, $value),
                    Description: ReportFieldDescriptions::ForKey($name),
                );
            }
        }
        $this->ReportValues = $rows;
        $this->reportValuesReady = true;
    }

    /** @return list<ReportValue> */
    private static function ToReportValues(mixed $result): array
    {
        $rows = [];
        self::AddReportValues($rows, '', $result);

        return $rows;
    }

    /**
     * Ключ — путь в JSON через пробел, индекс массива в квадратных скобках.
     *
     * @param list<ReportValue> $rows
     */
    private static function AddReportValues(array &$rows, string $key, mixed $value): void
    {
        if ($value instanceof \stdClass) {
            foreach (get_object_vars($value) as $name => $item) {
                $name = (string) $name;
                self::AddReportValues($rows, $key === '' ? $name : $key.' '.$name, $item);
            }

            return;
        }
        if (is_array($value)) {
            foreach (array_values($value) as $index => $item) {
                $part = '['.$index.']';
                self::AddReportValues($rows, $key === '' ? $part : $key.' '.$part, $item);
            }

            return;
        }
        if ($key !== '') {
            $rows[] = new ReportValue(
                Key: $key,
                Value: self::EnumText($key, $value),
                Description: ReportFieldDescriptions::ForKey($key),
            );
        }
    }

    /** Поля ответа, в которых число — элемент перечисления (по имени поля без учёта регистра). */
    private const REPORT_ENUMS = [
        'shiftstate' => ShiftState::class,
        'tasktype' => CheckType::class,
        'paymenttype' => CheckType::class,
        'senttoprint' => QueueTaskStatus::class,
        'deviceclass' => DeviceClass::class,
        'timezone' => CheckTimeZone::class,
        'driver' => DeviceType::class,
        'licensestatus' => LicenseStatus::class,
        'confirmationtype' => KmConfirmationType::class,
        'plannedstatus' => MarkingPlannedStatus::class,
        'paymentmethod' => ElectronicPaymentMethod::class,
        'signcalculationobject' => SignCalculationObject::class,
        'signmethodcalculation' => SignMethodCalculation::class,
        'measureofquantity' => MeasureOfQuantity::class,
        'agentsign' => AgentType::class,
        'signsubjectcalculationagent' => AgentType::class,
        'taxvariant' => TaxSystem::class,
        'taxtype' => TaxSystem::class,
        'linestyle' => LineStyle::class,
    ];

    /** Число известного перечисления — его имя (у ShiftState значение 2 даёт Opened). Остальное — как в JSON. */
    private static function EnumText(string $key, mixed $value): string
    {
        $text = JsonRead::Text($value);
        if (!is_int($value) && !is_float($value)) {
            return $text;
        }
        $space = strrpos($key, ' ');
        $name = strtolower($space === false ? $key : substr($key, $space + 1));
        $enum = self::REPORT_ENUMS[$name] ?? null;
        $case = $enum === null ? null : $enum::tryFrom((int) $value);

        return $case === null ? $text : $case->name;
    }

    /** @return list<DeviceListResponse> */
    private function ReadDeviceList(mixed $r): array
    {
        $devices = [];
        foreach (JsonRead::Items($r) as $d) {
            $device = new DeviceListResponse();
            $device->DeviceName = JsonRead::Str($d, 'DeviceName');
            $device->Driver = JsonRead::Enum($d, 'Driver', DeviceType::class);
            $device->Pool = JsonRead::Str($d, 'Pool');
            $device->DeviceStatusDescription = JsonRead::Str($d, 'DeviceStatusDescription');
            $devices[] = $device;
        }

        return $devices;
    }
}
