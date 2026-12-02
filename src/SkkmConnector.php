<?php

declare(strict_types=1);

namespace RBSoftSkkm;

use DateTimeImmutable;
use DateTimeInterface;
use GuzzleHttp\Client;
use RBSoftSkkm\Enums\AgentType;
use RBSoftSkkm\Enums\BarcodeType;
use RBSoftSkkm\Enums\CheckTimeZone;
use RBSoftSkkm\Enums\CheckType;
use RBSoftSkkm\Enums\CorrectionTypes;
use RBSoftSkkm\Enums\DeviceClass;
use RBSoftSkkm\Enums\ElectronicPaymentMethod;
use RBSoftSkkm\Enums\KmConfirmationType;
use RBSoftSkkm\Enums\LicenseStatus;
use RBSoftSkkm\Enums\LineStyle;
use RBSoftSkkm\Enums\LocalModuleStatus;
use RBSoftSkkm\Enums\MarkingPlannedStatus;
use RBSoftSkkm\Enums\MeasureOfQuantity;
use RBSoftSkkm\Enums\PictureAlignment;
use RBSoftSkkm\Enums\PrintAlignment;
use RBSoftSkkm\Enums\PrintFont;
use RBSoftSkkm\Enums\QueueTaskStatus;
use RBSoftSkkm\Enums\ShiftState;
use RBSoftSkkm\Enums\SignCalculationObject;
use RBSoftSkkm\Enums\SignMethodCalculation;
use RBSoftSkkm\Enums\TaxRate;
use RBSoftSkkm\Enums\TaxSystem;
use RBSoftSkkm\Internal\ConnectorApi;
use RBSoftSkkm\Internal\ConnectorHttp;
use RBSoftSkkm\Internal\ConnectorRequest;
use RBSoftSkkm\Internal\ConnectorResponse;
use RBSoftSkkm\Internal\JsonRead;
use RBSoftSkkm\Positions\Position;
use RBSoftSkkm\Positions\PositionTable;
use RBSoftSkkm\Results\CodeMarkInfo;
use RBSoftSkkm\Results\Counter;
use RBSoftSkkm\Results\DeviceListResponse;
use RBSoftSkkm\Results\KktLicense;
use RBSoftSkkm\Results\ReportValue;

/**
 * Коннектор Сервера ККМ. Один экземпляр — одна сессия.
 *
 * @property string $DocId Идентификатор документа. На входе — для запросов по документу.
 */
final class SkkmConnector
{
    use ConnectorApi;
    use ConnectorHttp;
    use ConnectorRequest;
    use ConnectorResponse;

    public string $Address = 'localhost:4398';
    public string $Token = '';
    public string $TerminalId = '';
    public string $DeviceName = '';
    public string $Pool = '';

    /** Сохраняется между запросами: Clear и NewCheck его не сбрасывают. */
    public string $CashierName = '';

    /** Сохраняется между запросами: Clear и NewCheck его не сбрасывают. */
    public string $CashierVatin = '';

    /** Начало периода отбора. null — параметр from в список не уходит. */
    public ?DateTimeInterface $FromDate = null;

    /** Конец периода отбора. null — параметр to в список не уходит. */
    public ?DateTimeInterface $ToDate = null;

    /** Сумма внесения/выемки. После CashIn/CashOut — сумма из ответа, после GetOverall — наличные в ящике. */
    public float $CashAmount = 0;

    /** Текст нефискального документа. Clear его не сбрасывает. */
    public string $Text = '';

    /** Тип чека. Clear и NewCheck его не сбрасывают: NewCheck задаёт новый. */
    public CheckType $PaymentType = CheckType::Sale;

    /** Система налогообложения. Clear и NewCheck её не сбрасывают: NewCheck задаёт новую. */
    public TaxSystem $TaxVariant = TaxSystem::Osn;

    public ?CheckTimeZone $TimeZone = null;
    public bool $IsElectronically = false;
    public string $TextBefore = '';
    public string $TextAfter = '';
    public string $SaleLocation = '';
    public string $SaleAddress = '';
    public string $SenderEmail = '';
    public bool $IsOperationOnline = false;
    public string $AdditionalAttribute = '';
    public string $IndustryAttributeIdentifierFoiv = '';
    public string $IndustryAttributeDocumentDate = '';
    public string $IndustryAttributeDocumentNumber = '';
    public string $IndustryAttributeAttributeValue = '';
    public string $UserAttributeName = '';
    public string $UserAttributeValue = '';
    public string $OperationalAttributeDateTime = '';
    public ?int $OperationalAttributeOperationID = null;
    public string $OperationalAttributeOperationData = '';
    public ?AgentType $AgentSign = null;
    public string $PayingAgentOperation = '';
    /** @var list<string>|null */
    public ?array $PayingAgentPhone = null;
    /** @var list<string>|null */
    public ?array $ReceivePaymentsOperatorPhone = null;
    /** @var list<string>|null */
    public ?array $MoneyTransferOperatorPhone = null;
    public string $MoneyTransferOperatorName = '';
    public string $MoneyTransferOperatorAddress = '';
    public string $MoneyTransferOperatorVatin = '';
    public string $VendorDataName = '';
    /** @var list<string>|null */
    public ?array $VendorDataPhones = null;
    public string $VendorDataVatin = '';
    public ?string $CustomerInfo = null;
    public ?string $CustomerVatin = null;
    public ?string $CustomerEmail = null;
    public ?string $CustomerPhone = null;
    public ?string $CustomerDateOfBirth = null;
    public ?string $CustomerCitizenship = null;
    public ?string $CustomerDocumentTypeCode = null;
    public ?string $CustomerDocumentData = null;
    public ?string $CustomerAddress = null;
    public float $Cash = 0;
    public float $ElectronicPayment = 0;
    public float $AdvancePayment = 0;
    public float $Credit = 0;
    public float $CashProvision = 0;
    public readonly PositionTable $Positions;

    /** Не задан — не передаётся. */
    public ?CorrectionTypes $CorrectionDataType = null;
    public string $CorrectionDataDescription = '';
    public ?DateTimeInterface $CorrectionDataDate = null;
    public string $CorrectionDataNumber = '';

    /** Суммы НДС коррекции 1.05. null — в запрос уходит 0, после Clear() снова null. */
    public ?float $SumTaxNone = null;
    public ?float $SumTax0 = null;
    public ?float $SumTax5 = null;
    public ?float $SumTax7 = null;
    public ?float $SumTax10 = null;
    public ?float $SumTax18 = null;
    public ?float $SumTax20 = null;
    public ?float $SumTax22 = null;
    public ?float $SumTax110 = null;
    public ?float $SumTax118 = null;
    public ?float $SumTax120 = null;
    public ?float $SumTax122 = null;
    public ?float $SumTax105 = null;
    public ?float $SumTax107 = null;

    public string $MarkingCode = '';
    public MarkingPlannedStatus $PlannedStatus = MarkingPlannedStatus::Sold;
    public float $Quantity = 1;
    public MeasureOfQuantity $MeasureOfQuantity = MeasureOfQuantity::Piece;
    public int $FractionalQuantityNumerator = 0;
    public int $FractionalQuantityDenominator = 0;
    public bool $NotSendToServer = false;
    public bool $WaitForResult = false;
    public string $Guid = '';
    public KmConfirmationType $ConfirmationType = KmConfirmationType::Included;

    /** Коды маркировки одной строкой через запятую: "код1,код2". */
    public string $Codes = '';

    public int $ErrorCode = 0;
    public string $ErrorDescription = '';
    /** @var list<ReportValue> */
    public array $ReportValues = [];
    /** @var list<Counter> */
    public array $Counter = [];
    /** @var list<DeviceListResponse> */
    public array $DeviceList = [];
    /** @var list<KktLicense> */
    public array $KktLicenses = [];

    public string $FiscalSign = '';
    public DateTimeImmutable $FiscalDatetime;
    public int $ShiftNumber = 0;
    public ?ShiftState $ShiftState = null;
    public int $CheckNumber = 0;
    public int $LastCheckNumber = 0;
    public int $CheckNumberInShift = 0;
    public int $NumberOfChecks = 0;
    public int $NumberOfDocuments = 0;
    public int $DocumentsCounter = 0;
    public int $ShiftClosingCheckNumber = 0;
    public float $CashBalance = 0;
    public float $NonZeroSum = 0;
    public float $ShiftIncomeSum = 0;
    public int $ShiftIncomeCount = 0;
    public float $ShiftOutcomeSum = 0;
    public int $ShiftOutcomeCount = 0;
    public int $DrawerNumber = 0;
    /**
     * Признак обработки. Вход списков: null — isProcessed не уходит, true/false — фильтр.
     * Выход документа: признак успешной обработки из ответа.
     */
    public ?bool $IsProcessed = null;
    public string $FnFFDVersion = '';
    public ?CheckType $TaskType = null;
    public string $PoolId = '';
    public int $ResultCode = 0;
    public string $ResultDescription = '';
    public ?QueueTaskStatus $SentToPrint = null;
    public int $NumberInQueue = 0;
    public int $QueueSize = 0;
    public ?DateTimeImmutable $DateTime = null;
    public string $FnSerialNumber = '';
    public string $RnNumber = '';
    public string $FnFnsUrl = '';
    public string $FnValidityDate = '';
    public int $ResourcesFn = 0;
    public string $OrganizationInfo = '';
    public string $FnVatin = '';
    public string $FnOfdName = '';
    public string $FnOfdVatin = '';
    public string $FnSaleAddress = '';
    public string $FnSaleLocation = '';
    public bool $FnWarningsIsCriticalError = false;
    public bool $FnWarningsIsMemoryOverflow = false;
    public bool $FnWarningsIsNeedReplacement = false;
    public bool $FnWarningsIsOfdTimeout = false;
    public bool $FnWarningsIsResourceExhausted = false;
    public int $BacklogDocumentsCounter = 0;
    public int $BacklogDocumentFirstNumber = 0;
    public ?DateTimeImmutable $BacklogDocumentFirstDateTime = null;
    public bool $IsFnPresent = false;
    public bool $IsFnError = false;
    public bool $IsIsmDisconnected = false;
    public bool $IsOfdDisconnected = false;
    public bool $IsShiftOpened = false;
    public bool $IsShiftExpired = false;
    public bool $IsDrawerOpened = false;
    public bool $IsCheckPaperPresent = false;
    public bool $IsControlPaperPresent = false;
    public float $TotalSum = 0;
    public ?DateTimeImmutable $OpenShiftDate = null;
    public DateTimeImmutable $ServerTime;
    public DateTimeImmutable $DeviceTime;
    public string $ErrorCodeDescription = '';
    public ?LicenseStatus $LicenseStatus = null;
    public string $DeviceModel = '';
    public string $DeviceSerialNumber = '';
    public string $DeviceFirmwareVersion = '';
    public string $DeviceConfigurationVersion = '';
    public string $DeviceFfdVersion = '';
    public string $DeviceFnFfdVersion = '';
    public ?DeviceClass $DeviceClass = null;
    public ?CheckTimeZone $DeviceTimeZone = null;
    public bool $DeviceIsFiscal = false;
    public int $DeviceLineLength = 0;
    public int $DeviceLineLengthPixels = 0;
    public string $DriverType = '';
    public string $DriverVersion = '';
    public string $DriverVendor = '';
    public string $ServerVersion = '';
    public string $Product = '';

    public bool $IsmConnected = false;
    public bool $FormatChecking = false;
    public bool $Checking = false;
    public bool $CheckingResult = false;
    public bool $KmResult = false;
    public ?int $StatusInfo = null;
    public int $HandleCode = 0;
    public int $RequestStatus = 0;
    public ?CodeMarkInfo $CodeMarkInfo = null;
    public int $MarkingAnswerCode = 0;
    public string $MarkingDescription = '';
    public string $ReqId = '';
    public int $ReqTimestamp = 0;
    public ?LocalModuleStatus $MarkingModuleStatus = null;
    public bool $RequiresDownload = false;
    public int $MarkingLastUpdate = 0;
    public int $MarkingLastSync = 0;
    public bool $IsCheckedOffline = false;
    public string $MarkingModuleVersion = '';
    public string $MarkingModuleId = '';
    public string $MarkingServiceUrl = '';
    /** @var list<CodeMarkInfo> */
    public array $MarkingCodes = [];

    private bool $ok = false;

    /** ReadCheckList и ReadQueueTask сами собирают ReportValues, общий разбор Result не нужен. */
    private bool $reportValuesReady = false;
    private string $docId = '';
    private bool $docIdFromResponse = false;
    private bool $disposed = false;
    private bool $cancelRequested = false;
    private ?Client $http = null;

    /** Проверка отмены во время HTTP-запроса. Демо ставит сюда флаг другого процесса. */
    public ?\Closure $cancelProbe = null;

    /** @var list<array{0:float,1:?ElectronicPaymentMethod,2:string,3:string}> */
    private array $electronicPayments = [];

    public function __construct()
    {
        $this->Positions = new PositionTable();
        $this->ResetResponse();
    }

    public function __get(string $name): mixed
    {
        if ($name === 'DocId') {
            return $this->docId;
        }

        throw new \InvalidArgumentException("У коннектора нет свойства {$name}.");
    }

    public function __set(string $name, mixed $value): void
    {
        if ($name === 'DocId') {
            if (!is_string($value)) {
                throw new \TypeError('DocId должен быть строкой.');
            }
            $this->docId = $value;
            $this->docIdFromResponse = false;

            return;
        }

        throw new \InvalidArgumentException("У коннектора нет свойства {$name}.");
    }

    public function __isset(string $name): bool
    {
        return $name === 'DocId';
    }

    public function Cancel(): void
    {
        $this->cancelRequested = true;
    }

    public function Dispose(): void
    {
        if ($this->disposed) {
            return;
        }
        $this->disposed = true;
        $this->Cancel();
        $this->http = null;
    }

    /**
     * Добавляет сведения о безналичной оплате. Для нескольких оплат вызывается несколько раз.
     * Способ оплаты, идентификаторы и доп. сведения без значения в запрос не входят.
     */
    public function AddElectronicPaymentInfo(
        float $amount,
        ?ElectronicPaymentMethod $paymentMethod = null,
        string $identifiers = '',
        string $additionalInformation = '',
    ): void {
        $this->electronicPayments[] = [$amount, $paymentMethod, $identifiers, $additionalInformation];
    }

    public function AddPosition(
        string $name,
        float $quantity,
        float $price,
        float $sum,
        TaxRate $tax,
        SignCalculationObject $signCalculationObject,
        SignMethodCalculation $signMethodCalculation,
        ?MeasureOfQuantity $measureOfQuantity = null,
    ): Position {
        $row = $this->Positions->Add();
        $row->FiscalString = true;
        $row->Name = $name;
        $row->Quantity = $quantity;
        $row->PriceWithDiscount = $price;
        $row->SumWithDiscount = $sum;
        $row->Tax = $tax;
        $row->SignCalculationObject = $signCalculationObject;
        $row->SignMethodCalculation = $signMethodCalculation;
        $row->MeasureOfQuantity = $measureOfQuantity;

        return $row;
    }

    public function AddText(string $text, PrintFont $font = PrintFont::Normal, PrintAlignment $alignment = PrintAlignment::Left): Position
    {
        $row = $this->Positions->Add();
        $row->Text = $text;
        $row->Font = $font;
        $row->Alignment = $alignment;

        return $row;
    }

    /** Картинка в Base64 (BMP или PNG). Выравнивание по умолчанию — по центру. */
    public function AddPicture(string $value, PictureAlignment $alignment = PictureAlignment::Center): Position
    {
        $row = $this->Positions->Add();
        $row->PictureValue = $value;
        $row->PictureAlignment = $alignment;

        return $row;
    }

    /** Разделительная линия. Стиль по умолчанию — сплошная. */
    public function AddSeparatorLine(LineStyle $lineStyle = LineStyle::Solid): Position
    {
        $row = $this->Positions->Add();
        $row->lineStyle = $lineStyle;

        return $row;
    }

    /**
     * Штрихкод. Значение — текстом или в Base64: Base64 коннектор определяет сам.
     */
    public function AddBarcode(BarcodeType $type, string $value = '', PrintAlignment $alignment = PrintAlignment::Center): Position
    {
        $row = $this->Positions->Add();
        $row->BarcodeType = $type;
        $row->BarcodeValue = $value;
        $row->BarcodeAlignment = $alignment;

        return $row;
    }

    /**
     * Очищает данные чека, оплаты и коррекцию.
     * Тип чека, СНО, кассира, маркировку, Text и DocId не сбрасывает.
     */
    public function Clear(): void
    {
        $this->CustomerInfo = '';
        $this->CustomerVatin = '';
        $this->CustomerEmail = '';
        $this->CustomerPhone = '';
        $this->CustomerDateOfBirth = '';
        $this->CustomerCitizenship = '';
        $this->CustomerDocumentTypeCode = '';
        $this->CustomerDocumentData = '';
        $this->CustomerAddress = '';
        $this->SenderEmail = '';
        $this->SaleAddress = '';
        $this->SaleLocation = '';
        $this->TimeZone = null;
        $this->UserAttributeName = '';
        $this->UserAttributeValue = '';
        $this->TextBefore = '';
        $this->TextAfter = '';
        $this->Positions->Clear();
        $this->Counter = [];
        $this->electronicPayments = [];
        $this->Cash = 0;
        $this->ElectronicPayment = 0;
        $this->Credit = 0;
        $this->AdvancePayment = 0;
        $this->CashProvision = 0;
        $this->CashAmount = 0;
        $this->CorrectionDataType = null;
        $this->CorrectionDataDescription = '';
        $this->CorrectionDataDate = null;
        $this->CorrectionDataNumber = '';
        $this->AdditionalAttribute = '';
        $this->IsElectronically = false;
        $this->IsOperationOnline = false;
        $this->AgentSign = null;
        $this->PayingAgentOperation = '';
        $this->PayingAgentPhone = null;
        $this->ReceivePaymentsOperatorPhone = null;
        $this->MoneyTransferOperatorPhone = null;
        $this->MoneyTransferOperatorName = '';
        $this->MoneyTransferOperatorAddress = '';
        $this->MoneyTransferOperatorVatin = '';
        $this->VendorDataName = '';
        $this->VendorDataPhones = null;
        $this->VendorDataVatin = '';
        $this->OperationalAttributeDateTime = '';
        $this->OperationalAttributeOperationData = '';
        $this->OperationalAttributeOperationID = null;
        $this->IndustryAttributeAttributeValue = '';
        $this->IndustryAttributeDocumentDate = '';
        $this->IndustryAttributeDocumentNumber = '';
        $this->IndustryAttributeIdentifierFoiv = '';
        $this->ShiftNumber = 0;
        $this->CheckNumber = 0;
        $this->FromDate = null;
        $this->ToDate = null;
        $this->IsProcessed = null;
        $this->FiscalDatetime = JsonRead::MinValue();
        $this->ErrorCode = 0;
        $this->ErrorDescription = '';
        $this->SumTax0 = $this->SumTax5 = $this->SumTax7 = $this->SumTax10 = $this->SumTax18 = $this->SumTax20 = $this->SumTax22 = $this->SumTaxNone = null;
        $this->SumTax105 = $this->SumTax107 = $this->SumTax110 = $this->SumTax118 = $this->SumTax120 = $this->SumTax122 = null;
    }

    /**
     * Очищает предыдущий чек и задаёт тип операции, СНО и, если переданы, кассира.
     */
    public function NewCheck(CheckType $paymentType, TaxSystem $taxVariant, string $cashierName = '', string $cashierVatin = ''): void
    {
        $this->Clear();
        $this->PaymentType = $paymentType;
        $this->TaxVariant = $taxVariant;
        if ($cashierName !== '') {
            $this->CashierName = $cashierName;
        }
        if ($cashierVatin !== '') {
            $this->CashierVatin = $cashierVatin;
        }
    }

    /** DocId, заданный явно, а не оставшийся от прошлого ответа. */
    private function ExplicitDocId(): ?string
    {
        return !$this->docIdFromResponse && $this->docId !== '' ? $this->docId : null;
    }

    /** @return list<string> */
    private function CodeList(): array
    {
        $parts = preg_split('/[,\r\n]+/', $this->Codes) ?: [];
        $codes = [];
        foreach ($parts as $part) {
            $part = trim((string) $part);
            if ($part !== '') {
                $codes[] = $part;
            }
        }

        return $codes;
    }

    private function ResetResponse(): void
    {
        $min = JsonRead::MinValue();
        $this->ok = false;
        $this->reportValuesReady = false;
        $this->ErrorCode = 0;
        $this->ErrorDescription = '';
        $this->ReportValues = [];
        $this->Counter = [];
        $this->DeviceList = [];
        $this->KktLicenses = [];
        $this->DocId = '';
        $this->FiscalSign = '';
        $this->FiscalDatetime = $min;
        $this->ShiftNumber = 0;
        $this->ShiftState = null;
        $this->CheckNumber = 0;
        $this->LastCheckNumber = 0;
        $this->CheckNumberInShift = 0;
        $this->NumberOfChecks = 0;
        $this->NumberOfDocuments = 0;
        $this->DocumentsCounter = 0;
        $this->ShiftClosingCheckNumber = 0;
        $this->CashAmount = 0;
        $this->CashBalance = 0;
        $this->NonZeroSum = 0;
        $this->ShiftIncomeSum = 0;
        $this->ShiftIncomeCount = 0;
        $this->ShiftOutcomeSum = 0;
        $this->ShiftOutcomeCount = 0;
        $this->DrawerNumber = 0;
        $this->IsProcessed = null;
        $this->FnFFDVersion = '';
        $this->TaskType = null;
        $this->PoolId = '';
        $this->ResultCode = 0;
        $this->ResultDescription = '';
        $this->SentToPrint = null;
        $this->NumberInQueue = 0;
        $this->QueueSize = 0;
        $this->DateTime = null;
        $this->FnSerialNumber = '';
        $this->RnNumber = '';
        $this->FnFnsUrl = '';
        $this->FnValidityDate = '';
        $this->ResourcesFn = 0;
        $this->OrganizationInfo = '';
        $this->FnVatin = '';
        $this->FnOfdName = '';
        $this->FnOfdVatin = '';
        $this->FnSaleAddress = '';
        $this->FnSaleLocation = '';
        $this->FnWarningsIsCriticalError = false;
        $this->FnWarningsIsMemoryOverflow = false;
        $this->FnWarningsIsNeedReplacement = false;
        $this->FnWarningsIsOfdTimeout = false;
        $this->FnWarningsIsResourceExhausted = false;
        $this->BacklogDocumentsCounter = 0;
        $this->BacklogDocumentFirstNumber = 0;
        $this->BacklogDocumentFirstDateTime = null;
        $this->IsFnPresent = false;
        $this->IsFnError = false;
        $this->IsIsmDisconnected = false;
        $this->IsOfdDisconnected = false;
        $this->IsShiftOpened = false;
        $this->IsShiftExpired = false;
        $this->IsDrawerOpened = false;
        $this->IsCheckPaperPresent = false;
        $this->IsControlPaperPresent = false;
        $this->TotalSum = 0;
        $this->OpenShiftDate = null;
        $this->ServerTime = $min;
        $this->DeviceTime = $min;
        $this->ErrorCodeDescription = '';
        $this->LicenseStatus = null;
        $this->DeviceModel = '';
        $this->DeviceSerialNumber = '';
        $this->DeviceFirmwareVersion = '';
        $this->DeviceConfigurationVersion = '';
        $this->DeviceFfdVersion = '';
        $this->DeviceFnFfdVersion = '';
        $this->DeviceClass = null;
        $this->DeviceTimeZone = null;
        $this->DeviceIsFiscal = false;
        $this->DeviceLineLength = 0;
        $this->DeviceLineLengthPixels = 0;
        $this->DriverType = '';
        $this->DriverVersion = '';
        $this->DriverVendor = '';
        $this->ServerVersion = '';
        $this->Product = '';
        $this->IsmConnected = false;
        $this->FormatChecking = false;
        $this->Checking = false;
        $this->CheckingResult = false;
        $this->KmResult = false;
        $this->StatusInfo = null;
        $this->HandleCode = 0;
        $this->RequestStatus = 0;
        $this->CodeMarkInfo = null;
        $this->MarkingAnswerCode = 0;
        $this->MarkingDescription = '';
        $this->ReqId = '';
        $this->ReqTimestamp = 0;
        $this->MarkingModuleStatus = null;
        $this->RequiresDownload = false;
        $this->MarkingLastUpdate = 0;
        $this->MarkingLastSync = 0;
        $this->IsCheckedOffline = false;
        $this->MarkingModuleVersion = '';
        $this->MarkingModuleId = '';
        $this->MarkingServiceUrl = '';
        $this->MarkingCodes = [];
    }
}
