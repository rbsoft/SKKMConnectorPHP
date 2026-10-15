<?php

declare(strict_types=1);

namespace Skkm\Connector\Core;

use Skkm\Connector\Dto\Enums\CheckTimeZone;
use Skkm\Connector\Dto\Enums\CheckType;
use Skkm\Connector\Dto\Enums\CorrectionTypes;
use Skkm\Connector\Dto\Enums\DocumentPrintState;
use Skkm\Connector\Dto\Enums\FiscalizationOperationType;
use Skkm\Connector\Dto\Enums\LocalModuleStatus;
use Skkm\Connector\Dto\Enums\PrintTemplateType;
use Skkm\Connector\Dto\Enums\QueueState;
use Skkm\Connector\Dto\Enums\QueueTaskStatus;
use Skkm\Connector\Dto\Enums\ShiftState;
use Skkm\Connector\Dto\Enums\TaxSystem;
use Skkm\Connector\Dto\Results\DocData;
use Skkm\Connector\Facade\LocalCheckResult;
use Skkm\Connector\Facade\PrintLine;

/**
 * Плоские свойства ответа — как C# SkkmConnector.Response.
 *
 * @property-read \Skkm\Connector\Facade\Check[] $slips
 * @property-read \Skkm\Connector\Facade\Check[] $cashIns
 * @property-read \Skkm\Connector\Facade\Check[] $corrections105
 * @property-read \Skkm\Connector\Facade\Check[] $corrections120
 * @property-read \Skkm\Connector\Facade\PrintLine[] $templateLines
 * @property-read string[] $templateNames
 *
 * @property-read int $backlogDocumentsCounter
 * @property-read int $backlogDocumentFirstNumber
 * @property-read ?string $backlogDocumentFirstDateTime
 * @property-read bool $ofdStatusIsCompleted
 * @property-read bool $ofdStatusIsConnectedOFD
 * @property-read bool $ofdStatusIsExistDocsToSend
 * @property-read int $ofdStatusDocumentsCount
 * @property-read int $ofdStatusFirstDocumentNumber
 * @property-read ?string $ofdStatusFirstDocumentDate
 * @property-read bool $ofdStatusIsOfdMessageRead
 * @property-read string[] $deviceNames
 * @property-read DeviceType[] $deviceDrivers
 * @property-read string[] $devicePools
 * @property-read string[] $deviceStatusDescriptions
 * @property-read bool $statusIsFnPresent
 * @property-read bool $statusIsFnError
 * @property-read bool $statusIsIsmDisconnected
 * @property-read bool $statusIsOfdDisconnected
 * @property-read bool $statusIsFiscal
 * @property-read bool $statusIsShiftOpened
 * @property-read bool $statusIsShiftExpired
 * @property-read bool $statusIsDrawerOpened
 * @property-read bool $statusIsCheckPaperPresent
 * @property-read bool $statusIsCoverOpened
 * @property-read bool $statusIsBatteryLow
 * @property-read bool $statusIsOpenDocument
 * @property-read int $statusShiftNumber
 * @property-read int $statusDocNumber
 * @property-read int $statusLineLength
 * @property-read ?string $statusComputerTime
 * @property-read ?string $statusDeviceTime
 * @property-read int $statusDocNumberInShift
 * @property-read float $statusCashSum
 * @property-read float $statusTotalSum
 * @property-read ?string $statusOpenShiftTime
 * @property-read bool $statusIsControlPaperPresent
 * @property-read bool $statusIsWaitContinuePrint
 * @property-read bool $statusIsBusy
 * @property-read ?string $statusTaskId
 * @property-read int $statusError
 * @property-read int $statusErrorCode
 * @property-read ?string $statusErrorCodeDescription
 * @property-read int $statusDriverMode
 * @property-read ?string $statusDriverModeDescription
 * @property-read int $statusDriverAdvancedMode
 * @property-read ?string $statusDriverAdvancedModeDescription
 * @property-read int $licenseStatus
 * @property-read ?string $licenseUpdated
 * @property-read int $licenseCode
 * @property-read bool $licenseIsEndUser
 * @property-read bool $licenseIsActivated
 * @property-read bool $licenseIsBlocked
 * @property-read ?string $licenseBlockDate
 * @property-read ?string $licenseDate
 * @property-read ?string $licenseExpired
 * @property-read ?string $licenseUpdateExpired
 * @property-read int $licenseLimitInstalls
 * @property-read bool $licenseNeedObjectActivation
 * @property-read int $licenseLimitObjects
 * @property-read ?string $ismAddress
 * @property-read int $ismPort
 * @property-read int $ismBacklogDocumentsCounter
 * @property-read int $ismBacklogDocumentFirstNumber
 * @property-read ?string $ismBacklogDocumentFirstDateTime
 * @property-read ?string $ismLastSuccessConnectionDateTime
 * @property-read int $ismErrorFnCommandCode
 * @property-read int $ismErrorDocumentNumber
 * @property-read int $ismErrorFnCode
 * @property-read ?string $ismErrorFnDescription
 * @property-read int $ismErrorNetworkCode
 * @property-read ?string $ismErrorNetworkDescription
 * @property-read int $ismErrorIsmCode
 * @property-read ?string $ismErrorIsmDescription
 * @property-read bool $fnModesIsPrinterAutomatic
 * @property-read bool $fnModesIsOfflineMode
 * @property-read bool $fnModesIsServiceSign
 * @property-read bool $fnModesIsBsoSign
 * @property-read bool $fnModesIsCalcOnlineSign
 * @property-read bool $fnModesIsDataEncryption
 * @property-read bool $fnModesIsSaleExcisableGoods
 * @property-read bool $fnModesIsSignOfGambling
 * @property-read bool $fnModesIsSignOfLottery
 * @property-read bool $fnModesIsPawnshop
 * @property-read bool $fnModesIsAssurance
 * @property-read bool $fnModesIsMarking
 * @property-read bool $fnModesIsVendingMachine
 * @property-read bool $fnModesIsCateringServices
 * @property-read bool $fnModesIsWholesaleTrade
 * @property-read bool $fnModesIsAutomaticMode
 * @property-read bool $fnWarningsIsCriticalError
 * @property-read bool $fnWarningsIsMemoryOverflow
 * @property-read bool $fnWarningsIsNeedReplacement
 * @property-read bool $fnWarningsIsOfdTimeout
 * @property-read bool $fnWarningsIsResourceExhausted
 * @property-read ?string $deviceModelName
 * @property-read KktLicense[] $deviceLicenses
 * @property-read ?string $driverType
 * @property-read ?string $driverVersion
 * @property-read ?string $driverVendor
 * @property-read ?string $fnVersion
 * @property-read ?string $fnExecution
 * @property-read ?string $fnLivePhase
 * @property-read ?string $fnSaleAddress
 * @property-read ?string $fnSaleLocation
 * @property-read int $fnTaxVariant
 * @property-read int $fnSignOfAgent
 * @property-read ?string $fnAutomaticNumber
 * @property-read ?string $fnSenderEmail
 * @property-read bool $fnContainsKeysUpdaterServerUri
 * @property-read int $fnFiscalizationsCount
 * @property-read int $fnFiscalizationsFree
 * @property-read ?string $fnFiscalizationDateTime
 * @property-read ?string $fnFiscalizationDocumentNumber
 * @property-read int $fnReasonCode
 * @property-read bool $shiftTotalIsCountersReaded
 * @property-read float $shiftTotalShiftNumber
 * @property-read float $shiftTotalCashDrawerSum
 * @property-read int $shiftTotalCashDrawerCount
 * @property-read float $shiftTotalIncomeSum
 * @property-read int $shiftTotalIncomeCount
 * @property-read float $shiftTotalOutcomeSum
 * @property-read int $shiftTotalOutcomeCount
 * @property-read float $shiftTotalCorrectionSum
 * @property-read int $shiftTotalCorrectionsNumber
 * @property-read int $shiftTotalSalesCount
 * @property-read float $shiftTotalSalesSum
 * @property-read float $shiftTotalSalesPaymentsSum
 * @property-read float $shiftTotalSalesPaymentsCash
 * @property-read float $shiftTotalSalesPaymentsElectronically
 * @property-read float $shiftTotalSalesPaymentsPrepaid
 * @property-read float $shiftTotalSalesPaymentsCredit
 * @property-read float $shiftTotalSalesPaymentsBarter
 * @property-read int $shiftTotalSalesDiscountCount
 * @property-read float $shiftTotalSalesDiscountSum
 * @property-read int $shiftTotalSalesAddingCount
 * @property-read float $shiftTotalSalesAddingSum
 * @property-read float $shiftTotalSalesTaxVat0
 * @property-read float $shiftTotalSalesTaxVatNo
 * @property-read float $shiftTotalSalesTaxVat5
 * @property-read float $shiftTotalSalesTaxVat105
 * @property-read float $shiftTotalSalesTaxVat7
 * @property-read float $shiftTotalSalesTaxVat107
 * @property-read float $shiftTotalSalesTaxVat10
 * @property-read float $shiftTotalSalesTaxVat110
 * @property-read float $shiftTotalSalesTaxVat20
 * @property-read float $shiftTotalSalesTaxVat120
 * @property-read float $shiftTotalSalesTaxVat22
 * @property-read float $shiftTotalSalesTaxVat122
 * @property-read int $shiftTotalSalesReturnCount
 * @property-read float $shiftTotalSalesReturnSum
 * @property-read float $shiftTotalSalesReturnPaymentsSum
 * @property-read float $shiftTotalSalesReturnPaymentsCash
 * @property-read float $shiftTotalSalesReturnPaymentsElectronically
 * @property-read float $shiftTotalSalesReturnPaymentsPrepaid
 * @property-read float $shiftTotalSalesReturnPaymentsCredit
 * @property-read float $shiftTotalSalesReturnPaymentsBarter
 * @property-read int $shiftTotalSalesReturnDiscountCount
 * @property-read float $shiftTotalSalesReturnDiscountSum
 * @property-read int $shiftTotalSalesReturnAddingCount
 * @property-read float $shiftTotalSalesReturnAddingSum
 * @property-read float $shiftTotalSalesReturnTaxVat0
 * @property-read float $shiftTotalSalesReturnTaxVatNo
 * @property-read float $shiftTotalSalesReturnTaxVat5
 * @property-read float $shiftTotalSalesReturnTaxVat105
 * @property-read float $shiftTotalSalesReturnTaxVat7
 * @property-read float $shiftTotalSalesReturnTaxVat107
 * @property-read float $shiftTotalSalesReturnTaxVat10
 * @property-read float $shiftTotalSalesReturnTaxVat110
 * @property-read float $shiftTotalSalesReturnTaxVat20
 * @property-read float $shiftTotalSalesReturnTaxVat120
 * @property-read float $shiftTotalSalesReturnTaxVat22
 * @property-read float $shiftTotalSalesReturnTaxVat122
 * @property-read int $shiftTotalSalesCorrectionCount
 * @property-read float $shiftTotalSalesCorrectionSum
 * @property-read float $shiftTotalSalesCorrectionPaymentsSum
 * @property-read float $shiftTotalSalesCorrectionPaymentsCash
 * @property-read float $shiftTotalSalesCorrectionPaymentsElectronically
 * @property-read float $shiftTotalSalesCorrectionPaymentsPrepaid
 * @property-read float $shiftTotalSalesCorrectionPaymentsCredit
 * @property-read float $shiftTotalSalesCorrectionPaymentsBarter
 * @property-read int $shiftTotalSalesCorrectionDiscountCount
 * @property-read float $shiftTotalSalesCorrectionDiscountSum
 * @property-read int $shiftTotalSalesCorrectionAddingCount
 * @property-read float $shiftTotalSalesCorrectionAddingSum
 * @property-read float $shiftTotalSalesCorrectionTaxVat0
 * @property-read float $shiftTotalSalesCorrectionTaxVatNo
 * @property-read float $shiftTotalSalesCorrectionTaxVat5
 * @property-read float $shiftTotalSalesCorrectionTaxVat105
 * @property-read float $shiftTotalSalesCorrectionTaxVat7
 * @property-read float $shiftTotalSalesCorrectionTaxVat107
 * @property-read float $shiftTotalSalesCorrectionTaxVat10
 * @property-read float $shiftTotalSalesCorrectionTaxVat110
 * @property-read float $shiftTotalSalesCorrectionTaxVat20
 * @property-read float $shiftTotalSalesCorrectionTaxVat120
 * @property-read float $shiftTotalSalesCorrectionTaxVat22
 * @property-read float $shiftTotalSalesCorrectionTaxVat122
 * @property-read int $shiftTotalSalesReturnCorrectionCount
 * @property-read float $shiftTotalSalesReturnCorrectionSum
 * @property-read float $shiftTotalSalesReturnCorrectionPaymentsSum
 * @property-read float $shiftTotalSalesReturnCorrectionPaymentsCash
 * @property-read float $shiftTotalSalesReturnCorrectionPaymentsElectronically
 * @property-read float $shiftTotalSalesReturnCorrectionPaymentsPrepaid
 * @property-read float $shiftTotalSalesReturnCorrectionPaymentsCredit
 * @property-read float $shiftTotalSalesReturnCorrectionPaymentsBarter
 * @property-read int $shiftTotalSalesReturnCorrectionDiscountCount
 * @property-read float $shiftTotalSalesReturnCorrectionDiscountSum
 * @property-read int $shiftTotalSalesReturnCorrectionAddingCount
 * @property-read float $shiftTotalSalesReturnCorrectionAddingSum
 * @property-read float $shiftTotalSalesReturnCorrectionTaxVat0
 * @property-read float $shiftTotalSalesReturnCorrectionTaxVatNo
 * @property-read float $shiftTotalSalesReturnCorrectionTaxVat5
 * @property-read float $shiftTotalSalesReturnCorrectionTaxVat105
 * @property-read float $shiftTotalSalesReturnCorrectionTaxVat7
 * @property-read float $shiftTotalSalesReturnCorrectionTaxVat107
 * @property-read float $shiftTotalSalesReturnCorrectionTaxVat10
 * @property-read float $shiftTotalSalesReturnCorrectionTaxVat110
 * @property-read float $shiftTotalSalesReturnCorrectionTaxVat20
 * @property-read float $shiftTotalSalesReturnCorrectionTaxVat120
 * @property-read float $shiftTotalSalesReturnCorrectionTaxVat22
 * @property-read float $shiftTotalSalesReturnCorrectionTaxVat122
 * @property-read int $shiftTotalPurchasesCount
 * @property-read float $shiftTotalPurchasesSum
 * @property-read float $shiftTotalPurchasesPaymentsSum
 * @property-read float $shiftTotalPurchasesPaymentsCash
 * @property-read float $shiftTotalPurchasesPaymentsElectronically
 * @property-read float $shiftTotalPurchasesPaymentsPrepaid
 * @property-read float $shiftTotalPurchasesPaymentsCredit
 * @property-read float $shiftTotalPurchasesPaymentsBarter
 * @property-read int $shiftTotalPurchasesDiscountCount
 * @property-read float $shiftTotalPurchasesDiscountSum
 * @property-read int $shiftTotalPurchasesAddingCount
 * @property-read float $shiftTotalPurchasesAddingSum
 * @property-read float $shiftTotalPurchasesTaxVat0
 * @property-read float $shiftTotalPurchasesTaxVatNo
 * @property-read float $shiftTotalPurchasesTaxVat5
 * @property-read float $shiftTotalPurchasesTaxVat105
 * @property-read float $shiftTotalPurchasesTaxVat7
 * @property-read float $shiftTotalPurchasesTaxVat107
 * @property-read float $shiftTotalPurchasesTaxVat10
 * @property-read float $shiftTotalPurchasesTaxVat110
 * @property-read float $shiftTotalPurchasesTaxVat20
 * @property-read float $shiftTotalPurchasesTaxVat120
 * @property-read float $shiftTotalPurchasesTaxVat22
 * @property-read float $shiftTotalPurchasesTaxVat122
 * @property-read int $shiftTotalPurchasesReturnCount
 * @property-read float $shiftTotalPurchasesReturnSum
 * @property-read float $shiftTotalPurchasesReturnPaymentsSum
 * @property-read float $shiftTotalPurchasesReturnPaymentsCash
 * @property-read float $shiftTotalPurchasesReturnPaymentsElectronically
 * @property-read float $shiftTotalPurchasesReturnPaymentsPrepaid
 * @property-read float $shiftTotalPurchasesReturnPaymentsCredit
 * @property-read float $shiftTotalPurchasesReturnPaymentsBarter
 * @property-read int $shiftTotalPurchasesReturnDiscountCount
 * @property-read float $shiftTotalPurchasesReturnDiscountSum
 * @property-read int $shiftTotalPurchasesReturnAddingCount
 * @property-read float $shiftTotalPurchasesReturnAddingSum
 * @property-read float $shiftTotalPurchasesReturnTaxVat0
 * @property-read float $shiftTotalPurchasesReturnTaxVatNo
 * @property-read float $shiftTotalPurchasesReturnTaxVat5
 * @property-read float $shiftTotalPurchasesReturnTaxVat105
 * @property-read float $shiftTotalPurchasesReturnTaxVat7
 * @property-read float $shiftTotalPurchasesReturnTaxVat107
 * @property-read float $shiftTotalPurchasesReturnTaxVat10
 * @property-read float $shiftTotalPurchasesReturnTaxVat110
 * @property-read float $shiftTotalPurchasesReturnTaxVat20
 * @property-read float $shiftTotalPurchasesReturnTaxVat120
 * @property-read float $shiftTotalPurchasesReturnTaxVat22
 * @property-read float $shiftTotalPurchasesReturnTaxVat122
 * @property-read int $shiftTotalPurchasesCorrectionCount
 * @property-read float $shiftTotalPurchasesCorrectionSum
 * @property-read float $shiftTotalPurchasesCorrectionPaymentsSum
 * @property-read float $shiftTotalPurchasesCorrectionPaymentsCash
 * @property-read float $shiftTotalPurchasesCorrectionPaymentsElectronically
 * @property-read float $shiftTotalPurchasesCorrectionPaymentsPrepaid
 * @property-read float $shiftTotalPurchasesCorrectionPaymentsCredit
 * @property-read float $shiftTotalPurchasesCorrectionPaymentsBarter
 * @property-read int $shiftTotalPurchasesCorrectionDiscountCount
 * @property-read float $shiftTotalPurchasesCorrectionDiscountSum
 * @property-read int $shiftTotalPurchasesCorrectionAddingCount
 * @property-read float $shiftTotalPurchasesCorrectionAddingSum
 * @property-read float $shiftTotalPurchasesCorrectionTaxVat0
 * @property-read float $shiftTotalPurchasesCorrectionTaxVatNo
 * @property-read float $shiftTotalPurchasesCorrectionTaxVat5
 * @property-read float $shiftTotalPurchasesCorrectionTaxVat105
 * @property-read float $shiftTotalPurchasesCorrectionTaxVat7
 * @property-read float $shiftTotalPurchasesCorrectionTaxVat107
 * @property-read float $shiftTotalPurchasesCorrectionTaxVat10
 * @property-read float $shiftTotalPurchasesCorrectionTaxVat110
 * @property-read float $shiftTotalPurchasesCorrectionTaxVat20
 * @property-read float $shiftTotalPurchasesCorrectionTaxVat120
 * @property-read float $shiftTotalPurchasesCorrectionTaxVat22
 * @property-read float $shiftTotalPurchasesCorrectionTaxVat122
 * @property-read int $shiftTotalPurchasesReturnCorrectionCount
 * @property-read float $shiftTotalPurchasesReturnCorrectionSum
 * @property-read float $shiftTotalPurchasesReturnCorrectionPaymentsSum
 * @property-read float $shiftTotalPurchasesReturnCorrectionPaymentsCash
 * @property-read float $shiftTotalPurchasesReturnCorrectionPaymentsElectronically
 * @property-read float $shiftTotalPurchasesReturnCorrectionPaymentsPrepaid
 * @property-read float $shiftTotalPurchasesReturnCorrectionPaymentsCredit
 * @property-read float $shiftTotalPurchasesReturnCorrectionPaymentsBarter
 * @property-read int $shiftTotalPurchasesReturnCorrectionDiscountCount
 * @property-read float $shiftTotalPurchasesReturnCorrectionDiscountSum
 * @property-read int $shiftTotalPurchasesReturnCorrectionAddingCount
 * @property-read float $shiftTotalPurchasesReturnCorrectionAddingSum
 * @property-read float $shiftTotalPurchasesReturnCorrectionTaxVat0
 * @property-read float $shiftTotalPurchasesReturnCorrectionTaxVatNo
 * @property-read float $shiftTotalPurchasesReturnCorrectionTaxVat5
 * @property-read float $shiftTotalPurchasesReturnCorrectionTaxVat105
 * @property-read float $shiftTotalPurchasesReturnCorrectionTaxVat7
 * @property-read float $shiftTotalPurchasesReturnCorrectionTaxVat107
 * @property-read float $shiftTotalPurchasesReturnCorrectionTaxVat10
 * @property-read float $shiftTotalPurchasesReturnCorrectionTaxVat110
 * @property-read float $shiftTotalPurchasesReturnCorrectionTaxVat20
 * @property-read float $shiftTotalPurchasesReturnCorrectionTaxVat120
 * @property-read float $shiftTotalPurchasesReturnCorrectionTaxVat22
 * @property-read float $shiftTotalPurchasesReturnCorrectionTaxVat122
 * @property-read bool $overallIsDataLoaded
 * @property-read float $overallSum
 * @property-read int $overallCount
 * @property-read float $overallCashDrawerSum
 * @property-read int $overallCashDrawerCount
 * @property-read float $overallCorrectionSum
 * @property-read int $overallCorrectionsNumber
 * @property-read int $overallSalesCount
 * @property-read float $overallSalesSum
 * @property-read float $overallSalesPaymentsSum
 * @property-read float $overallSalesPaymentsCash
 * @property-read float $overallSalesPaymentsElectronically
 * @property-read float $overallSalesPaymentsPrepaid
 * @property-read float $overallSalesPaymentsCredit
 * @property-read float $overallSalesPaymentsBarter
 * @property-read int $overallSalesDiscountCount
 * @property-read float $overallSalesDiscountSum
 * @property-read int $overallSalesAddingCount
 * @property-read float $overallSalesAddingSum
 * @property-read float $overallSalesTaxVat0
 * @property-read float $overallSalesTaxVatNo
 * @property-read float $overallSalesTaxVat5
 * @property-read float $overallSalesTaxVat105
 * @property-read float $overallSalesTaxVat7
 * @property-read float $overallSalesTaxVat107
 * @property-read float $overallSalesTaxVat10
 * @property-read float $overallSalesTaxVat110
 * @property-read float $overallSalesTaxVat20
 * @property-read float $overallSalesTaxVat120
 * @property-read float $overallSalesTaxVat22
 * @property-read float $overallSalesTaxVat122
 * @property-read int $overallSalesReturnCount
 * @property-read float $overallSalesReturnSum
 * @property-read float $overallSalesReturnPaymentsSum
 * @property-read float $overallSalesReturnPaymentsCash
 * @property-read float $overallSalesReturnPaymentsElectronically
 * @property-read float $overallSalesReturnPaymentsPrepaid
 * @property-read float $overallSalesReturnPaymentsCredit
 * @property-read float $overallSalesReturnPaymentsBarter
 * @property-read int $overallSalesReturnDiscountCount
 * @property-read float $overallSalesReturnDiscountSum
 * @property-read int $overallSalesReturnAddingCount
 * @property-read float $overallSalesReturnAddingSum
 * @property-read float $overallSalesReturnTaxVat0
 * @property-read float $overallSalesReturnTaxVatNo
 * @property-read float $overallSalesReturnTaxVat5
 * @property-read float $overallSalesReturnTaxVat105
 * @property-read float $overallSalesReturnTaxVat7
 * @property-read float $overallSalesReturnTaxVat107
 * @property-read float $overallSalesReturnTaxVat10
 * @property-read float $overallSalesReturnTaxVat110
 * @property-read float $overallSalesReturnTaxVat20
 * @property-read float $overallSalesReturnTaxVat120
 * @property-read float $overallSalesReturnTaxVat22
 * @property-read float $overallSalesReturnTaxVat122
 * @property-read int $overallSalesCorrectionCount
 * @property-read float $overallSalesCorrectionSum
 * @property-read float $overallSalesCorrectionPaymentsSum
 * @property-read float $overallSalesCorrectionPaymentsCash
 * @property-read float $overallSalesCorrectionPaymentsElectronically
 * @property-read float $overallSalesCorrectionPaymentsPrepaid
 * @property-read float $overallSalesCorrectionPaymentsCredit
 * @property-read float $overallSalesCorrectionPaymentsBarter
 * @property-read int $overallSalesCorrectionDiscountCount
 * @property-read float $overallSalesCorrectionDiscountSum
 * @property-read int $overallSalesCorrectionAddingCount
 * @property-read float $overallSalesCorrectionAddingSum
 * @property-read float $overallSalesCorrectionTaxVat0
 * @property-read float $overallSalesCorrectionTaxVatNo
 * @property-read float $overallSalesCorrectionTaxVat5
 * @property-read float $overallSalesCorrectionTaxVat105
 * @property-read float $overallSalesCorrectionTaxVat7
 * @property-read float $overallSalesCorrectionTaxVat107
 * @property-read float $overallSalesCorrectionTaxVat10
 * @property-read float $overallSalesCorrectionTaxVat110
 * @property-read float $overallSalesCorrectionTaxVat20
 * @property-read float $overallSalesCorrectionTaxVat120
 * @property-read float $overallSalesCorrectionTaxVat22
 * @property-read float $overallSalesCorrectionTaxVat122
 * @property-read int $overallSalesReturnCorrectionCount
 * @property-read float $overallSalesReturnCorrectionSum
 * @property-read float $overallSalesReturnCorrectionPaymentsSum
 * @property-read float $overallSalesReturnCorrectionPaymentsCash
 * @property-read float $overallSalesReturnCorrectionPaymentsElectronically
 * @property-read float $overallSalesReturnCorrectionPaymentsPrepaid
 * @property-read float $overallSalesReturnCorrectionPaymentsCredit
 * @property-read float $overallSalesReturnCorrectionPaymentsBarter
 * @property-read int $overallSalesReturnCorrectionDiscountCount
 * @property-read float $overallSalesReturnCorrectionDiscountSum
 * @property-read int $overallSalesReturnCorrectionAddingCount
 * @property-read float $overallSalesReturnCorrectionAddingSum
 * @property-read float $overallSalesReturnCorrectionTaxVat0
 * @property-read float $overallSalesReturnCorrectionTaxVatNo
 * @property-read float $overallSalesReturnCorrectionTaxVat5
 * @property-read float $overallSalesReturnCorrectionTaxVat105
 * @property-read float $overallSalesReturnCorrectionTaxVat7
 * @property-read float $overallSalesReturnCorrectionTaxVat107
 * @property-read float $overallSalesReturnCorrectionTaxVat10
 * @property-read float $overallSalesReturnCorrectionTaxVat110
 * @property-read float $overallSalesReturnCorrectionTaxVat20
 * @property-read float $overallSalesReturnCorrectionTaxVat120
 * @property-read float $overallSalesReturnCorrectionTaxVat22
 * @property-read float $overallSalesReturnCorrectionTaxVat122
 * @property-read int $overallPurchasesCount
 * @property-read float $overallPurchasesSum
 * @property-read float $overallPurchasesPaymentsSum
 * @property-read float $overallPurchasesPaymentsCash
 * @property-read float $overallPurchasesPaymentsElectronically
 * @property-read float $overallPurchasesPaymentsPrepaid
 * @property-read float $overallPurchasesPaymentsCredit
 * @property-read float $overallPurchasesPaymentsBarter
 * @property-read int $overallPurchasesDiscountCount
 * @property-read float $overallPurchasesDiscountSum
 * @property-read int $overallPurchasesAddingCount
 * @property-read float $overallPurchasesAddingSum
 * @property-read float $overallPurchasesTaxVat0
 * @property-read float $overallPurchasesTaxVatNo
 * @property-read float $overallPurchasesTaxVat5
 * @property-read float $overallPurchasesTaxVat105
 * @property-read float $overallPurchasesTaxVat7
 * @property-read float $overallPurchasesTaxVat107
 * @property-read float $overallPurchasesTaxVat10
 * @property-read float $overallPurchasesTaxVat110
 * @property-read float $overallPurchasesTaxVat20
 * @property-read float $overallPurchasesTaxVat120
 * @property-read float $overallPurchasesTaxVat22
 * @property-read float $overallPurchasesTaxVat122
 * @property-read int $overallPurchasesReturnCount
 * @property-read float $overallPurchasesReturnSum
 * @property-read float $overallPurchasesReturnPaymentsSum
 * @property-read float $overallPurchasesReturnPaymentsCash
 * @property-read float $overallPurchasesReturnPaymentsElectronically
 * @property-read float $overallPurchasesReturnPaymentsPrepaid
 * @property-read float $overallPurchasesReturnPaymentsCredit
 * @property-read float $overallPurchasesReturnPaymentsBarter
 * @property-read int $overallPurchasesReturnDiscountCount
 * @property-read float $overallPurchasesReturnDiscountSum
 * @property-read int $overallPurchasesReturnAddingCount
 * @property-read float $overallPurchasesReturnAddingSum
 * @property-read float $overallPurchasesReturnTaxVat0
 * @property-read float $overallPurchasesReturnTaxVatNo
 * @property-read float $overallPurchasesReturnTaxVat5
 * @property-read float $overallPurchasesReturnTaxVat105
 * @property-read float $overallPurchasesReturnTaxVat7
 * @property-read float $overallPurchasesReturnTaxVat107
 * @property-read float $overallPurchasesReturnTaxVat10
 * @property-read float $overallPurchasesReturnTaxVat110
 * @property-read float $overallPurchasesReturnTaxVat20
 * @property-read float $overallPurchasesReturnTaxVat120
 * @property-read float $overallPurchasesReturnTaxVat22
 * @property-read float $overallPurchasesReturnTaxVat122
 * @property-read int $overallPurchasesCorrectionCount
 * @property-read float $overallPurchasesCorrectionSum
 * @property-read float $overallPurchasesCorrectionPaymentsSum
 * @property-read float $overallPurchasesCorrectionPaymentsCash
 * @property-read float $overallPurchasesCorrectionPaymentsElectronically
 * @property-read float $overallPurchasesCorrectionPaymentsPrepaid
 * @property-read float $overallPurchasesCorrectionPaymentsCredit
 * @property-read float $overallPurchasesCorrectionPaymentsBarter
 * @property-read int $overallPurchasesCorrectionDiscountCount
 * @property-read float $overallPurchasesCorrectionDiscountSum
 * @property-read int $overallPurchasesCorrectionAddingCount
 * @property-read float $overallPurchasesCorrectionAddingSum
 * @property-read float $overallPurchasesCorrectionTaxVat0
 * @property-read float $overallPurchasesCorrectionTaxVatNo
 * @property-read float $overallPurchasesCorrectionTaxVat5
 * @property-read float $overallPurchasesCorrectionTaxVat105
 * @property-read float $overallPurchasesCorrectionTaxVat7
 * @property-read float $overallPurchasesCorrectionTaxVat107
 * @property-read float $overallPurchasesCorrectionTaxVat10
 * @property-read float $overallPurchasesCorrectionTaxVat110
 * @property-read float $overallPurchasesCorrectionTaxVat20
 * @property-read float $overallPurchasesCorrectionTaxVat120
 * @property-read float $overallPurchasesCorrectionTaxVat22
 * @property-read float $overallPurchasesCorrectionTaxVat122
 * @property-read int $overallPurchasesReturnCorrectionCount
 * @property-read float $overallPurchasesReturnCorrectionSum
 * @property-read float $overallPurchasesReturnCorrectionPaymentsSum
 * @property-read float $overallPurchasesReturnCorrectionPaymentsCash
 * @property-read float $overallPurchasesReturnCorrectionPaymentsElectronically
 * @property-read float $overallPurchasesReturnCorrectionPaymentsPrepaid
 * @property-read float $overallPurchasesReturnCorrectionPaymentsCredit
 * @property-read float $overallPurchasesReturnCorrectionPaymentsBarter
 * @property-read int $overallPurchasesReturnCorrectionDiscountCount
 * @property-read float $overallPurchasesReturnCorrectionDiscountSum
 * @property-read int $overallPurchasesReturnCorrectionAddingCount
 * @property-read float $overallPurchasesReturnCorrectionAddingSum
 * @property-read float $overallPurchasesReturnCorrectionTaxVat0
 * @property-read float $overallPurchasesReturnCorrectionTaxVatNo
 * @property-read float $overallPurchasesReturnCorrectionTaxVat5
 * @property-read float $overallPurchasesReturnCorrectionTaxVat105
 * @property-read float $overallPurchasesReturnCorrectionTaxVat7
 * @property-read float $overallPurchasesReturnCorrectionTaxVat107
 * @property-read float $overallPurchasesReturnCorrectionTaxVat10
 * @property-read float $overallPurchasesReturnCorrectionTaxVat110
 * @property-read float $overallPurchasesReturnCorrectionTaxVat20
 * @property-read float $overallPurchasesReturnCorrectionTaxVat120
 * @property-read float $overallPurchasesReturnCorrectionTaxVat22
 * @property-read float $overallPurchasesReturnCorrectionTaxVat122
 * @property-read float $checkSum
 * @property-read float $checkChange
 * @property-read mixed $checkCashSum
 * @property-read int $checkDrawerNumber
 * @property-read bool $checkIsTrustedInFn
 * @property-read bool $checkIsFiscal
 * @property-read bool $checkIsOperationOnline
 * @property-read bool $checkIsElectronically
 * @property-read bool $checkIsProcessed
 * @property-read bool $checkIsReplaceTax
 * @property-read ?string $checkClientContact
 * @property-read TaxSystem $checkTaxType
 * @property-read int $checkTimeZone
 * @property-read ?string $checkAdditionalAttribute
 * @property-read int $checkShiftNumber
 * @property-read int $checkDocNumber
 * @property-read int $checkDocNumberInShift
 * @property-read ?string $checkFiscalSign
 * @property-read ?string $checkFn
 * @property-read ?string $checkFiscalDate
 * @property-read ?string $checkCashierName
 * @property-read ?string $checkCashierVatin
 * @property-read ?string $checkSaleAddress
 * @property-read ?string $checkSaleLocation
 * @property-read ?string $checkFfdVersion
 * @property-read ?string $checkTlv
 * @property-read CheckType $checkTaskType
 * @property-read ?string $checkDocId
 * @property-read ?string $checkDate
 * @property-read ?string $checkTerminalId
 * @property-read ?string $checkDeviceName
 * @property-read ?string $checkPoolId
 * @property-read int $checkResultCode
 * @property-read ?string $checkResultDescription
 * @property-read ?string $checkServerVersion
 * @property-read int $checkAnullatesCount
 * @property-read CorrectionTypes $correctionDataType
 * @property-read ?string $correctionDataDescription
 * @property-read ?string $correctionDataDate
 * @property-read ?string $correctionDataNumber
 * @property-read ?string $organizationInfo
 * @property-read ?string $organizationVatin
 * @property-read ?string $ofdName
 * @property-read ?string $ofdVatin
 * @property-read ?string $ofdHost
 * @property-read int $ofdPort
 * @property-read ?string $customerDetailInfo
 * @property-read ?string $customerDetailInn
 * @property-read ?string $customerDetailEmail
 * @property-read ?string $customerDetailPhone
 * @property-read ?string $customerDetailDateOfBirth
 * @property-read ?string $customerDetailCitizenship
 * @property-read mixed $customerDetailDocumentTypeCode
 * @property-read ?string $customerDetailDocumentData
 * @property-read ?string $customerDetailAddress
 * @property-read ?string $qrDataDate
 * @property-read float $qrDataAmount
 * @property-read ?string $qrDataFn
 * @property-read int $qrDataFd
 * @property-read ?string $qrDataFp
 * @property-read int $qrDataN
 * @property-read float $paymentsCash
 * @property-read float $paymentsElectronic
 * @property-read float $paymentsPrePaid
 * @property-read float $paymentsCredit
 * @property-read float $paymentsBarter
 * @property-read int $checkItemsCount
 * @property-read \Skkm\Connector\Dto\Results\CheckItem[] $checkItems
 * @property-read ?string $operationDocId
 * @property-read CheckType $operationTaskType
 * @property-read ?string $operationDate
 * @property-read ?string $operationDeviceName
 * @property-read bool $operationIsProcessed
 * @property-read int $operationResultCode
 * @property-read ?string $operationResultDescription
 * @property-read ?string $operationServerVersion
 * @property-read ?string $operationBaseDocId
 * @property-read ?string $operationRequestId
 * @property-read ?string $operationTerminalId
 * @property-read ?string $operationPoolId
 * @property-read ?string $operationClientVersion
 * @property-read ?string $operationSenderAppName
 * @property-read ?string $operationSenderAppVersion
 * @property-read ?string $operationDeviceModel
 * @property-read ?string $operationDeviceSerialNumber
 * @property-read ?string $operationDeviceFirmwareVersion
 * @property-read ?string $taskStatusDocId
 * @property-read ?string $taskStatusDeviceName
 * @property-read QueueTaskStatus $taskStatusSentToPrint
 * @property-read int $taskStatusNumberInQueue
 * @property-read int $taskStatusQueueSize
 * @property-read int $taskStatusShiftNumber
 * @property-read int $taskStatusDocNumber
 * @property-read CheckType $taskStatusTaskType
 * @property-read ?string $taskStatusFiscalSign
 * @property-read int $taskStatusResultCode
 * @property-read ?string $taskStatusResultDescription
 * @property-read ?string $taskStatusDate
 * @property-read ?string $queueTaskDocId
 * @property-read ?string $queueTaskDeviceName
 * @property-read DocumentPrintState $queueTaskDocState
 * @property-read QueueState $queueTaskQueueState
 * @property-read int $queueTaskNumberInQueue
 * @property-read ?string $queueTaskPrintStatusDescription
 * @property-read ?string $queueTaskFiscalSign
 * @property-read int $queueTaskResultCode
 * @property-read ?string $queueTaskResultDescription
 * @property-read ?string $queueTaskDate
 * @property-read ?string $markingProcessingGuid
 * @property-read bool $markingProcessingResult
 * @property-read int $markingProcessingResultCode
 * @property-read mixed $markingProcessingStatusInfo
 * @property-read int $markingProcessingHandleCode
 * @property-read int $markingProcessingRequestStatus
 * @property-read FiscalizationOperationType $fiscalizationResultOperationType
 * @property-read ?string $fiscalizationResultCompanyName
 * @property-read ?string $fiscalizationResultVatin
 * @property-read ?string $fiscalizationResultTaxationSystems
 * @property-read ?string $fiscalizationResultFfdVersionKkt
 * @property-read ?string $fiscalizationResultFfdVersionFn
 * @property-read bool $markingCheckIsmConnected
 * @property-read bool $markingCheckFormatChecking
 * @property-read bool $markingCheckChecking
 * @property-read bool $markingCheckCheckingResult
 * @property-read ?string $markingCheckBarcode
 * @property-read int $markingResultCode
 * @property-read ?string $markingResultDescription
 * @property-read CodeMarkInfo[] $markingCodesInfo
 * @property-read int $markingCodesCount
 * @property-read ?string $markingReqId
 * @property-read int $markingReqTimestamp
 * @property-read bool $markingIsCheckedOffline
 * @property-read LocalModuleStatus $markingStatus
 * @property-read bool $markingRequiresDownload
 * @property-read ?string $markingVersion
 * @property-read ?string $markingServiceUrl
 * @property-read ?string $markingOperationMode
 * @property-read ?string $markingName
 * @property-read ?string $markingInst
 * @property-read ?string $markingInn
 * @property-read ?string $markingDbVersion
 * @property-read int $markingLastUpdate
 * @property-read int $markingLastSync
 * @property-read ?string $markingLastUpdateDate
 * @property-read ?string $markingLastSyncDate
 * @property-read array<string, ReplicationItem> $markingReplicationStatus
 * @property-read LocalCheckResult[] $markingLocalCheckResults
 * @property-read int $shiftStatusShiftNumber
 * @property-read int $shiftStatusCheckNumber
 * @property-read ShiftState $shiftStatusShiftState
 * @property-read int $shiftStatusBacklogDocumentsCounter
 * @property-read int $shiftStatusBacklogDocumentFirstNumber
 * @property-read ?string $shiftStatusBacklogDocumentFirstDateTime
 * @property-read ?string $printTemplateName
 * @property-read PrintTemplateType $printTemplateType
 * @property-read int $printTemplateLineCount
 * @property-read ?string $checkTemplateName
 * @property-read CheckType $checkTemplatePaymentType
 * @property-read TaxSystem $checkTemplateTaxVariant
 * @property-read CheckTimeZone $checkTemplateTimeZone
 * @property-read bool $checkTemplateOperationOnline
 * @property-read bool $checkTemplateIsReplaceTax
 * @property-read bool $checkTemplateElectronically
 * @property-read bool $checkTemplateIsFiscal
 * @property-read bool $checkTemplateTrustedInFn
 * @property-read float $checkTemplateSum
 * @property-read float $checkTemplateChange
 * @property-read int $checkTemplateMtNumber
 * @property-read bool $checkTemplatePrintError
 * @property-read ?string $checkTemplateAdditionalAttribute
 * @property-read float $checkTemplatePaymentsCash
 * @property-read float $checkTemplatePaymentsElectronic
 * @property-read float $checkTemplatePaymentsPrePaid
 * @property-read float $checkTemplatePaymentsCredit
 * @property-read float $checkTemplatePaymentsBarter
 * @property-read ?string $checkTemplateCustomerInfo
 * @property-read ?string $checkTemplateCustomerInn
 * @property-read ?string $checkTemplateCustomerEmail
 * @property-read ?string $checkTemplateCustomerPhone
 * @property-read ?string $checkTemplateCustomerDateOfBirth
 * @property-read ?string $checkTemplateCustomerCitizenship
 * @property-read mixed $checkTemplateCustomerDocumentTypeCode
 * @property-read ?string $checkTemplateCustomerDocumentData
 * @property-read ?string $checkTemplateCustomerAddress
 * @property-read CorrectionTypes $checkTemplateCorrectionType
 * @property-read ?string $checkTemplateCorrectionDescription
 * @property-read ?string $checkTemplateCorrectionDate
 * @property-read ?string $checkTemplateCorrectionNumber
 * @property-read \Skkm\Connector\Dto\Results\CheckItem[] $checkTemplateItems
 */
trait Response
{
    /** @var list<string> */
    private const FLATTEN_NAMES = [
        'backlogDocumentsCounter',
        'backlogDocumentFirstNumber',
        'backlogDocumentFirstDateTime',
        'ofdStatusIsCompleted',
        'ofdStatusIsConnectedOFD',
        'ofdStatusIsExistDocsToSend',
        'ofdStatusDocumentsCount',
        'ofdStatusFirstDocumentNumber',
        'ofdStatusFirstDocumentDate',
        'ofdStatusIsOfdMessageRead',
        'deviceNames',
        'deviceDrivers',
        'devicePools',
        'deviceStatusDescriptions',
        'statusIsFnPresent',
        'statusIsFnError',
        'statusIsIsmDisconnected',
        'statusIsOfdDisconnected',
        'statusIsFiscal',
        'statusIsShiftOpened',
        'statusIsShiftExpired',
        'statusIsDrawerOpened',
        'statusIsCheckPaperPresent',
        'statusIsCoverOpened',
        'statusIsBatteryLow',
        'statusIsOpenDocument',
        'statusShiftNumber',
        'statusDocNumber',
        'statusLineLength',
        'statusComputerTime',
        'statusDeviceTime',
        'statusDocNumberInShift',
        'statusCashSum',
        'statusTotalSum',
        'statusOpenShiftTime',
        'statusIsControlPaperPresent',
        'statusIsWaitContinuePrint',
        'statusIsBusy',
        'statusTaskId',
        'statusError',
        'statusErrorCode',
        'statusErrorCodeDescription',
        'statusDriverMode',
        'statusDriverModeDescription',
        'statusDriverAdvancedMode',
        'statusDriverAdvancedModeDescription',
        'licenseStatus',
        'licenseUpdated',
        'licenseCode',
        'licenseIsEndUser',
        'licenseIsActivated',
        'licenseIsBlocked',
        'licenseBlockDate',
        'licenseDate',
        'licenseExpired',
        'licenseUpdateExpired',
        'licenseLimitInstalls',
        'licenseNeedObjectActivation',
        'licenseLimitObjects',
        'ismAddress',
        'ismPort',
        'ismBacklogDocumentsCounter',
        'ismBacklogDocumentFirstNumber',
        'ismBacklogDocumentFirstDateTime',
        'ismLastSuccessConnectionDateTime',
        'ismErrorFnCommandCode',
        'ismErrorDocumentNumber',
        'ismErrorFnCode',
        'ismErrorFnDescription',
        'ismErrorNetworkCode',
        'ismErrorNetworkDescription',
        'ismErrorIsmCode',
        'ismErrorIsmDescription',
        'fnModesIsPrinterAutomatic',
        'fnModesIsOfflineMode',
        'fnModesIsServiceSign',
        'fnModesIsBsoSign',
        'fnModesIsCalcOnlineSign',
        'fnModesIsDataEncryption',
        'fnModesIsSaleExcisableGoods',
        'fnModesIsSignOfGambling',
        'fnModesIsSignOfLottery',
        'fnModesIsPawnshop',
        'fnModesIsAssurance',
        'fnModesIsMarking',
        'fnModesIsVendingMachine',
        'fnModesIsCateringServices',
        'fnModesIsWholesaleTrade',
        'fnModesIsAutomaticMode',
        'fnWarningsIsCriticalError',
        'fnWarningsIsMemoryOverflow',
        'fnWarningsIsNeedReplacement',
        'fnWarningsIsOfdTimeout',
        'fnWarningsIsResourceExhausted',
        'deviceModelName',
        'deviceLicenses',
        'driverType',
        'driverVersion',
        'driverVendor',
        'fnVersion',
        'fnExecution',
        'fnLivePhase',
        'fnSaleAddress',
        'fnSaleLocation',
        'fnTaxVariant',
        'fnSignOfAgent',
        'fnAutomaticNumber',
        'fnSenderEmail',
        'fnContainsKeysUpdaterServerUri',
        'fnFiscalizationsCount',
        'fnFiscalizationsFree',
        'fnFiscalizationDateTime',
        'fnFiscalizationDocumentNumber',
        'fnReasonCode',
        'shiftTotalIsCountersReaded',
        'shiftTotalShiftNumber',
        'shiftTotalCashDrawerSum',
        'shiftTotalCashDrawerCount',
        'shiftTotalIncomeSum',
        'shiftTotalIncomeCount',
        'shiftTotalOutcomeSum',
        'shiftTotalOutcomeCount',
        'shiftTotalCorrectionSum',
        'shiftTotalCorrectionsNumber',
        'shiftTotalSalesCount',
        'shiftTotalSalesSum',
        'shiftTotalSalesPaymentsSum',
        'shiftTotalSalesPaymentsCash',
        'shiftTotalSalesPaymentsElectronically',
        'shiftTotalSalesPaymentsPrepaid',
        'shiftTotalSalesPaymentsCredit',
        'shiftTotalSalesPaymentsBarter',
        'shiftTotalSalesDiscountCount',
        'shiftTotalSalesDiscountSum',
        'shiftTotalSalesAddingCount',
        'shiftTotalSalesAddingSum',
        'shiftTotalSalesTaxVat0',
        'shiftTotalSalesTaxVatNo',
        'shiftTotalSalesTaxVat5',
        'shiftTotalSalesTaxVat105',
        'shiftTotalSalesTaxVat7',
        'shiftTotalSalesTaxVat107',
        'shiftTotalSalesTaxVat10',
        'shiftTotalSalesTaxVat110',
        'shiftTotalSalesTaxVat20',
        'shiftTotalSalesTaxVat120',
        'shiftTotalSalesTaxVat22',
        'shiftTotalSalesTaxVat122',
        'shiftTotalSalesReturnCount',
        'shiftTotalSalesReturnSum',
        'shiftTotalSalesReturnPaymentsSum',
        'shiftTotalSalesReturnPaymentsCash',
        'shiftTotalSalesReturnPaymentsElectronically',
        'shiftTotalSalesReturnPaymentsPrepaid',
        'shiftTotalSalesReturnPaymentsCredit',
        'shiftTotalSalesReturnPaymentsBarter',
        'shiftTotalSalesReturnDiscountCount',
        'shiftTotalSalesReturnDiscountSum',
        'shiftTotalSalesReturnAddingCount',
        'shiftTotalSalesReturnAddingSum',
        'shiftTotalSalesReturnTaxVat0',
        'shiftTotalSalesReturnTaxVatNo',
        'shiftTotalSalesReturnTaxVat5',
        'shiftTotalSalesReturnTaxVat105',
        'shiftTotalSalesReturnTaxVat7',
        'shiftTotalSalesReturnTaxVat107',
        'shiftTotalSalesReturnTaxVat10',
        'shiftTotalSalesReturnTaxVat110',
        'shiftTotalSalesReturnTaxVat20',
        'shiftTotalSalesReturnTaxVat120',
        'shiftTotalSalesReturnTaxVat22',
        'shiftTotalSalesReturnTaxVat122',
        'shiftTotalSalesCorrectionCount',
        'shiftTotalSalesCorrectionSum',
        'shiftTotalSalesCorrectionPaymentsSum',
        'shiftTotalSalesCorrectionPaymentsCash',
        'shiftTotalSalesCorrectionPaymentsElectronically',
        'shiftTotalSalesCorrectionPaymentsPrepaid',
        'shiftTotalSalesCorrectionPaymentsCredit',
        'shiftTotalSalesCorrectionPaymentsBarter',
        'shiftTotalSalesCorrectionDiscountCount',
        'shiftTotalSalesCorrectionDiscountSum',
        'shiftTotalSalesCorrectionAddingCount',
        'shiftTotalSalesCorrectionAddingSum',
        'shiftTotalSalesCorrectionTaxVat0',
        'shiftTotalSalesCorrectionTaxVatNo',
        'shiftTotalSalesCorrectionTaxVat5',
        'shiftTotalSalesCorrectionTaxVat105',
        'shiftTotalSalesCorrectionTaxVat7',
        'shiftTotalSalesCorrectionTaxVat107',
        'shiftTotalSalesCorrectionTaxVat10',
        'shiftTotalSalesCorrectionTaxVat110',
        'shiftTotalSalesCorrectionTaxVat20',
        'shiftTotalSalesCorrectionTaxVat120',
        'shiftTotalSalesCorrectionTaxVat22',
        'shiftTotalSalesCorrectionTaxVat122',
        'shiftTotalSalesReturnCorrectionCount',
        'shiftTotalSalesReturnCorrectionSum',
        'shiftTotalSalesReturnCorrectionPaymentsSum',
        'shiftTotalSalesReturnCorrectionPaymentsCash',
        'shiftTotalSalesReturnCorrectionPaymentsElectronically',
        'shiftTotalSalesReturnCorrectionPaymentsPrepaid',
        'shiftTotalSalesReturnCorrectionPaymentsCredit',
        'shiftTotalSalesReturnCorrectionPaymentsBarter',
        'shiftTotalSalesReturnCorrectionDiscountCount',
        'shiftTotalSalesReturnCorrectionDiscountSum',
        'shiftTotalSalesReturnCorrectionAddingCount',
        'shiftTotalSalesReturnCorrectionAddingSum',
        'shiftTotalSalesReturnCorrectionTaxVat0',
        'shiftTotalSalesReturnCorrectionTaxVatNo',
        'shiftTotalSalesReturnCorrectionTaxVat5',
        'shiftTotalSalesReturnCorrectionTaxVat105',
        'shiftTotalSalesReturnCorrectionTaxVat7',
        'shiftTotalSalesReturnCorrectionTaxVat107',
        'shiftTotalSalesReturnCorrectionTaxVat10',
        'shiftTotalSalesReturnCorrectionTaxVat110',
        'shiftTotalSalesReturnCorrectionTaxVat20',
        'shiftTotalSalesReturnCorrectionTaxVat120',
        'shiftTotalSalesReturnCorrectionTaxVat22',
        'shiftTotalSalesReturnCorrectionTaxVat122',
        'shiftTotalPurchasesCount',
        'shiftTotalPurchasesSum',
        'shiftTotalPurchasesPaymentsSum',
        'shiftTotalPurchasesPaymentsCash',
        'shiftTotalPurchasesPaymentsElectronically',
        'shiftTotalPurchasesPaymentsPrepaid',
        'shiftTotalPurchasesPaymentsCredit',
        'shiftTotalPurchasesPaymentsBarter',
        'shiftTotalPurchasesDiscountCount',
        'shiftTotalPurchasesDiscountSum',
        'shiftTotalPurchasesAddingCount',
        'shiftTotalPurchasesAddingSum',
        'shiftTotalPurchasesTaxVat0',
        'shiftTotalPurchasesTaxVatNo',
        'shiftTotalPurchasesTaxVat5',
        'shiftTotalPurchasesTaxVat105',
        'shiftTotalPurchasesTaxVat7',
        'shiftTotalPurchasesTaxVat107',
        'shiftTotalPurchasesTaxVat10',
        'shiftTotalPurchasesTaxVat110',
        'shiftTotalPurchasesTaxVat20',
        'shiftTotalPurchasesTaxVat120',
        'shiftTotalPurchasesTaxVat22',
        'shiftTotalPurchasesTaxVat122',
        'shiftTotalPurchasesReturnCount',
        'shiftTotalPurchasesReturnSum',
        'shiftTotalPurchasesReturnPaymentsSum',
        'shiftTotalPurchasesReturnPaymentsCash',
        'shiftTotalPurchasesReturnPaymentsElectronically',
        'shiftTotalPurchasesReturnPaymentsPrepaid',
        'shiftTotalPurchasesReturnPaymentsCredit',
        'shiftTotalPurchasesReturnPaymentsBarter',
        'shiftTotalPurchasesReturnDiscountCount',
        'shiftTotalPurchasesReturnDiscountSum',
        'shiftTotalPurchasesReturnAddingCount',
        'shiftTotalPurchasesReturnAddingSum',
        'shiftTotalPurchasesReturnTaxVat0',
        'shiftTotalPurchasesReturnTaxVatNo',
        'shiftTotalPurchasesReturnTaxVat5',
        'shiftTotalPurchasesReturnTaxVat105',
        'shiftTotalPurchasesReturnTaxVat7',
        'shiftTotalPurchasesReturnTaxVat107',
        'shiftTotalPurchasesReturnTaxVat10',
        'shiftTotalPurchasesReturnTaxVat110',
        'shiftTotalPurchasesReturnTaxVat20',
        'shiftTotalPurchasesReturnTaxVat120',
        'shiftTotalPurchasesReturnTaxVat22',
        'shiftTotalPurchasesReturnTaxVat122',
        'shiftTotalPurchasesCorrectionCount',
        'shiftTotalPurchasesCorrectionSum',
        'shiftTotalPurchasesCorrectionPaymentsSum',
        'shiftTotalPurchasesCorrectionPaymentsCash',
        'shiftTotalPurchasesCorrectionPaymentsElectronically',
        'shiftTotalPurchasesCorrectionPaymentsPrepaid',
        'shiftTotalPurchasesCorrectionPaymentsCredit',
        'shiftTotalPurchasesCorrectionPaymentsBarter',
        'shiftTotalPurchasesCorrectionDiscountCount',
        'shiftTotalPurchasesCorrectionDiscountSum',
        'shiftTotalPurchasesCorrectionAddingCount',
        'shiftTotalPurchasesCorrectionAddingSum',
        'shiftTotalPurchasesCorrectionTaxVat0',
        'shiftTotalPurchasesCorrectionTaxVatNo',
        'shiftTotalPurchasesCorrectionTaxVat5',
        'shiftTotalPurchasesCorrectionTaxVat105',
        'shiftTotalPurchasesCorrectionTaxVat7',
        'shiftTotalPurchasesCorrectionTaxVat107',
        'shiftTotalPurchasesCorrectionTaxVat10',
        'shiftTotalPurchasesCorrectionTaxVat110',
        'shiftTotalPurchasesCorrectionTaxVat20',
        'shiftTotalPurchasesCorrectionTaxVat120',
        'shiftTotalPurchasesCorrectionTaxVat22',
        'shiftTotalPurchasesCorrectionTaxVat122',
        'shiftTotalPurchasesReturnCorrectionCount',
        'shiftTotalPurchasesReturnCorrectionSum',
        'shiftTotalPurchasesReturnCorrectionPaymentsSum',
        'shiftTotalPurchasesReturnCorrectionPaymentsCash',
        'shiftTotalPurchasesReturnCorrectionPaymentsElectronically',
        'shiftTotalPurchasesReturnCorrectionPaymentsPrepaid',
        'shiftTotalPurchasesReturnCorrectionPaymentsCredit',
        'shiftTotalPurchasesReturnCorrectionPaymentsBarter',
        'shiftTotalPurchasesReturnCorrectionDiscountCount',
        'shiftTotalPurchasesReturnCorrectionDiscountSum',
        'shiftTotalPurchasesReturnCorrectionAddingCount',
        'shiftTotalPurchasesReturnCorrectionAddingSum',
        'shiftTotalPurchasesReturnCorrectionTaxVat0',
        'shiftTotalPurchasesReturnCorrectionTaxVatNo',
        'shiftTotalPurchasesReturnCorrectionTaxVat5',
        'shiftTotalPurchasesReturnCorrectionTaxVat105',
        'shiftTotalPurchasesReturnCorrectionTaxVat7',
        'shiftTotalPurchasesReturnCorrectionTaxVat107',
        'shiftTotalPurchasesReturnCorrectionTaxVat10',
        'shiftTotalPurchasesReturnCorrectionTaxVat110',
        'shiftTotalPurchasesReturnCorrectionTaxVat20',
        'shiftTotalPurchasesReturnCorrectionTaxVat120',
        'shiftTotalPurchasesReturnCorrectionTaxVat22',
        'shiftTotalPurchasesReturnCorrectionTaxVat122',
        'overallIsDataLoaded',
        'overallSum',
        'overallCount',
        'overallCashDrawerSum',
        'overallCashDrawerCount',
        'overallCorrectionSum',
        'overallCorrectionsNumber',
        'overallSalesCount',
        'overallSalesSum',
        'overallSalesPaymentsSum',
        'overallSalesPaymentsCash',
        'overallSalesPaymentsElectronically',
        'overallSalesPaymentsPrepaid',
        'overallSalesPaymentsCredit',
        'overallSalesPaymentsBarter',
        'overallSalesDiscountCount',
        'overallSalesDiscountSum',
        'overallSalesAddingCount',
        'overallSalesAddingSum',
        'overallSalesTaxVat0',
        'overallSalesTaxVatNo',
        'overallSalesTaxVat5',
        'overallSalesTaxVat105',
        'overallSalesTaxVat7',
        'overallSalesTaxVat107',
        'overallSalesTaxVat10',
        'overallSalesTaxVat110',
        'overallSalesTaxVat20',
        'overallSalesTaxVat120',
        'overallSalesTaxVat22',
        'overallSalesTaxVat122',
        'overallSalesReturnCount',
        'overallSalesReturnSum',
        'overallSalesReturnPaymentsSum',
        'overallSalesReturnPaymentsCash',
        'overallSalesReturnPaymentsElectronically',
        'overallSalesReturnPaymentsPrepaid',
        'overallSalesReturnPaymentsCredit',
        'overallSalesReturnPaymentsBarter',
        'overallSalesReturnDiscountCount',
        'overallSalesReturnDiscountSum',
        'overallSalesReturnAddingCount',
        'overallSalesReturnAddingSum',
        'overallSalesReturnTaxVat0',
        'overallSalesReturnTaxVatNo',
        'overallSalesReturnTaxVat5',
        'overallSalesReturnTaxVat105',
        'overallSalesReturnTaxVat7',
        'overallSalesReturnTaxVat107',
        'overallSalesReturnTaxVat10',
        'overallSalesReturnTaxVat110',
        'overallSalesReturnTaxVat20',
        'overallSalesReturnTaxVat120',
        'overallSalesReturnTaxVat22',
        'overallSalesReturnTaxVat122',
        'overallSalesCorrectionCount',
        'overallSalesCorrectionSum',
        'overallSalesCorrectionPaymentsSum',
        'overallSalesCorrectionPaymentsCash',
        'overallSalesCorrectionPaymentsElectronically',
        'overallSalesCorrectionPaymentsPrepaid',
        'overallSalesCorrectionPaymentsCredit',
        'overallSalesCorrectionPaymentsBarter',
        'overallSalesCorrectionDiscountCount',
        'overallSalesCorrectionDiscountSum',
        'overallSalesCorrectionAddingCount',
        'overallSalesCorrectionAddingSum',
        'overallSalesCorrectionTaxVat0',
        'overallSalesCorrectionTaxVatNo',
        'overallSalesCorrectionTaxVat5',
        'overallSalesCorrectionTaxVat105',
        'overallSalesCorrectionTaxVat7',
        'overallSalesCorrectionTaxVat107',
        'overallSalesCorrectionTaxVat10',
        'overallSalesCorrectionTaxVat110',
        'overallSalesCorrectionTaxVat20',
        'overallSalesCorrectionTaxVat120',
        'overallSalesCorrectionTaxVat22',
        'overallSalesCorrectionTaxVat122',
        'overallSalesReturnCorrectionCount',
        'overallSalesReturnCorrectionSum',
        'overallSalesReturnCorrectionPaymentsSum',
        'overallSalesReturnCorrectionPaymentsCash',
        'overallSalesReturnCorrectionPaymentsElectronically',
        'overallSalesReturnCorrectionPaymentsPrepaid',
        'overallSalesReturnCorrectionPaymentsCredit',
        'overallSalesReturnCorrectionPaymentsBarter',
        'overallSalesReturnCorrectionDiscountCount',
        'overallSalesReturnCorrectionDiscountSum',
        'overallSalesReturnCorrectionAddingCount',
        'overallSalesReturnCorrectionAddingSum',
        'overallSalesReturnCorrectionTaxVat0',
        'overallSalesReturnCorrectionTaxVatNo',
        'overallSalesReturnCorrectionTaxVat5',
        'overallSalesReturnCorrectionTaxVat105',
        'overallSalesReturnCorrectionTaxVat7',
        'overallSalesReturnCorrectionTaxVat107',
        'overallSalesReturnCorrectionTaxVat10',
        'overallSalesReturnCorrectionTaxVat110',
        'overallSalesReturnCorrectionTaxVat20',
        'overallSalesReturnCorrectionTaxVat120',
        'overallSalesReturnCorrectionTaxVat22',
        'overallSalesReturnCorrectionTaxVat122',
        'overallPurchasesCount',
        'overallPurchasesSum',
        'overallPurchasesPaymentsSum',
        'overallPurchasesPaymentsCash',
        'overallPurchasesPaymentsElectronically',
        'overallPurchasesPaymentsPrepaid',
        'overallPurchasesPaymentsCredit',
        'overallPurchasesPaymentsBarter',
        'overallPurchasesDiscountCount',
        'overallPurchasesDiscountSum',
        'overallPurchasesAddingCount',
        'overallPurchasesAddingSum',
        'overallPurchasesTaxVat0',
        'overallPurchasesTaxVatNo',
        'overallPurchasesTaxVat5',
        'overallPurchasesTaxVat105',
        'overallPurchasesTaxVat7',
        'overallPurchasesTaxVat107',
        'overallPurchasesTaxVat10',
        'overallPurchasesTaxVat110',
        'overallPurchasesTaxVat20',
        'overallPurchasesTaxVat120',
        'overallPurchasesTaxVat22',
        'overallPurchasesTaxVat122',
        'overallPurchasesReturnCount',
        'overallPurchasesReturnSum',
        'overallPurchasesReturnPaymentsSum',
        'overallPurchasesReturnPaymentsCash',
        'overallPurchasesReturnPaymentsElectronically',
        'overallPurchasesReturnPaymentsPrepaid',
        'overallPurchasesReturnPaymentsCredit',
        'overallPurchasesReturnPaymentsBarter',
        'overallPurchasesReturnDiscountCount',
        'overallPurchasesReturnDiscountSum',
        'overallPurchasesReturnAddingCount',
        'overallPurchasesReturnAddingSum',
        'overallPurchasesReturnTaxVat0',
        'overallPurchasesReturnTaxVatNo',
        'overallPurchasesReturnTaxVat5',
        'overallPurchasesReturnTaxVat105',
        'overallPurchasesReturnTaxVat7',
        'overallPurchasesReturnTaxVat107',
        'overallPurchasesReturnTaxVat10',
        'overallPurchasesReturnTaxVat110',
        'overallPurchasesReturnTaxVat20',
        'overallPurchasesReturnTaxVat120',
        'overallPurchasesReturnTaxVat22',
        'overallPurchasesReturnTaxVat122',
        'overallPurchasesCorrectionCount',
        'overallPurchasesCorrectionSum',
        'overallPurchasesCorrectionPaymentsSum',
        'overallPurchasesCorrectionPaymentsCash',
        'overallPurchasesCorrectionPaymentsElectronically',
        'overallPurchasesCorrectionPaymentsPrepaid',
        'overallPurchasesCorrectionPaymentsCredit',
        'overallPurchasesCorrectionPaymentsBarter',
        'overallPurchasesCorrectionDiscountCount',
        'overallPurchasesCorrectionDiscountSum',
        'overallPurchasesCorrectionAddingCount',
        'overallPurchasesCorrectionAddingSum',
        'overallPurchasesCorrectionTaxVat0',
        'overallPurchasesCorrectionTaxVatNo',
        'overallPurchasesCorrectionTaxVat5',
        'overallPurchasesCorrectionTaxVat105',
        'overallPurchasesCorrectionTaxVat7',
        'overallPurchasesCorrectionTaxVat107',
        'overallPurchasesCorrectionTaxVat10',
        'overallPurchasesCorrectionTaxVat110',
        'overallPurchasesCorrectionTaxVat20',
        'overallPurchasesCorrectionTaxVat120',
        'overallPurchasesCorrectionTaxVat22',
        'overallPurchasesCorrectionTaxVat122',
        'overallPurchasesReturnCorrectionCount',
        'overallPurchasesReturnCorrectionSum',
        'overallPurchasesReturnCorrectionPaymentsSum',
        'overallPurchasesReturnCorrectionPaymentsCash',
        'overallPurchasesReturnCorrectionPaymentsElectronically',
        'overallPurchasesReturnCorrectionPaymentsPrepaid',
        'overallPurchasesReturnCorrectionPaymentsCredit',
        'overallPurchasesReturnCorrectionPaymentsBarter',
        'overallPurchasesReturnCorrectionDiscountCount',
        'overallPurchasesReturnCorrectionDiscountSum',
        'overallPurchasesReturnCorrectionAddingCount',
        'overallPurchasesReturnCorrectionAddingSum',
        'overallPurchasesReturnCorrectionTaxVat0',
        'overallPurchasesReturnCorrectionTaxVatNo',
        'overallPurchasesReturnCorrectionTaxVat5',
        'overallPurchasesReturnCorrectionTaxVat105',
        'overallPurchasesReturnCorrectionTaxVat7',
        'overallPurchasesReturnCorrectionTaxVat107',
        'overallPurchasesReturnCorrectionTaxVat10',
        'overallPurchasesReturnCorrectionTaxVat110',
        'overallPurchasesReturnCorrectionTaxVat20',
        'overallPurchasesReturnCorrectionTaxVat120',
        'overallPurchasesReturnCorrectionTaxVat22',
        'overallPurchasesReturnCorrectionTaxVat122',
        'checkSum',
        'checkChange',
        'checkCashSum',
        'checkDrawerNumber',
        'checkIsTrustedInFn',
        'checkIsFiscal',
        'checkIsOperationOnline',
        'checkIsElectronically',
        'checkIsProcessed',
        'checkIsReplaceTax',
        'checkClientContact',
        'checkTaxType',
        'checkTimeZone',
        'checkAdditionalAttribute',
        'checkShiftNumber',
        'checkDocNumber',
        'checkDocNumberInShift',
        'checkFiscalSign',
        'checkFn',
        'checkFiscalDate',
        'checkCashierName',
        'checkCashierVatin',
        'checkSaleAddress',
        'checkSaleLocation',
        'checkFfdVersion',
        'checkTlv',
        'checkTaskType',
        'checkDocId',
        'checkDate',
        'checkTerminalId',
        'checkDeviceName',
        'checkPoolId',
        'checkResultCode',
        'checkResultDescription',
        'checkServerVersion',
        'checkAnullatesCount',
        'correctionDataType',
        'correctionDataDescription',
        'correctionDataDate',
        'correctionDataNumber',
        'organizationInfo',
        'organizationVatin',
        'ofdName',
        'ofdVatin',
        'ofdHost',
        'ofdPort',
        'customerDetailInfo',
        'customerDetailInn',
        'customerDetailEmail',
        'customerDetailPhone',
        'customerDetailDateOfBirth',
        'customerDetailCitizenship',
        'customerDetailDocumentTypeCode',
        'customerDetailDocumentData',
        'customerDetailAddress',
        'qrDataDate',
        'qrDataAmount',
        'qrDataFn',
        'qrDataFd',
        'qrDataFp',
        'qrDataN',
        'paymentsCash',
        'paymentsElectronic',
        'paymentsPrePaid',
        'paymentsCredit',
        'paymentsBarter',
        'checkItemsCount',
        'checkItems',
        'operationDocId',
        'operationTaskType',
        'operationDate',
        'operationDeviceName',
        'operationIsProcessed',
        'operationResultCode',
        'operationResultDescription',
        'operationServerVersion',
        'operationBaseDocId',
        'operationRequestId',
        'operationTerminalId',
        'operationPoolId',
        'operationClientVersion',
        'operationSenderAppName',
        'operationSenderAppVersion',
        'operationDeviceModel',
        'operationDeviceSerialNumber',
        'operationDeviceFirmwareVersion',
        'taskStatusDocId',
        'taskStatusDeviceName',
        'taskStatusSentToPrint',
        'taskStatusNumberInQueue',
        'taskStatusQueueSize',
        'taskStatusShiftNumber',
        'taskStatusDocNumber',
        'taskStatusTaskType',
        'taskStatusFiscalSign',
        'taskStatusResultCode',
        'taskStatusResultDescription',
        'taskStatusDate',
        'queueTaskDocId',
        'queueTaskDeviceName',
        'queueTaskDocState',
        'queueTaskQueueState',
        'queueTaskNumberInQueue',
        'queueTaskPrintStatusDescription',
        'queueTaskFiscalSign',
        'queueTaskResultCode',
        'queueTaskResultDescription',
        'queueTaskDate',
        'markingProcessingGuid',
        'markingProcessingResult',
        'markingProcessingResultCode',
        'markingProcessingStatusInfo',
        'markingProcessingHandleCode',
        'markingProcessingRequestStatus',
        'fiscalizationResultOperationType',
        'fiscalizationResultCompanyName',
        'fiscalizationResultVatin',
        'fiscalizationResultTaxationSystems',
        'fiscalizationResultFfdVersionKkt',
        'fiscalizationResultFfdVersionFn',
        'markingCheckIsmConnected',
        'markingCheckFormatChecking',
        'markingCheckChecking',
        'markingCheckCheckingResult',
        'markingCheckBarcode',
        'markingResultCode',
        'markingResultDescription',
        'markingCodesInfo',
        'markingCodesCount',
        'markingReqId',
        'markingReqTimestamp',
        'markingIsCheckedOffline',
        'markingStatus',
        'markingRequiresDownload',
        'markingVersion',
        'markingServiceUrl',
        'markingOperationMode',
        'markingName',
        'markingInst',
        'markingInn',
        'markingDbVersion',
        'markingLastUpdate',
        'markingLastSync',
        'markingLastUpdateDate',
        'markingLastSyncDate',
        'markingReplicationStatus',
        'markingLocalCheckResults',
        'shiftStatusShiftNumber',
        'shiftStatusCheckNumber',
        'shiftStatusShiftState',
        'shiftStatusBacklogDocumentsCounter',
        'shiftStatusBacklogDocumentFirstNumber',
        'shiftStatusBacklogDocumentFirstDateTime',
        'printTemplateName',
        'printTemplateType',
        'printTemplateLineCount',
        'checkTemplateName',
        'checkTemplatePaymentType',
        'checkTemplateTaxVariant',
        'checkTemplateTimeZone',
        'checkTemplateOperationOnline',
        'checkTemplateIsReplaceTax',
        'checkTemplateElectronically',
        'checkTemplateIsFiscal',
        'checkTemplateTrustedInFn',
        'checkTemplateSum',
        'checkTemplateChange',
        'checkTemplateMtNumber',
        'checkTemplatePrintError',
        'checkTemplateAdditionalAttribute',
        'checkTemplatePaymentsCash',
        'checkTemplatePaymentsElectronic',
        'checkTemplatePaymentsPrePaid',
        'checkTemplatePaymentsCredit',
        'checkTemplatePaymentsBarter',
        'checkTemplateCustomerInfo',
        'checkTemplateCustomerInn',
        'checkTemplateCustomerEmail',
        'checkTemplateCustomerPhone',
        'checkTemplateCustomerDateOfBirth',
        'checkTemplateCustomerCitizenship',
        'checkTemplateCustomerDocumentTypeCode',
        'checkTemplateCustomerDocumentData',
        'checkTemplateCustomerAddress',
        'checkTemplateCorrectionType',
        'checkTemplateCorrectionDescription',
        'checkTemplateCorrectionDate',
        'checkTemplateCorrectionNumber',
        'checkTemplateItems',
    ];

    public function __isset(string $name): bool
    {
        return in_array($name, self::FLATTEN_NAMES, true)
            || in_array($name, ['slips', 'cashIns', 'corrections105', 'corrections120', 'templateLines', 'templateNames'], true);
    }

    public function __get(string $name): mixed
    {
        return match ($name) {
            'slips', 'cashIns', 'corrections105', 'corrections120' => $this->checks,
            'templateLines' => $this->resolveTemplateLines(),
            'templateNames' => $this->templates,
            'backlogDocumentsCounter' => $this->backlog->documentsCounter ?? 0,
            'backlogDocumentFirstNumber' => $this->backlog->documentFirstNumber ?? 0,
            'backlogDocumentFirstDateTime' => $this->backlog?->documentFirstDateTime,
            'ofdStatusIsCompleted' => $this->check?->ofdStatus->isCompleted ?? false,
            'ofdStatusIsConnectedOFD' => $this->check?->ofdStatus->isConnectedOFD ?? false,
            'ofdStatusIsExistDocsToSend' => $this->check?->ofdStatus->isExistDocsToSend ?? false,
            'ofdStatusDocumentsCount' => $this->check?->ofdStatus->documentsCount ?? 0,
            'ofdStatusFirstDocumentNumber' => $this->check?->ofdStatus->firstDocumentNumber ?? 0,
            'ofdStatusFirstDocumentDate' => $this->check?->ofdStatus?->firstDocumentDate,
            'ofdStatusIsOfdMessageRead' => $this->check?->ofdStatus->ofdMessageRead ?? false,
            'deviceNames' => array_map(static fn ($d) => $d->deviceName ?? '', $this->devices),
            'deviceDrivers' => array_map(static fn ($d) => $d->driver, $this->devices),
            'devicePools' => array_map(static fn ($d) => $d->pool ?? '', $this->devices),
            'deviceStatusDescriptions' => array_map(static fn ($d) => $d->deviceStatusDescription ?? '', $this->devices),
            'statusIsFnPresent' => $this->status->isFnPresent ?? false,
            'statusIsFnError' => $this->status->isFnError ?? false,
            'statusIsIsmDisconnected' => $this->status->isIsmDisconnected ?? false,
            'statusIsOfdDisconnected' => $this->status->isOfdDisconnected ?? false,
            'statusIsFiscal' => $this->status->isFiscal ?? false,
            'statusIsShiftOpened' => $this->status->isShiftOpened ?? false,
            'statusIsShiftExpired' => $this->status->isShiftExpired ?? false,
            'statusIsDrawerOpened' => $this->status->isDrawerOpened ?? false,
            'statusIsCheckPaperPresent' => $this->status->isCheckPaperPresent ?? false,
            'statusIsCoverOpened' => $this->status->isCoverOpened ?? false,
            'statusIsBatteryLow' => $this->status->isBatteryLow ?? false,
            'statusIsOpenDocument' => $this->status->isOpenDocument ?? false,
            'statusShiftNumber' => $this->status->shiftNumber ?? 0,
            'statusDocNumber' => $this->status->docNumber ?? 0,
            'statusLineLength' => $this->status->lineLength ?? 0,
            'statusComputerTime' => $this->status?->computerTime,
            'statusDeviceTime' => $this->status?->deviceTime,
            'statusDocNumberInShift' => $this->status->docNumberInShift ?? 0,
            'statusCashSum' => $this->status->cashSum ?? 0,
            'statusTotalSum' => $this->status->totalSum ?? 0,
            'statusOpenShiftTime' => $this->status?->openShiftTime,
            'statusIsControlPaperPresent' => $this->status->isControlPaperPresent ?? false,
            'statusIsWaitContinuePrint' => $this->status->isWaitContinuePrint ?? false,
            'statusIsBusy' => $this->status->isBusy ?? false,
            'statusTaskId' => $this->status?->taskId,
            'statusError' => $this->status->error ?? 0,
            'statusErrorCode' => $this->status->errorCode ?? 0,
            'statusErrorCodeDescription' => $this->status?->errorCodeDescription,
            'statusDriverMode' => $this->status->driverMode ?? 0,
            'statusDriverModeDescription' => $this->status?->driverModeDescription,
            'statusDriverAdvancedMode' => $this->status->driverAdvancedMode ?? 0,
            'statusDriverAdvancedModeDescription' => $this->status?->driverAdvancedModeDescription,
            'licenseStatus' => $this->status->licenseStatus ?? 0,
            'licenseUpdated' => $this->status?->licenseUpdated,
            'licenseCode' => $this->status?->license->code ?? 0,
            'licenseIsEndUser' => $this->status?->license->isEndUser ?? false,
            'licenseIsActivated' => $this->status?->license->isActivated ?? false,
            'licenseIsBlocked' => $this->status?->license->isBlocked ?? false,
            'licenseBlockDate' => $this->status?->license?->blockDate,
            'licenseDate' => $this->status?->license?->date,
            'licenseExpired' => $this->status?->license?->expired,
            'licenseUpdateExpired' => $this->status?->license?->updateExpired,
            'licenseLimitInstalls' => $this->status?->license->limitInstalls ?? 0,
            'licenseNeedObjectActivation' => $this->status?->license->needObjectActivation ?? false,
            'licenseLimitObjects' => $this->status?->license->limitObjects ?? 0,
            'ismAddress' => $this->status?->ism?->address,
            'ismPort' => $this->status?->ism->port ?? 0,
            'ismBacklogDocumentsCounter' => $this->status?->ism?->backlog->documentsCounter ?? 0,
            'ismBacklogDocumentFirstNumber' => $this->status?->ism?->backlog->documentFirstNumber ?? 0,
            'ismBacklogDocumentFirstDateTime' => $this->status?->ism?->backlog?->documentFirstDateTime,
            'ismLastSuccessConnectionDateTime' => $this->status?->ism?->errors?->lastSuccessConnectionDateTime,
            'ismErrorFnCommandCode' => $this->status?->ism?->errors->fnCommandCode ?? 0,
            'ismErrorDocumentNumber' => $this->status?->ism?->errors->documentNumber ?? 0,
            'ismErrorFnCode' => $this->status?->ism?->errors?->fn->code ?? 0,
            'ismErrorFnDescription' => $this->status?->ism?->errors?->fn?->description,
            'ismErrorNetworkCode' => $this->status?->ism?->errors?->network->code ?? 0,
            'ismErrorNetworkDescription' => $this->status?->ism?->errors?->network?->description,
            'ismErrorIsmCode' => $this->status?->ism?->errors?->ism->code ?? 0,
            'ismErrorIsmDescription' => $this->status?->ism?->errors?->ism?->description,
            'fnModesIsPrinterAutomatic' => $this->kkt?->fn?->modes->printerAutomatic ?? false,
            'fnModesIsOfflineMode' => $this->kkt?->fn?->modes->offlineMode ?? false,
            'fnModesIsServiceSign' => $this->kkt?->fn?->modes->serviceSign ?? false,
            'fnModesIsBsoSign' => $this->kkt?->fn?->modes->bsoSign ?? false,
            'fnModesIsCalcOnlineSign' => $this->kkt?->fn?->modes->calcOnlineSign ?? false,
            'fnModesIsDataEncryption' => $this->kkt?->fn?->modes->dataEncryption ?? false,
            'fnModesIsSaleExcisableGoods' => $this->kkt?->fn?->modes->saleExcisableGoods ?? false,
            'fnModesIsSignOfGambling' => $this->kkt?->fn?->modes->signOfGambling ?? false,
            'fnModesIsSignOfLottery' => $this->kkt?->fn?->modes->signOfLottery ?? false,
            'fnModesIsPawnshop' => $this->kkt?->fn?->modes->pawnshop ?? false,
            'fnModesIsAssurance' => $this->kkt?->fn?->modes->assurance ?? false,
            'fnModesIsMarking' => $this->kkt?->fn?->modes->marking ?? false,
            'fnModesIsVendingMachine' => $this->kkt?->fn?->modes->vendingMachine ?? false,
            'fnModesIsCateringServices' => $this->kkt?->fn?->modes->cateringServices ?? false,
            'fnModesIsWholesaleTrade' => $this->kkt?->fn?->modes->wholesaleTrade ?? false,
            'fnModesIsAutomaticMode' => $this->kkt?->fn?->modes->automaticMode ?? false,
            'fnWarningsIsCriticalError' => $this->kkt?->fn?->warnings->criticalError ?? false,
            'fnWarningsIsMemoryOverflow' => $this->kkt?->fn?->warnings->memoryOverflow ?? false,
            'fnWarningsIsNeedReplacement' => $this->kkt?->fn?->warnings->needReplacement ?? false,
            'fnWarningsIsOfdTimeout' => $this->kkt?->fn?->warnings->ofdTimeout ?? false,
            'fnWarningsIsResourceExhausted' => $this->kkt?->fn?->warnings->resourceExhausted ?? false,
            'deviceModelName' => $this->kkt?->device?->modelName,
            'deviceLicenses' => $this->kkt?->device->kktLicenses ?? [],
            'driverType' => $this->kkt?->driver?->type,
            'driverVersion' => $this->kkt?->driver?->version,
            'driverVendor' => $this->kkt?->driver?->vendor,
            'fnVersion' => $this->kkt?->fn?->version,
            'fnExecution' => $this->kkt?->fn?->execution,
            'fnLivePhase' => $this->kkt?->fn?->livePhase,
            'fnSaleAddress' => $this->kkt?->fn?->saleAddress,
            'fnSaleLocation' => $this->kkt?->fn?->saleLocation,
            'fnTaxVariant' => $this->kkt?->fn->taxVariant ?? 0,
            'fnSignOfAgent' => $this->kkt?->fn->signOfAgent ?? 0,
            'fnAutomaticNumber' => $this->kkt?->fn?->automaticNumber,
            'fnSenderEmail' => $this->kkt?->fn?->senderEmail,
            'fnContainsKeysUpdaterServerUri' => $this->kkt?->fn->fnContainsKeysUpdaterServerUri ?? false,
            'fnFiscalizationsCount' => $this->kkt?->fn->fiscalizationsCount ?? 0,
            'fnFiscalizationsFree' => $this->kkt?->fn->fiscalizationsFree ?? 0,
            'fnFiscalizationDateTime' => $this->kkt?->fn?->fiscalizationDateTime,
            'fnFiscalizationDocumentNumber' => $this->kkt?->fn?->fiscalizationDocumentNumber,
            'fnReasonCode' => $this->kkt?->fn->reasonCode ?? 0,
            'shiftTotalIsCountersReaded' => $this->shiftTotals->isCountersReaded ?? false,
            'shiftTotalShiftNumber' => $this->shiftTotals->shiftNumber ?? 0,
            'shiftTotalCashDrawerSum' => $this->shiftTotals?->cashDrawer->sum ?? 0,
            'shiftTotalCashDrawerCount' => $this->shiftTotals?->cashDrawer->count ?? 0,
            'shiftTotalIncomeSum' => $this->shiftTotals?->shiftIncome->sum ?? 0,
            'shiftTotalIncomeCount' => $this->shiftTotals?->shiftIncome->count ?? 0,
            'shiftTotalOutcomeSum' => $this->shiftTotals?->shiftOutcome->sum ?? 0,
            'shiftTotalOutcomeCount' => $this->shiftTotals?->shiftOutcome->count ?? 0,
            'shiftTotalCorrectionSum' => $this->shiftTotals?->counters->sumCorrection ?? 0,
            'shiftTotalCorrectionsNumber' => $this->shiftTotals?->counters->numberCorrections ?? 0,
            'shiftTotalSalesCount' => $this->shiftTotals->counters?->sales->count ?? 0,
            'shiftTotalSalesSum' => $this->shiftTotals?->counters?->sales->sum ?? 0,
            'shiftTotalSalesPaymentsSum' => $this->shiftTotals?->counters?->sales?->payments->sum ?? 0,
            'shiftTotalSalesPaymentsCash' => $this->shiftTotals?->counters?->sales?->payments->cash ?? 0,
            'shiftTotalSalesPaymentsElectronically' => $this->shiftTotals?->counters?->sales?->payments->electronically ?? 0,
            'shiftTotalSalesPaymentsPrepaid' => $this->shiftTotals?->counters?->sales?->payments->prepaid ?? 0,
            'shiftTotalSalesPaymentsCredit' => $this->shiftTotals?->counters?->sales?->payments->credit ?? 0,
            'shiftTotalSalesPaymentsBarter' => $this->shiftTotals?->counters?->sales?->payments->barter ?? 0,
            'shiftTotalSalesDiscountCount' => $this->shiftTotals->counters?->sales?->discount->count ?? 0,
            'shiftTotalSalesDiscountSum' => $this->shiftTotals?->counters?->sales?->discount->sum ?? 0,
            'shiftTotalSalesAddingCount' => $this->shiftTotals->counters?->sales?->adding->count ?? 0,
            'shiftTotalSalesAddingSum' => $this->shiftTotals?->counters?->sales?->adding->sum ?? 0,
            'shiftTotalSalesTaxVat0' => $this->counterTax($this->shiftTotals?->counters?->sales, 'TaxVat_0'),
            'shiftTotalSalesTaxVatNo' => $this->counterTax($this->shiftTotals?->counters?->sales, 'TaxVat_NO'),
            'shiftTotalSalesTaxVat5' => $this->counterTax($this->shiftTotals?->counters?->sales, 'TaxVat_5'),
            'shiftTotalSalesTaxVat105' => $this->counterTax($this->shiftTotals?->counters?->sales, 'TaxVat_105'),
            'shiftTotalSalesTaxVat7' => $this->counterTax($this->shiftTotals?->counters?->sales, 'TaxVat_7'),
            'shiftTotalSalesTaxVat107' => $this->counterTax($this->shiftTotals?->counters?->sales, 'TaxVat_107'),
            'shiftTotalSalesTaxVat10' => $this->counterTax($this->shiftTotals?->counters?->sales, 'TaxVat_10'),
            'shiftTotalSalesTaxVat110' => $this->counterTax($this->shiftTotals?->counters?->sales, 'TaxVat_110'),
            'shiftTotalSalesTaxVat20' => $this->counterTax($this->shiftTotals?->counters?->sales, 'TaxVat_20'),
            'shiftTotalSalesTaxVat120' => $this->counterTax($this->shiftTotals?->counters?->sales, 'TaxVat_120'),
            'shiftTotalSalesTaxVat22' => $this->counterTax($this->shiftTotals?->counters?->sales, 'TaxVat_22'),
            'shiftTotalSalesTaxVat122' => $this->counterTax($this->shiftTotals?->counters?->sales, 'TaxVat_122'),
            'shiftTotalSalesReturnCount' => $this->shiftTotals->counters?->salesReturn->count ?? 0,
            'shiftTotalSalesReturnSum' => $this->shiftTotals?->counters?->salesReturn->sum ?? 0,
            'shiftTotalSalesReturnPaymentsSum' => $this->shiftTotals?->counters?->salesReturn?->payments->sum ?? 0,
            'shiftTotalSalesReturnPaymentsCash' => $this->shiftTotals?->counters?->salesReturn?->payments->cash ?? 0,
            'shiftTotalSalesReturnPaymentsElectronically' => $this->shiftTotals?->counters?->salesReturn?->payments->electronically ?? 0,
            'shiftTotalSalesReturnPaymentsPrepaid' => $this->shiftTotals?->counters?->salesReturn?->payments->prepaid ?? 0,
            'shiftTotalSalesReturnPaymentsCredit' => $this->shiftTotals?->counters?->salesReturn?->payments->credit ?? 0,
            'shiftTotalSalesReturnPaymentsBarter' => $this->shiftTotals?->counters?->salesReturn?->payments->barter ?? 0,
            'shiftTotalSalesReturnDiscountCount' => $this->shiftTotals->counters?->salesReturn?->discount->count ?? 0,
            'shiftTotalSalesReturnDiscountSum' => $this->shiftTotals?->counters?->salesReturn?->discount->sum ?? 0,
            'shiftTotalSalesReturnAddingCount' => $this->shiftTotals->counters?->salesReturn?->adding->count ?? 0,
            'shiftTotalSalesReturnAddingSum' => $this->shiftTotals?->counters?->salesReturn?->adding->sum ?? 0,
            'shiftTotalSalesReturnTaxVat0' => $this->counterTax($this->shiftTotals?->counters?->salesReturn, 'TaxVat_0'),
            'shiftTotalSalesReturnTaxVatNo' => $this->counterTax($this->shiftTotals?->counters?->salesReturn, 'TaxVat_NO'),
            'shiftTotalSalesReturnTaxVat5' => $this->counterTax($this->shiftTotals?->counters?->salesReturn, 'TaxVat_5'),
            'shiftTotalSalesReturnTaxVat105' => $this->counterTax($this->shiftTotals?->counters?->salesReturn, 'TaxVat_105'),
            'shiftTotalSalesReturnTaxVat7' => $this->counterTax($this->shiftTotals?->counters?->salesReturn, 'TaxVat_7'),
            'shiftTotalSalesReturnTaxVat107' => $this->counterTax($this->shiftTotals?->counters?->salesReturn, 'TaxVat_107'),
            'shiftTotalSalesReturnTaxVat10' => $this->counterTax($this->shiftTotals?->counters?->salesReturn, 'TaxVat_10'),
            'shiftTotalSalesReturnTaxVat110' => $this->counterTax($this->shiftTotals?->counters?->salesReturn, 'TaxVat_110'),
            'shiftTotalSalesReturnTaxVat20' => $this->counterTax($this->shiftTotals?->counters?->salesReturn, 'TaxVat_20'),
            'shiftTotalSalesReturnTaxVat120' => $this->counterTax($this->shiftTotals?->counters?->salesReturn, 'TaxVat_120'),
            'shiftTotalSalesReturnTaxVat22' => $this->counterTax($this->shiftTotals?->counters?->salesReturn, 'TaxVat_22'),
            'shiftTotalSalesReturnTaxVat122' => $this->counterTax($this->shiftTotals?->counters?->salesReturn, 'TaxVat_122'),
            'shiftTotalSalesCorrectionCount' => $this->shiftTotals->counters?->salesCorrection->count ?? 0,
            'shiftTotalSalesCorrectionSum' => $this->shiftTotals?->counters?->salesCorrection->sum ?? 0,
            'shiftTotalSalesCorrectionPaymentsSum' => $this->shiftTotals?->counters?->salesCorrection?->payments->sum ?? 0,
            'shiftTotalSalesCorrectionPaymentsCash' => $this->shiftTotals?->counters?->salesCorrection?->payments->cash ?? 0,
            'shiftTotalSalesCorrectionPaymentsElectronically' => $this->shiftTotals?->counters?->salesCorrection?->payments->electronically ?? 0,
            'shiftTotalSalesCorrectionPaymentsPrepaid' => $this->shiftTotals?->counters?->salesCorrection?->payments->prepaid ?? 0,
            'shiftTotalSalesCorrectionPaymentsCredit' => $this->shiftTotals?->counters?->salesCorrection?->payments->credit ?? 0,
            'shiftTotalSalesCorrectionPaymentsBarter' => $this->shiftTotals?->counters?->salesCorrection?->payments->barter ?? 0,
            'shiftTotalSalesCorrectionDiscountCount' => $this->shiftTotals->counters?->salesCorrection?->discount->count ?? 0,
            'shiftTotalSalesCorrectionDiscountSum' => $this->shiftTotals?->counters?->salesCorrection?->discount->sum ?? 0,
            'shiftTotalSalesCorrectionAddingCount' => $this->shiftTotals->counters?->salesCorrection?->adding->count ?? 0,
            'shiftTotalSalesCorrectionAddingSum' => $this->shiftTotals?->counters?->salesCorrection?->adding->sum ?? 0,
            'shiftTotalSalesCorrectionTaxVat0' => $this->counterTax($this->shiftTotals?->counters?->salesCorrection, 'TaxVat_0'),
            'shiftTotalSalesCorrectionTaxVatNo' => $this->counterTax($this->shiftTotals?->counters?->salesCorrection, 'TaxVat_NO'),
            'shiftTotalSalesCorrectionTaxVat5' => $this->counterTax($this->shiftTotals?->counters?->salesCorrection, 'TaxVat_5'),
            'shiftTotalSalesCorrectionTaxVat105' => $this->counterTax($this->shiftTotals?->counters?->salesCorrection, 'TaxVat_105'),
            'shiftTotalSalesCorrectionTaxVat7' => $this->counterTax($this->shiftTotals?->counters?->salesCorrection, 'TaxVat_7'),
            'shiftTotalSalesCorrectionTaxVat107' => $this->counterTax($this->shiftTotals?->counters?->salesCorrection, 'TaxVat_107'),
            'shiftTotalSalesCorrectionTaxVat10' => $this->counterTax($this->shiftTotals?->counters?->salesCorrection, 'TaxVat_10'),
            'shiftTotalSalesCorrectionTaxVat110' => $this->counterTax($this->shiftTotals?->counters?->salesCorrection, 'TaxVat_110'),
            'shiftTotalSalesCorrectionTaxVat20' => $this->counterTax($this->shiftTotals?->counters?->salesCorrection, 'TaxVat_20'),
            'shiftTotalSalesCorrectionTaxVat120' => $this->counterTax($this->shiftTotals?->counters?->salesCorrection, 'TaxVat_120'),
            'shiftTotalSalesCorrectionTaxVat22' => $this->counterTax($this->shiftTotals?->counters?->salesCorrection, 'TaxVat_22'),
            'shiftTotalSalesCorrectionTaxVat122' => $this->counterTax($this->shiftTotals?->counters?->salesCorrection, 'TaxVat_122'),
            'shiftTotalSalesReturnCorrectionCount' => $this->shiftTotals->counters?->salesReturnCorrection->count ?? 0,
            'shiftTotalSalesReturnCorrectionSum' => $this->shiftTotals?->counters?->salesReturnCorrection->sum ?? 0,
            'shiftTotalSalesReturnCorrectionPaymentsSum' => $this->shiftTotals?->counters?->salesReturnCorrection?->payments->sum ?? 0,
            'shiftTotalSalesReturnCorrectionPaymentsCash' => $this->shiftTotals?->counters?->salesReturnCorrection?->payments->cash ?? 0,
            'shiftTotalSalesReturnCorrectionPaymentsElectronically' => $this->shiftTotals?->counters?->salesReturnCorrection?->payments->electronically ?? 0,
            'shiftTotalSalesReturnCorrectionPaymentsPrepaid' => $this->shiftTotals?->counters?->salesReturnCorrection?->payments->prepaid ?? 0,
            'shiftTotalSalesReturnCorrectionPaymentsCredit' => $this->shiftTotals?->counters?->salesReturnCorrection?->payments->credit ?? 0,
            'shiftTotalSalesReturnCorrectionPaymentsBarter' => $this->shiftTotals?->counters?->salesReturnCorrection?->payments->barter ?? 0,
            'shiftTotalSalesReturnCorrectionDiscountCount' => $this->shiftTotals->counters?->salesReturnCorrection?->discount->count ?? 0,
            'shiftTotalSalesReturnCorrectionDiscountSum' => $this->shiftTotals?->counters?->salesReturnCorrection?->discount->sum ?? 0,
            'shiftTotalSalesReturnCorrectionAddingCount' => $this->shiftTotals->counters?->salesReturnCorrection?->adding->count ?? 0,
            'shiftTotalSalesReturnCorrectionAddingSum' => $this->shiftTotals?->counters?->salesReturnCorrection?->adding->sum ?? 0,
            'shiftTotalSalesReturnCorrectionTaxVat0' => $this->counterTax($this->shiftTotals?->counters?->salesReturnCorrection, 'TaxVat_0'),
            'shiftTotalSalesReturnCorrectionTaxVatNo' => $this->counterTax($this->shiftTotals?->counters?->salesReturnCorrection, 'TaxVat_NO'),
            'shiftTotalSalesReturnCorrectionTaxVat5' => $this->counterTax($this->shiftTotals?->counters?->salesReturnCorrection, 'TaxVat_5'),
            'shiftTotalSalesReturnCorrectionTaxVat105' => $this->counterTax($this->shiftTotals?->counters?->salesReturnCorrection, 'TaxVat_105'),
            'shiftTotalSalesReturnCorrectionTaxVat7' => $this->counterTax($this->shiftTotals?->counters?->salesReturnCorrection, 'TaxVat_7'),
            'shiftTotalSalesReturnCorrectionTaxVat107' => $this->counterTax($this->shiftTotals?->counters?->salesReturnCorrection, 'TaxVat_107'),
            'shiftTotalSalesReturnCorrectionTaxVat10' => $this->counterTax($this->shiftTotals?->counters?->salesReturnCorrection, 'TaxVat_10'),
            'shiftTotalSalesReturnCorrectionTaxVat110' => $this->counterTax($this->shiftTotals?->counters?->salesReturnCorrection, 'TaxVat_110'),
            'shiftTotalSalesReturnCorrectionTaxVat20' => $this->counterTax($this->shiftTotals?->counters?->salesReturnCorrection, 'TaxVat_20'),
            'shiftTotalSalesReturnCorrectionTaxVat120' => $this->counterTax($this->shiftTotals?->counters?->salesReturnCorrection, 'TaxVat_120'),
            'shiftTotalSalesReturnCorrectionTaxVat22' => $this->counterTax($this->shiftTotals?->counters?->salesReturnCorrection, 'TaxVat_22'),
            'shiftTotalSalesReturnCorrectionTaxVat122' => $this->counterTax($this->shiftTotals?->counters?->salesReturnCorrection, 'TaxVat_122'),
            'shiftTotalPurchasesCount' => $this->shiftTotals->counters?->purchases->count ?? 0,
            'shiftTotalPurchasesSum' => $this->shiftTotals?->counters?->purchases->sum ?? 0,
            'shiftTotalPurchasesPaymentsSum' => $this->shiftTotals?->counters?->purchases?->payments->sum ?? 0,
            'shiftTotalPurchasesPaymentsCash' => $this->shiftTotals?->counters?->purchases?->payments->cash ?? 0,
            'shiftTotalPurchasesPaymentsElectronically' => $this->shiftTotals?->counters?->purchases?->payments->electronically ?? 0,
            'shiftTotalPurchasesPaymentsPrepaid' => $this->shiftTotals?->counters?->purchases?->payments->prepaid ?? 0,
            'shiftTotalPurchasesPaymentsCredit' => $this->shiftTotals?->counters?->purchases?->payments->credit ?? 0,
            'shiftTotalPurchasesPaymentsBarter' => $this->shiftTotals?->counters?->purchases?->payments->barter ?? 0,
            'shiftTotalPurchasesDiscountCount' => $this->shiftTotals->counters?->purchases?->discount->count ?? 0,
            'shiftTotalPurchasesDiscountSum' => $this->shiftTotals?->counters?->purchases?->discount->sum ?? 0,
            'shiftTotalPurchasesAddingCount' => $this->shiftTotals->counters?->purchases?->adding->count ?? 0,
            'shiftTotalPurchasesAddingSum' => $this->shiftTotals?->counters?->purchases?->adding->sum ?? 0,
            'shiftTotalPurchasesTaxVat0' => $this->counterTax($this->shiftTotals?->counters?->purchases, 'TaxVat_0'),
            'shiftTotalPurchasesTaxVatNo' => $this->counterTax($this->shiftTotals?->counters?->purchases, 'TaxVat_NO'),
            'shiftTotalPurchasesTaxVat5' => $this->counterTax($this->shiftTotals?->counters?->purchases, 'TaxVat_5'),
            'shiftTotalPurchasesTaxVat105' => $this->counterTax($this->shiftTotals?->counters?->purchases, 'TaxVat_105'),
            'shiftTotalPurchasesTaxVat7' => $this->counterTax($this->shiftTotals?->counters?->purchases, 'TaxVat_7'),
            'shiftTotalPurchasesTaxVat107' => $this->counterTax($this->shiftTotals?->counters?->purchases, 'TaxVat_107'),
            'shiftTotalPurchasesTaxVat10' => $this->counterTax($this->shiftTotals?->counters?->purchases, 'TaxVat_10'),
            'shiftTotalPurchasesTaxVat110' => $this->counterTax($this->shiftTotals?->counters?->purchases, 'TaxVat_110'),
            'shiftTotalPurchasesTaxVat20' => $this->counterTax($this->shiftTotals?->counters?->purchases, 'TaxVat_20'),
            'shiftTotalPurchasesTaxVat120' => $this->counterTax($this->shiftTotals?->counters?->purchases, 'TaxVat_120'),
            'shiftTotalPurchasesTaxVat22' => $this->counterTax($this->shiftTotals?->counters?->purchases, 'TaxVat_22'),
            'shiftTotalPurchasesTaxVat122' => $this->counterTax($this->shiftTotals?->counters?->purchases, 'TaxVat_122'),
            'shiftTotalPurchasesReturnCount' => $this->shiftTotals->counters?->purchasesReturn->count ?? 0,
            'shiftTotalPurchasesReturnSum' => $this->shiftTotals?->counters?->purchasesReturn->sum ?? 0,
            'shiftTotalPurchasesReturnPaymentsSum' => $this->shiftTotals?->counters?->purchasesReturn?->payments->sum ?? 0,
            'shiftTotalPurchasesReturnPaymentsCash' => $this->shiftTotals?->counters?->purchasesReturn?->payments->cash ?? 0,
            'shiftTotalPurchasesReturnPaymentsElectronically' => $this->shiftTotals?->counters?->purchasesReturn?->payments->electronically ?? 0,
            'shiftTotalPurchasesReturnPaymentsPrepaid' => $this->shiftTotals?->counters?->purchasesReturn?->payments->prepaid ?? 0,
            'shiftTotalPurchasesReturnPaymentsCredit' => $this->shiftTotals?->counters?->purchasesReturn?->payments->credit ?? 0,
            'shiftTotalPurchasesReturnPaymentsBarter' => $this->shiftTotals?->counters?->purchasesReturn?->payments->barter ?? 0,
            'shiftTotalPurchasesReturnDiscountCount' => $this->shiftTotals->counters?->purchasesReturn?->discount->count ?? 0,
            'shiftTotalPurchasesReturnDiscountSum' => $this->shiftTotals?->counters?->purchasesReturn?->discount->sum ?? 0,
            'shiftTotalPurchasesReturnAddingCount' => $this->shiftTotals->counters?->purchasesReturn?->adding->count ?? 0,
            'shiftTotalPurchasesReturnAddingSum' => $this->shiftTotals?->counters?->purchasesReturn?->adding->sum ?? 0,
            'shiftTotalPurchasesReturnTaxVat0' => $this->counterTax($this->shiftTotals?->counters?->purchasesReturn, 'TaxVat_0'),
            'shiftTotalPurchasesReturnTaxVatNo' => $this->counterTax($this->shiftTotals?->counters?->purchasesReturn, 'TaxVat_NO'),
            'shiftTotalPurchasesReturnTaxVat5' => $this->counterTax($this->shiftTotals?->counters?->purchasesReturn, 'TaxVat_5'),
            'shiftTotalPurchasesReturnTaxVat105' => $this->counterTax($this->shiftTotals?->counters?->purchasesReturn, 'TaxVat_105'),
            'shiftTotalPurchasesReturnTaxVat7' => $this->counterTax($this->shiftTotals?->counters?->purchasesReturn, 'TaxVat_7'),
            'shiftTotalPurchasesReturnTaxVat107' => $this->counterTax($this->shiftTotals?->counters?->purchasesReturn, 'TaxVat_107'),
            'shiftTotalPurchasesReturnTaxVat10' => $this->counterTax($this->shiftTotals?->counters?->purchasesReturn, 'TaxVat_10'),
            'shiftTotalPurchasesReturnTaxVat110' => $this->counterTax($this->shiftTotals?->counters?->purchasesReturn, 'TaxVat_110'),
            'shiftTotalPurchasesReturnTaxVat20' => $this->counterTax($this->shiftTotals?->counters?->purchasesReturn, 'TaxVat_20'),
            'shiftTotalPurchasesReturnTaxVat120' => $this->counterTax($this->shiftTotals?->counters?->purchasesReturn, 'TaxVat_120'),
            'shiftTotalPurchasesReturnTaxVat22' => $this->counterTax($this->shiftTotals?->counters?->purchasesReturn, 'TaxVat_22'),
            'shiftTotalPurchasesReturnTaxVat122' => $this->counterTax($this->shiftTotals?->counters?->purchasesReturn, 'TaxVat_122'),
            'shiftTotalPurchasesCorrectionCount' => $this->shiftTotals->counters?->purchasesCorrection->count ?? 0,
            'shiftTotalPurchasesCorrectionSum' => $this->shiftTotals?->counters?->purchasesCorrection->sum ?? 0,
            'shiftTotalPurchasesCorrectionPaymentsSum' => $this->shiftTotals?->counters?->purchasesCorrection?->payments->sum ?? 0,
            'shiftTotalPurchasesCorrectionPaymentsCash' => $this->shiftTotals?->counters?->purchasesCorrection?->payments->cash ?? 0,
            'shiftTotalPurchasesCorrectionPaymentsElectronically' => $this->shiftTotals?->counters?->purchasesCorrection?->payments->electronically ?? 0,
            'shiftTotalPurchasesCorrectionPaymentsPrepaid' => $this->shiftTotals?->counters?->purchasesCorrection?->payments->prepaid ?? 0,
            'shiftTotalPurchasesCorrectionPaymentsCredit' => $this->shiftTotals?->counters?->purchasesCorrection?->payments->credit ?? 0,
            'shiftTotalPurchasesCorrectionPaymentsBarter' => $this->shiftTotals?->counters?->purchasesCorrection?->payments->barter ?? 0,
            'shiftTotalPurchasesCorrectionDiscountCount' => $this->shiftTotals->counters?->purchasesCorrection?->discount->count ?? 0,
            'shiftTotalPurchasesCorrectionDiscountSum' => $this->shiftTotals?->counters?->purchasesCorrection?->discount->sum ?? 0,
            'shiftTotalPurchasesCorrectionAddingCount' => $this->shiftTotals->counters?->purchasesCorrection?->adding->count ?? 0,
            'shiftTotalPurchasesCorrectionAddingSum' => $this->shiftTotals?->counters?->purchasesCorrection?->adding->sum ?? 0,
            'shiftTotalPurchasesCorrectionTaxVat0' => $this->counterTax($this->shiftTotals?->counters?->purchasesCorrection, 'TaxVat_0'),
            'shiftTotalPurchasesCorrectionTaxVatNo' => $this->counterTax($this->shiftTotals?->counters?->purchasesCorrection, 'TaxVat_NO'),
            'shiftTotalPurchasesCorrectionTaxVat5' => $this->counterTax($this->shiftTotals?->counters?->purchasesCorrection, 'TaxVat_5'),
            'shiftTotalPurchasesCorrectionTaxVat105' => $this->counterTax($this->shiftTotals?->counters?->purchasesCorrection, 'TaxVat_105'),
            'shiftTotalPurchasesCorrectionTaxVat7' => $this->counterTax($this->shiftTotals?->counters?->purchasesCorrection, 'TaxVat_7'),
            'shiftTotalPurchasesCorrectionTaxVat107' => $this->counterTax($this->shiftTotals?->counters?->purchasesCorrection, 'TaxVat_107'),
            'shiftTotalPurchasesCorrectionTaxVat10' => $this->counterTax($this->shiftTotals?->counters?->purchasesCorrection, 'TaxVat_10'),
            'shiftTotalPurchasesCorrectionTaxVat110' => $this->counterTax($this->shiftTotals?->counters?->purchasesCorrection, 'TaxVat_110'),
            'shiftTotalPurchasesCorrectionTaxVat20' => $this->counterTax($this->shiftTotals?->counters?->purchasesCorrection, 'TaxVat_20'),
            'shiftTotalPurchasesCorrectionTaxVat120' => $this->counterTax($this->shiftTotals?->counters?->purchasesCorrection, 'TaxVat_120'),
            'shiftTotalPurchasesCorrectionTaxVat22' => $this->counterTax($this->shiftTotals?->counters?->purchasesCorrection, 'TaxVat_22'),
            'shiftTotalPurchasesCorrectionTaxVat122' => $this->counterTax($this->shiftTotals?->counters?->purchasesCorrection, 'TaxVat_122'),
            'shiftTotalPurchasesReturnCorrectionCount' => $this->shiftTotals->counters?->purchasesReturnCorrection->count ?? 0,
            'shiftTotalPurchasesReturnCorrectionSum' => $this->shiftTotals?->counters?->purchasesReturnCorrection->sum ?? 0,
            'shiftTotalPurchasesReturnCorrectionPaymentsSum' => $this->shiftTotals?->counters?->purchasesReturnCorrection?->payments->sum ?? 0,
            'shiftTotalPurchasesReturnCorrectionPaymentsCash' => $this->shiftTotals?->counters?->purchasesReturnCorrection?->payments->cash ?? 0,
            'shiftTotalPurchasesReturnCorrectionPaymentsElectronically' => $this->shiftTotals?->counters?->purchasesReturnCorrection?->payments->electronically ?? 0,
            'shiftTotalPurchasesReturnCorrectionPaymentsPrepaid' => $this->shiftTotals?->counters?->purchasesReturnCorrection?->payments->prepaid ?? 0,
            'shiftTotalPurchasesReturnCorrectionPaymentsCredit' => $this->shiftTotals?->counters?->purchasesReturnCorrection?->payments->credit ?? 0,
            'shiftTotalPurchasesReturnCorrectionPaymentsBarter' => $this->shiftTotals?->counters?->purchasesReturnCorrection?->payments->barter ?? 0,
            'shiftTotalPurchasesReturnCorrectionDiscountCount' => $this->shiftTotals->counters?->purchasesReturnCorrection?->discount->count ?? 0,
            'shiftTotalPurchasesReturnCorrectionDiscountSum' => $this->shiftTotals?->counters?->purchasesReturnCorrection?->discount->sum ?? 0,
            'shiftTotalPurchasesReturnCorrectionAddingCount' => $this->shiftTotals->counters?->purchasesReturnCorrection?->adding->count ?? 0,
            'shiftTotalPurchasesReturnCorrectionAddingSum' => $this->shiftTotals?->counters?->purchasesReturnCorrection?->adding->sum ?? 0,
            'shiftTotalPurchasesReturnCorrectionTaxVat0' => $this->counterTax($this->shiftTotals?->counters?->purchasesReturnCorrection, 'TaxVat_0'),
            'shiftTotalPurchasesReturnCorrectionTaxVatNo' => $this->counterTax($this->shiftTotals?->counters?->purchasesReturnCorrection, 'TaxVat_NO'),
            'shiftTotalPurchasesReturnCorrectionTaxVat5' => $this->counterTax($this->shiftTotals?->counters?->purchasesReturnCorrection, 'TaxVat_5'),
            'shiftTotalPurchasesReturnCorrectionTaxVat105' => $this->counterTax($this->shiftTotals?->counters?->purchasesReturnCorrection, 'TaxVat_105'),
            'shiftTotalPurchasesReturnCorrectionTaxVat7' => $this->counterTax($this->shiftTotals?->counters?->purchasesReturnCorrection, 'TaxVat_7'),
            'shiftTotalPurchasesReturnCorrectionTaxVat107' => $this->counterTax($this->shiftTotals?->counters?->purchasesReturnCorrection, 'TaxVat_107'),
            'shiftTotalPurchasesReturnCorrectionTaxVat10' => $this->counterTax($this->shiftTotals?->counters?->purchasesReturnCorrection, 'TaxVat_10'),
            'shiftTotalPurchasesReturnCorrectionTaxVat110' => $this->counterTax($this->shiftTotals?->counters?->purchasesReturnCorrection, 'TaxVat_110'),
            'shiftTotalPurchasesReturnCorrectionTaxVat20' => $this->counterTax($this->shiftTotals?->counters?->purchasesReturnCorrection, 'TaxVat_20'),
            'shiftTotalPurchasesReturnCorrectionTaxVat120' => $this->counterTax($this->shiftTotals?->counters?->purchasesReturnCorrection, 'TaxVat_120'),
            'shiftTotalPurchasesReturnCorrectionTaxVat22' => $this->counterTax($this->shiftTotals?->counters?->purchasesReturnCorrection, 'TaxVat_22'),
            'shiftTotalPurchasesReturnCorrectionTaxVat122' => $this->counterTax($this->shiftTotals?->counters?->purchasesReturnCorrection, 'TaxVat_122'),
            'overallIsDataLoaded' => $this->overallTotals->dataLoaded ?? false,
            'overallSum' => $this->overallTotals->sum ?? 0,
            'overallCount' => $this->overallTotals->count ?? 0,
            'overallCashDrawerSum' => $this->overallTotals?->cashDrawer->sum ?? 0,
            'overallCashDrawerCount' => $this->overallTotals?->cashDrawer->count ?? 0,
            'overallCorrectionSum' => $this->overallTotals?->counters->sumCorrection ?? 0,
            'overallCorrectionsNumber' => $this->overallTotals?->counters->numberCorrections ?? 0,
            'overallSalesCount' => $this->overallTotals->counters?->sales->count ?? 0,
            'overallSalesSum' => $this->overallTotals?->counters?->sales->sum ?? 0,
            'overallSalesPaymentsSum' => $this->overallTotals?->counters?->sales?->payments->sum ?? 0,
            'overallSalesPaymentsCash' => $this->overallTotals?->counters?->sales?->payments->cash ?? 0,
            'overallSalesPaymentsElectronically' => $this->overallTotals?->counters?->sales?->payments->electronically ?? 0,
            'overallSalesPaymentsPrepaid' => $this->overallTotals?->counters?->sales?->payments->prepaid ?? 0,
            'overallSalesPaymentsCredit' => $this->overallTotals?->counters?->sales?->payments->credit ?? 0,
            'overallSalesPaymentsBarter' => $this->overallTotals?->counters?->sales?->payments->barter ?? 0,
            'overallSalesDiscountCount' => $this->overallTotals->counters?->sales?->discount->count ?? 0,
            'overallSalesDiscountSum' => $this->overallTotals?->counters?->sales?->discount->sum ?? 0,
            'overallSalesAddingCount' => $this->overallTotals->counters?->sales?->adding->count ?? 0,
            'overallSalesAddingSum' => $this->overallTotals?->counters?->sales?->adding->sum ?? 0,
            'overallSalesTaxVat0' => $this->counterTax($this->overallTotals?->counters?->sales, 'TaxVat_0'),
            'overallSalesTaxVatNo' => $this->counterTax($this->overallTotals?->counters?->sales, 'TaxVat_NO'),
            'overallSalesTaxVat5' => $this->counterTax($this->overallTotals?->counters?->sales, 'TaxVat_5'),
            'overallSalesTaxVat105' => $this->counterTax($this->overallTotals?->counters?->sales, 'TaxVat_105'),
            'overallSalesTaxVat7' => $this->counterTax($this->overallTotals?->counters?->sales, 'TaxVat_7'),
            'overallSalesTaxVat107' => $this->counterTax($this->overallTotals?->counters?->sales, 'TaxVat_107'),
            'overallSalesTaxVat10' => $this->counterTax($this->overallTotals?->counters?->sales, 'TaxVat_10'),
            'overallSalesTaxVat110' => $this->counterTax($this->overallTotals?->counters?->sales, 'TaxVat_110'),
            'overallSalesTaxVat20' => $this->counterTax($this->overallTotals?->counters?->sales, 'TaxVat_20'),
            'overallSalesTaxVat120' => $this->counterTax($this->overallTotals?->counters?->sales, 'TaxVat_120'),
            'overallSalesTaxVat22' => $this->counterTax($this->overallTotals?->counters?->sales, 'TaxVat_22'),
            'overallSalesTaxVat122' => $this->counterTax($this->overallTotals?->counters?->sales, 'TaxVat_122'),
            'overallSalesReturnCount' => $this->overallTotals->counters?->salesReturn->count ?? 0,
            'overallSalesReturnSum' => $this->overallTotals?->counters?->salesReturn->sum ?? 0,
            'overallSalesReturnPaymentsSum' => $this->overallTotals?->counters?->salesReturn?->payments->sum ?? 0,
            'overallSalesReturnPaymentsCash' => $this->overallTotals?->counters?->salesReturn?->payments->cash ?? 0,
            'overallSalesReturnPaymentsElectronically' => $this->overallTotals?->counters?->salesReturn?->payments->electronically ?? 0,
            'overallSalesReturnPaymentsPrepaid' => $this->overallTotals?->counters?->salesReturn?->payments->prepaid ?? 0,
            'overallSalesReturnPaymentsCredit' => $this->overallTotals?->counters?->salesReturn?->payments->credit ?? 0,
            'overallSalesReturnPaymentsBarter' => $this->overallTotals?->counters?->salesReturn?->payments->barter ?? 0,
            'overallSalesReturnDiscountCount' => $this->overallTotals->counters?->salesReturn?->discount->count ?? 0,
            'overallSalesReturnDiscountSum' => $this->overallTotals?->counters?->salesReturn?->discount->sum ?? 0,
            'overallSalesReturnAddingCount' => $this->overallTotals->counters?->salesReturn?->adding->count ?? 0,
            'overallSalesReturnAddingSum' => $this->overallTotals?->counters?->salesReturn?->adding->sum ?? 0,
            'overallSalesReturnTaxVat0' => $this->counterTax($this->overallTotals?->counters?->salesReturn, 'TaxVat_0'),
            'overallSalesReturnTaxVatNo' => $this->counterTax($this->overallTotals?->counters?->salesReturn, 'TaxVat_NO'),
            'overallSalesReturnTaxVat5' => $this->counterTax($this->overallTotals?->counters?->salesReturn, 'TaxVat_5'),
            'overallSalesReturnTaxVat105' => $this->counterTax($this->overallTotals?->counters?->salesReturn, 'TaxVat_105'),
            'overallSalesReturnTaxVat7' => $this->counterTax($this->overallTotals?->counters?->salesReturn, 'TaxVat_7'),
            'overallSalesReturnTaxVat107' => $this->counterTax($this->overallTotals?->counters?->salesReturn, 'TaxVat_107'),
            'overallSalesReturnTaxVat10' => $this->counterTax($this->overallTotals?->counters?->salesReturn, 'TaxVat_10'),
            'overallSalesReturnTaxVat110' => $this->counterTax($this->overallTotals?->counters?->salesReturn, 'TaxVat_110'),
            'overallSalesReturnTaxVat20' => $this->counterTax($this->overallTotals?->counters?->salesReturn, 'TaxVat_20'),
            'overallSalesReturnTaxVat120' => $this->counterTax($this->overallTotals?->counters?->salesReturn, 'TaxVat_120'),
            'overallSalesReturnTaxVat22' => $this->counterTax($this->overallTotals?->counters?->salesReturn, 'TaxVat_22'),
            'overallSalesReturnTaxVat122' => $this->counterTax($this->overallTotals?->counters?->salesReturn, 'TaxVat_122'),
            'overallSalesCorrectionCount' => $this->overallTotals->counters?->salesCorrection->count ?? 0,
            'overallSalesCorrectionSum' => $this->overallTotals?->counters?->salesCorrection->sum ?? 0,
            'overallSalesCorrectionPaymentsSum' => $this->overallTotals?->counters?->salesCorrection?->payments->sum ?? 0,
            'overallSalesCorrectionPaymentsCash' => $this->overallTotals?->counters?->salesCorrection?->payments->cash ?? 0,
            'overallSalesCorrectionPaymentsElectronically' => $this->overallTotals?->counters?->salesCorrection?->payments->electronically ?? 0,
            'overallSalesCorrectionPaymentsPrepaid' => $this->overallTotals?->counters?->salesCorrection?->payments->prepaid ?? 0,
            'overallSalesCorrectionPaymentsCredit' => $this->overallTotals?->counters?->salesCorrection?->payments->credit ?? 0,
            'overallSalesCorrectionPaymentsBarter' => $this->overallTotals?->counters?->salesCorrection?->payments->barter ?? 0,
            'overallSalesCorrectionDiscountCount' => $this->overallTotals->counters?->salesCorrection?->discount->count ?? 0,
            'overallSalesCorrectionDiscountSum' => $this->overallTotals?->counters?->salesCorrection?->discount->sum ?? 0,
            'overallSalesCorrectionAddingCount' => $this->overallTotals->counters?->salesCorrection?->adding->count ?? 0,
            'overallSalesCorrectionAddingSum' => $this->overallTotals?->counters?->salesCorrection?->adding->sum ?? 0,
            'overallSalesCorrectionTaxVat0' => $this->counterTax($this->overallTotals?->counters?->salesCorrection, 'TaxVat_0'),
            'overallSalesCorrectionTaxVatNo' => $this->counterTax($this->overallTotals?->counters?->salesCorrection, 'TaxVat_NO'),
            'overallSalesCorrectionTaxVat5' => $this->counterTax($this->overallTotals?->counters?->salesCorrection, 'TaxVat_5'),
            'overallSalesCorrectionTaxVat105' => $this->counterTax($this->overallTotals?->counters?->salesCorrection, 'TaxVat_105'),
            'overallSalesCorrectionTaxVat7' => $this->counterTax($this->overallTotals?->counters?->salesCorrection, 'TaxVat_7'),
            'overallSalesCorrectionTaxVat107' => $this->counterTax($this->overallTotals?->counters?->salesCorrection, 'TaxVat_107'),
            'overallSalesCorrectionTaxVat10' => $this->counterTax($this->overallTotals?->counters?->salesCorrection, 'TaxVat_10'),
            'overallSalesCorrectionTaxVat110' => $this->counterTax($this->overallTotals?->counters?->salesCorrection, 'TaxVat_110'),
            'overallSalesCorrectionTaxVat20' => $this->counterTax($this->overallTotals?->counters?->salesCorrection, 'TaxVat_20'),
            'overallSalesCorrectionTaxVat120' => $this->counterTax($this->overallTotals?->counters?->salesCorrection, 'TaxVat_120'),
            'overallSalesCorrectionTaxVat22' => $this->counterTax($this->overallTotals?->counters?->salesCorrection, 'TaxVat_22'),
            'overallSalesCorrectionTaxVat122' => $this->counterTax($this->overallTotals?->counters?->salesCorrection, 'TaxVat_122'),
            'overallSalesReturnCorrectionCount' => $this->overallTotals->counters?->salesReturnCorrection->count ?? 0,
            'overallSalesReturnCorrectionSum' => $this->overallTotals?->counters?->salesReturnCorrection->sum ?? 0,
            'overallSalesReturnCorrectionPaymentsSum' => $this->overallTotals?->counters?->salesReturnCorrection?->payments->sum ?? 0,
            'overallSalesReturnCorrectionPaymentsCash' => $this->overallTotals?->counters?->salesReturnCorrection?->payments->cash ?? 0,
            'overallSalesReturnCorrectionPaymentsElectronically' => $this->overallTotals?->counters?->salesReturnCorrection?->payments->electronically ?? 0,
            'overallSalesReturnCorrectionPaymentsPrepaid' => $this->overallTotals?->counters?->salesReturnCorrection?->payments->prepaid ?? 0,
            'overallSalesReturnCorrectionPaymentsCredit' => $this->overallTotals?->counters?->salesReturnCorrection?->payments->credit ?? 0,
            'overallSalesReturnCorrectionPaymentsBarter' => $this->overallTotals?->counters?->salesReturnCorrection?->payments->barter ?? 0,
            'overallSalesReturnCorrectionDiscountCount' => $this->overallTotals->counters?->salesReturnCorrection?->discount->count ?? 0,
            'overallSalesReturnCorrectionDiscountSum' => $this->overallTotals?->counters?->salesReturnCorrection?->discount->sum ?? 0,
            'overallSalesReturnCorrectionAddingCount' => $this->overallTotals->counters?->salesReturnCorrection?->adding->count ?? 0,
            'overallSalesReturnCorrectionAddingSum' => $this->overallTotals?->counters?->salesReturnCorrection?->adding->sum ?? 0,
            'overallSalesReturnCorrectionTaxVat0' => $this->counterTax($this->overallTotals?->counters?->salesReturnCorrection, 'TaxVat_0'),
            'overallSalesReturnCorrectionTaxVatNo' => $this->counterTax($this->overallTotals?->counters?->salesReturnCorrection, 'TaxVat_NO'),
            'overallSalesReturnCorrectionTaxVat5' => $this->counterTax($this->overallTotals?->counters?->salesReturnCorrection, 'TaxVat_5'),
            'overallSalesReturnCorrectionTaxVat105' => $this->counterTax($this->overallTotals?->counters?->salesReturnCorrection, 'TaxVat_105'),
            'overallSalesReturnCorrectionTaxVat7' => $this->counterTax($this->overallTotals?->counters?->salesReturnCorrection, 'TaxVat_7'),
            'overallSalesReturnCorrectionTaxVat107' => $this->counterTax($this->overallTotals?->counters?->salesReturnCorrection, 'TaxVat_107'),
            'overallSalesReturnCorrectionTaxVat10' => $this->counterTax($this->overallTotals?->counters?->salesReturnCorrection, 'TaxVat_10'),
            'overallSalesReturnCorrectionTaxVat110' => $this->counterTax($this->overallTotals?->counters?->salesReturnCorrection, 'TaxVat_110'),
            'overallSalesReturnCorrectionTaxVat20' => $this->counterTax($this->overallTotals?->counters?->salesReturnCorrection, 'TaxVat_20'),
            'overallSalesReturnCorrectionTaxVat120' => $this->counterTax($this->overallTotals?->counters?->salesReturnCorrection, 'TaxVat_120'),
            'overallSalesReturnCorrectionTaxVat22' => $this->counterTax($this->overallTotals?->counters?->salesReturnCorrection, 'TaxVat_22'),
            'overallSalesReturnCorrectionTaxVat122' => $this->counterTax($this->overallTotals?->counters?->salesReturnCorrection, 'TaxVat_122'),
            'overallPurchasesCount' => $this->overallTotals->counters?->purchases->count ?? 0,
            'overallPurchasesSum' => $this->overallTotals?->counters?->purchases->sum ?? 0,
            'overallPurchasesPaymentsSum' => $this->overallTotals?->counters?->purchases?->payments->sum ?? 0,
            'overallPurchasesPaymentsCash' => $this->overallTotals?->counters?->purchases?->payments->cash ?? 0,
            'overallPurchasesPaymentsElectronically' => $this->overallTotals?->counters?->purchases?->payments->electronically ?? 0,
            'overallPurchasesPaymentsPrepaid' => $this->overallTotals?->counters?->purchases?->payments->prepaid ?? 0,
            'overallPurchasesPaymentsCredit' => $this->overallTotals?->counters?->purchases?->payments->credit ?? 0,
            'overallPurchasesPaymentsBarter' => $this->overallTotals?->counters?->purchases?->payments->barter ?? 0,
            'overallPurchasesDiscountCount' => $this->overallTotals->counters?->purchases?->discount->count ?? 0,
            'overallPurchasesDiscountSum' => $this->overallTotals?->counters?->purchases?->discount->sum ?? 0,
            'overallPurchasesAddingCount' => $this->overallTotals->counters?->purchases?->adding->count ?? 0,
            'overallPurchasesAddingSum' => $this->overallTotals?->counters?->purchases?->adding->sum ?? 0,
            'overallPurchasesTaxVat0' => $this->counterTax($this->overallTotals?->counters?->purchases, 'TaxVat_0'),
            'overallPurchasesTaxVatNo' => $this->counterTax($this->overallTotals?->counters?->purchases, 'TaxVat_NO'),
            'overallPurchasesTaxVat5' => $this->counterTax($this->overallTotals?->counters?->purchases, 'TaxVat_5'),
            'overallPurchasesTaxVat105' => $this->counterTax($this->overallTotals?->counters?->purchases, 'TaxVat_105'),
            'overallPurchasesTaxVat7' => $this->counterTax($this->overallTotals?->counters?->purchases, 'TaxVat_7'),
            'overallPurchasesTaxVat107' => $this->counterTax($this->overallTotals?->counters?->purchases, 'TaxVat_107'),
            'overallPurchasesTaxVat10' => $this->counterTax($this->overallTotals?->counters?->purchases, 'TaxVat_10'),
            'overallPurchasesTaxVat110' => $this->counterTax($this->overallTotals?->counters?->purchases, 'TaxVat_110'),
            'overallPurchasesTaxVat20' => $this->counterTax($this->overallTotals?->counters?->purchases, 'TaxVat_20'),
            'overallPurchasesTaxVat120' => $this->counterTax($this->overallTotals?->counters?->purchases, 'TaxVat_120'),
            'overallPurchasesTaxVat22' => $this->counterTax($this->overallTotals?->counters?->purchases, 'TaxVat_22'),
            'overallPurchasesTaxVat122' => $this->counterTax($this->overallTotals?->counters?->purchases, 'TaxVat_122'),
            'overallPurchasesReturnCount' => $this->overallTotals->counters?->purchasesReturn->count ?? 0,
            'overallPurchasesReturnSum' => $this->overallTotals?->counters?->purchasesReturn->sum ?? 0,
            'overallPurchasesReturnPaymentsSum' => $this->overallTotals?->counters?->purchasesReturn?->payments->sum ?? 0,
            'overallPurchasesReturnPaymentsCash' => $this->overallTotals?->counters?->purchasesReturn?->payments->cash ?? 0,
            'overallPurchasesReturnPaymentsElectronically' => $this->overallTotals?->counters?->purchasesReturn?->payments->electronically ?? 0,
            'overallPurchasesReturnPaymentsPrepaid' => $this->overallTotals?->counters?->purchasesReturn?->payments->prepaid ?? 0,
            'overallPurchasesReturnPaymentsCredit' => $this->overallTotals?->counters?->purchasesReturn?->payments->credit ?? 0,
            'overallPurchasesReturnPaymentsBarter' => $this->overallTotals?->counters?->purchasesReturn?->payments->barter ?? 0,
            'overallPurchasesReturnDiscountCount' => $this->overallTotals->counters?->purchasesReturn?->discount->count ?? 0,
            'overallPurchasesReturnDiscountSum' => $this->overallTotals?->counters?->purchasesReturn?->discount->sum ?? 0,
            'overallPurchasesReturnAddingCount' => $this->overallTotals->counters?->purchasesReturn?->adding->count ?? 0,
            'overallPurchasesReturnAddingSum' => $this->overallTotals?->counters?->purchasesReturn?->adding->sum ?? 0,
            'overallPurchasesReturnTaxVat0' => $this->counterTax($this->overallTotals?->counters?->purchasesReturn, 'TaxVat_0'),
            'overallPurchasesReturnTaxVatNo' => $this->counterTax($this->overallTotals?->counters?->purchasesReturn, 'TaxVat_NO'),
            'overallPurchasesReturnTaxVat5' => $this->counterTax($this->overallTotals?->counters?->purchasesReturn, 'TaxVat_5'),
            'overallPurchasesReturnTaxVat105' => $this->counterTax($this->overallTotals?->counters?->purchasesReturn, 'TaxVat_105'),
            'overallPurchasesReturnTaxVat7' => $this->counterTax($this->overallTotals?->counters?->purchasesReturn, 'TaxVat_7'),
            'overallPurchasesReturnTaxVat107' => $this->counterTax($this->overallTotals?->counters?->purchasesReturn, 'TaxVat_107'),
            'overallPurchasesReturnTaxVat10' => $this->counterTax($this->overallTotals?->counters?->purchasesReturn, 'TaxVat_10'),
            'overallPurchasesReturnTaxVat110' => $this->counterTax($this->overallTotals?->counters?->purchasesReturn, 'TaxVat_110'),
            'overallPurchasesReturnTaxVat20' => $this->counterTax($this->overallTotals?->counters?->purchasesReturn, 'TaxVat_20'),
            'overallPurchasesReturnTaxVat120' => $this->counterTax($this->overallTotals?->counters?->purchasesReturn, 'TaxVat_120'),
            'overallPurchasesReturnTaxVat22' => $this->counterTax($this->overallTotals?->counters?->purchasesReturn, 'TaxVat_22'),
            'overallPurchasesReturnTaxVat122' => $this->counterTax($this->overallTotals?->counters?->purchasesReturn, 'TaxVat_122'),
            'overallPurchasesCorrectionCount' => $this->overallTotals->counters?->purchasesCorrection->count ?? 0,
            'overallPurchasesCorrectionSum' => $this->overallTotals?->counters?->purchasesCorrection->sum ?? 0,
            'overallPurchasesCorrectionPaymentsSum' => $this->overallTotals?->counters?->purchasesCorrection?->payments->sum ?? 0,
            'overallPurchasesCorrectionPaymentsCash' => $this->overallTotals?->counters?->purchasesCorrection?->payments->cash ?? 0,
            'overallPurchasesCorrectionPaymentsElectronically' => $this->overallTotals?->counters?->purchasesCorrection?->payments->electronically ?? 0,
            'overallPurchasesCorrectionPaymentsPrepaid' => $this->overallTotals?->counters?->purchasesCorrection?->payments->prepaid ?? 0,
            'overallPurchasesCorrectionPaymentsCredit' => $this->overallTotals?->counters?->purchasesCorrection?->payments->credit ?? 0,
            'overallPurchasesCorrectionPaymentsBarter' => $this->overallTotals?->counters?->purchasesCorrection?->payments->barter ?? 0,
            'overallPurchasesCorrectionDiscountCount' => $this->overallTotals->counters?->purchasesCorrection?->discount->count ?? 0,
            'overallPurchasesCorrectionDiscountSum' => $this->overallTotals?->counters?->purchasesCorrection?->discount->sum ?? 0,
            'overallPurchasesCorrectionAddingCount' => $this->overallTotals->counters?->purchasesCorrection?->adding->count ?? 0,
            'overallPurchasesCorrectionAddingSum' => $this->overallTotals?->counters?->purchasesCorrection?->adding->sum ?? 0,
            'overallPurchasesCorrectionTaxVat0' => $this->counterTax($this->overallTotals?->counters?->purchasesCorrection, 'TaxVat_0'),
            'overallPurchasesCorrectionTaxVatNo' => $this->counterTax($this->overallTotals?->counters?->purchasesCorrection, 'TaxVat_NO'),
            'overallPurchasesCorrectionTaxVat5' => $this->counterTax($this->overallTotals?->counters?->purchasesCorrection, 'TaxVat_5'),
            'overallPurchasesCorrectionTaxVat105' => $this->counterTax($this->overallTotals?->counters?->purchasesCorrection, 'TaxVat_105'),
            'overallPurchasesCorrectionTaxVat7' => $this->counterTax($this->overallTotals?->counters?->purchasesCorrection, 'TaxVat_7'),
            'overallPurchasesCorrectionTaxVat107' => $this->counterTax($this->overallTotals?->counters?->purchasesCorrection, 'TaxVat_107'),
            'overallPurchasesCorrectionTaxVat10' => $this->counterTax($this->overallTotals?->counters?->purchasesCorrection, 'TaxVat_10'),
            'overallPurchasesCorrectionTaxVat110' => $this->counterTax($this->overallTotals?->counters?->purchasesCorrection, 'TaxVat_110'),
            'overallPurchasesCorrectionTaxVat20' => $this->counterTax($this->overallTotals?->counters?->purchasesCorrection, 'TaxVat_20'),
            'overallPurchasesCorrectionTaxVat120' => $this->counterTax($this->overallTotals?->counters?->purchasesCorrection, 'TaxVat_120'),
            'overallPurchasesCorrectionTaxVat22' => $this->counterTax($this->overallTotals?->counters?->purchasesCorrection, 'TaxVat_22'),
            'overallPurchasesCorrectionTaxVat122' => $this->counterTax($this->overallTotals?->counters?->purchasesCorrection, 'TaxVat_122'),
            'overallPurchasesReturnCorrectionCount' => $this->overallTotals->counters?->purchasesReturnCorrection->count ?? 0,
            'overallPurchasesReturnCorrectionSum' => $this->overallTotals?->counters?->purchasesReturnCorrection->sum ?? 0,
            'overallPurchasesReturnCorrectionPaymentsSum' => $this->overallTotals?->counters?->purchasesReturnCorrection?->payments->sum ?? 0,
            'overallPurchasesReturnCorrectionPaymentsCash' => $this->overallTotals?->counters?->purchasesReturnCorrection?->payments->cash ?? 0,
            'overallPurchasesReturnCorrectionPaymentsElectronically' => $this->overallTotals?->counters?->purchasesReturnCorrection?->payments->electronically ?? 0,
            'overallPurchasesReturnCorrectionPaymentsPrepaid' => $this->overallTotals?->counters?->purchasesReturnCorrection?->payments->prepaid ?? 0,
            'overallPurchasesReturnCorrectionPaymentsCredit' => $this->overallTotals?->counters?->purchasesReturnCorrection?->payments->credit ?? 0,
            'overallPurchasesReturnCorrectionPaymentsBarter' => $this->overallTotals?->counters?->purchasesReturnCorrection?->payments->barter ?? 0,
            'overallPurchasesReturnCorrectionDiscountCount' => $this->overallTotals->counters?->purchasesReturnCorrection?->discount->count ?? 0,
            'overallPurchasesReturnCorrectionDiscountSum' => $this->overallTotals?->counters?->purchasesReturnCorrection?->discount->sum ?? 0,
            'overallPurchasesReturnCorrectionAddingCount' => $this->overallTotals->counters?->purchasesReturnCorrection?->adding->count ?? 0,
            'overallPurchasesReturnCorrectionAddingSum' => $this->overallTotals?->counters?->purchasesReturnCorrection?->adding->sum ?? 0,
            'overallPurchasesReturnCorrectionTaxVat0' => $this->counterTax($this->overallTotals?->counters?->purchasesReturnCorrection, 'TaxVat_0'),
            'overallPurchasesReturnCorrectionTaxVatNo' => $this->counterTax($this->overallTotals?->counters?->purchasesReturnCorrection, 'TaxVat_NO'),
            'overallPurchasesReturnCorrectionTaxVat5' => $this->counterTax($this->overallTotals?->counters?->purchasesReturnCorrection, 'TaxVat_5'),
            'overallPurchasesReturnCorrectionTaxVat105' => $this->counterTax($this->overallTotals?->counters?->purchasesReturnCorrection, 'TaxVat_105'),
            'overallPurchasesReturnCorrectionTaxVat7' => $this->counterTax($this->overallTotals?->counters?->purchasesReturnCorrection, 'TaxVat_7'),
            'overallPurchasesReturnCorrectionTaxVat107' => $this->counterTax($this->overallTotals?->counters?->purchasesReturnCorrection, 'TaxVat_107'),
            'overallPurchasesReturnCorrectionTaxVat10' => $this->counterTax($this->overallTotals?->counters?->purchasesReturnCorrection, 'TaxVat_10'),
            'overallPurchasesReturnCorrectionTaxVat110' => $this->counterTax($this->overallTotals?->counters?->purchasesReturnCorrection, 'TaxVat_110'),
            'overallPurchasesReturnCorrectionTaxVat20' => $this->counterTax($this->overallTotals?->counters?->purchasesReturnCorrection, 'TaxVat_20'),
            'overallPurchasesReturnCorrectionTaxVat120' => $this->counterTax($this->overallTotals?->counters?->purchasesReturnCorrection, 'TaxVat_120'),
            'overallPurchasesReturnCorrectionTaxVat22' => $this->counterTax($this->overallTotals?->counters?->purchasesReturnCorrection, 'TaxVat_22'),
            'overallPurchasesReturnCorrectionTaxVat122' => $this->counterTax($this->overallTotals?->counters?->purchasesReturnCorrection, 'TaxVat_122'),
            'checkSum' => $this->check->sum ?? 0,
            'checkChange' => $this->check->change ?? 0,
            'checkCashSum' => $this->check?->cashSum,
            'checkDrawerNumber' => $this->check->drawerNumber ?? 0,
            'checkIsTrustedInFn' => $this->check->trustedInFn ?? false,
            'checkIsFiscal' => $this->check->isFiscal ?? false,
            'checkIsOperationOnline' => $this->check->operationOnline ?? false,
            'checkIsElectronically' => $this->check->electronically ?? false,
            'checkIsProcessed' => $this->check->processed ?? false,
            'checkIsReplaceTax' => $this->check->isReplaceTax ?? false,
            'checkClientContact' => $this->check?->clientContact,
            'checkTaxType' => TaxSystem::tryFrom((int) ($this->check->taxType ?? 0)) ?? TaxSystem::Osn,
            'checkTimeZone' => $this->check->timeZone ?? 0,
            'checkAdditionalAttribute' => $this->check?->additionalAttribute,
            'checkShiftNumber' => $this->check->shiftNumber ?? 0,
            'checkDocNumber' => $this->check->docNumber ?? 0,
            'checkDocNumberInShift' => $this->check->docNumberInShift ?? 0,
            'checkFiscalSign' => $this->check?->fiscalSign,
            'checkFn' => $this->check?->fn,
            'checkFiscalDate' => $this->check?->fiscalDate,
            'checkCashierName' => $this->check?->cashierName,
            'checkCashierVatin' => $this->check?->cashierVatin,
            'checkSaleAddress' => $this->check?->saleAddress,
            'checkSaleLocation' => $this->check?->saleLocation,
            'checkFfdVersion' => $this->check?->ffdVersion,
            'checkTlv' => $this->check?->tlv,
            'checkTaskType' => $this->check->taskType ?? CheckType::Text,
            'checkDocId' => $this->check?->docId,
            'checkDate' => $this->check?->date,
            'checkTerminalId' => $this->check?->terminalId,
            'checkDeviceName' => $this->check?->deviceName,
            'checkPoolId' => $this->check?->poolId,
            'checkResultCode' => $this->check->resultCode ?? 0,
            'checkResultDescription' => $this->check?->resultDescription,
            'checkServerVersion' => $this->check?->serverVersion,
            'checkAnullatesCount' => $this->check->anullatesCount ?? 0,
            'correctionDataType' => $this->check?->correctionData->type ?? CorrectionTypes::Самостоятельно,
            'correctionDataDescription' => $this->check?->correctionData?->description,
            'correctionDataDate' => $this->check?->correctionData?->date,
            'correctionDataNumber' => $this->check?->correctionData?->number,
            'organizationInfo' => $this->check?->documentHeader->organizationInfo ?? $this->kkt?->fn?->organizationName,
            'organizationVatin' => $this->check?->documentHeader->vatin ?? $this->kkt?->fn?->vatin,
            'ofdName' => $this->check?->documentHeader->ofdOrganizationName ?? $this->kkt?->fn?->ofd?->name,
            'ofdVatin' => $this->check?->documentHeader->ofdVatin ?? $this->kkt?->fn?->ofd?->vatin,
            'ofdHost' => $this->kkt?->fn?->ofd?->host,
            'ofdPort' => $this->kkt?->fn?->ofd->port ?? 0,
            'customerDetailInfo' => $this->check?->customerDetail?->info,
            'customerDetailInn' => $this->check?->customerDetail?->inn,
            'customerDetailEmail' => $this->check?->customerDetail?->email,
            'customerDetailPhone' => $this->check?->customerDetail?->phone,
            'customerDetailDateOfBirth' => $this->check?->customerDetail?->dateOfBirth,
            'customerDetailCitizenship' => $this->check?->customerDetail?->citizenship,
            'customerDetailDocumentTypeCode' => $this->check?->customerDetail?->documentTypeCode,
            'customerDetailDocumentData' => $this->check?->customerDetail?->documentData,
            'customerDetailAddress' => $this->check?->customerDetail?->address,
            'qrDataDate' => $this->check?->qrData?->date,
            'qrDataAmount' => $this->check?->qrData->amount ?? 0,
            'qrDataFn' => $this->check?->qrData?->fn,
            'qrDataFd' => $this->check?->qrData->fd ?? 0,
            'qrDataFp' => $this->check?->qrData?->fp,
            'qrDataN' => $this->check?->qrData->n ?? 0,
            'paymentsCash' => $this->check?->payments->cash ?? 0,
            'paymentsElectronic' => $this->check?->payments->electronic ?? 0,
            'paymentsPrePaid' => $this->check?->payments->prePaid ?? 0,
            'paymentsCredit' => $this->check?->payments->credit ?? 0,
            'paymentsBarter' => $this->check?->payments->barter ?? 0,
            'checkItemsCount' => count($this->check->checkItems ?? []),
            'checkItems' => $this->check->checkItems ?? [],
            'operationDocId' => $this->operation?->docId,
            'operationTaskType' => $this->operation->taskType ?? CheckType::Text,
            'operationDate' => $this->operation?->date,
            'operationDeviceName' => $this->operation?->deviceName,
            'operationIsProcessed' => $this->operation->processed ?? false,
            'operationResultCode' => $this->operation->resultCode ?? 0,
            'operationResultDescription' => $this->operation?->resultDescription,
            'operationServerVersion' => $this->operation?->serverVersion,
            'operationBaseDocId' => $this->operation?->baseDocId,
            'operationRequestId' => $this->operation?->requestId,
            'operationTerminalId' => $this->operation?->terminalId,
            'operationPoolId' => $this->operation?->poolId,
            'operationClientVersion' => $this->operation?->clientVersion,
            'operationSenderAppName' => $this->operation?->senderInfo?->appName,
            'operationSenderAppVersion' => $this->operation?->senderInfo?->appVersion,
            'operationDeviceModel' => $this->operation?->deviceInfo?->model,
            'operationDeviceSerialNumber' => $this->operation?->deviceInfo?->serialNumber,
            'operationDeviceFirmwareVersion' => $this->operation?->deviceInfo?->firmwareVersion,
            'taskStatusDocId' => $this->taskStatus?->docId,
            'taskStatusDeviceName' => $this->taskStatus?->deviceName,
            'taskStatusSentToPrint' => QueueTaskStatus::tryFrom((int) ($this->taskStatus->sentToPrint ?? 0)) ?? QueueTaskStatus::New,
            'taskStatusNumberInQueue' => $this->taskStatus->numberInQueue ?? 0,
            'taskStatusQueueSize' => $this->taskStatus->queueSize ?? 0,
            'taskStatusShiftNumber' => $this->taskStatus->shiftNumber ?? 0,
            'taskStatusDocNumber' => $this->taskStatus->docNumber ?? 0,
            'taskStatusTaskType' => CheckType::tryFrom((int) ($this->taskStatus->taskType ?? 0)) ?? CheckType::Text,
            'taskStatusFiscalSign' => $this->taskStatus?->fiscalSign,
            'taskStatusResultCode' => $this->taskStatus->resultCode ?? 0,
            'taskStatusResultDescription' => $this->taskStatus?->resultDescription,
            'taskStatusDate' => $this->taskStatus?->date,
            'queueTaskDocId' => $this->queueTask?->docId,
            'queueTaskDeviceName' => $this->queueTask?->deviceName,
            'queueTaskDocState' => $this->queueTask->docState ?? DocumentPrintState::NotFound,
            'queueTaskQueueState' => $this->queueTask->queueState ?? QueueState::Stopped,
            'queueTaskNumberInQueue' => $this->queueTask->numberInQueue ?? 0,
            'queueTaskPrintStatusDescription' => $this->queueTask?->printStatusDescription,
            'queueTaskFiscalSign' => $this->queueTask?->fiscalSign,
            'queueTaskResultCode' => $this->queueTask->resultCode ?? 0,
            'queueTaskResultDescription' => $this->queueTask?->resultDescription,
            'queueTaskDate' => $this->queueTask?->date,
            'markingProcessingGuid' => $this->markingProcessing?->guid,
            'markingProcessingResult' => $this->markingProcessing->result ?? false,
            'markingProcessingResultCode' => $this->markingProcessing->resultCode ?? 0,
            'markingProcessingStatusInfo' => $this->markingProcessing?->statusInfo,
            'markingProcessingHandleCode' => $this->markingProcessing->handleCode ?? 0,
            'markingProcessingRequestStatus' => $this->markingProcessing->requestStatus ?? 0,
            'fiscalizationResultOperationType' => $this->fiscalizationDocument->operationType ?? FiscalizationOperationType::Registration,
            'fiscalizationResultCompanyName' => $this->fiscalizationDocument?->companyName,
            'fiscalizationResultVatin' => $this->fiscalizationDocument?->vatin,
            'fiscalizationResultTaxationSystems' => $this->fiscalizationDocument?->taxationSystems,
            'fiscalizationResultFfdVersionKkt' => $this->fiscalizationDocument?->ffdVersionKkt,
            'fiscalizationResultFfdVersionFn' => $this->fiscalizationDocument?->ffdVersionFn,
            'markingCheckIsmConnected' => $this->markingCheck->ismConnected ?? false,
            'markingCheckFormatChecking' => $this->markingCheck->formatChecking ?? false,
            'markingCheckChecking' => $this->markingCheck->checking ?? false,
            'markingCheckCheckingResult' => $this->markingCheck->checkingResult ?? false,
            'markingCheckBarcode' => $this->markingCheck?->barcode,
            'markingResultCode' => $this->markingVerify->code ?? 0,
            'markingResultDescription' => $this->markingVerify?->description,
            'markingCodesInfo' => $this->markingVerify->codes ?? [],
            'markingCodesCount' => count($this->markingVerify->codes ?? []),
            'markingReqId' => $this->markingVerify?->reqId,
            'markingReqTimestamp' => $this->markingVerify->reqTimestamp ?? 0,
            'markingIsCheckedOffline' => $this->markingVerify->isCheckedOffline ?? false,
            'markingStatus' => $this->markingVerify->status ?? LocalModuleStatus::Unknown,
            'markingRequiresDownload' => $this->markingVerify->requiresDownload ?? false,
            'markingVersion' => $this->markingVerify?->version,
            'markingServiceUrl' => $this->markingVerify?->serviceUrl,
            'markingOperationMode' => $this->markingVerify?->operationMode,
            'markingName' => $this->markingVerify?->name,
            'markingInst' => $this->markingVerify?->inst,
            'markingInn' => $this->markingVerify?->inn,
            'markingDbVersion' => $this->markingVerify?->dbVersion,
            'markingLastUpdate' => $this->markingVerify->lastUpdate ?? 0,
            'markingLastSync' => $this->markingVerify->lastSync ?? 0,
            'markingLastUpdateDate' => $this->markingVerify?->lastUpdateDate,
            'markingLastSyncDate' => $this->markingVerify?->lastSyncDate,
            'markingReplicationStatus' => $this->markingVerify->replicationStatus ?? [],
            'markingLocalCheckResults' => $this->resolveMarkingLocalCheckResults(),
            'shiftStatusShiftNumber' => $this->shiftStatus->shiftNumber ?? 0,
            'shiftStatusCheckNumber' => $this->shiftStatus->checkNumber ?? 0,
            'shiftStatusShiftState' => $this->shiftStatus->shiftState ?? ShiftState::Closed,
            'shiftStatusBacklogDocumentsCounter' => $this->shiftStatus?->backlog->documentsCounter ?? 0,
            'shiftStatusBacklogDocumentFirstNumber' => $this->shiftStatus?->backlog->documentFirstNumber ?? 0,
            'shiftStatusBacklogDocumentFirstDateTime' => $this->shiftStatus?->backlog?->documentFirstDateTime,
            'printTemplateName' => $this->printTemplate?->name,
            'printTemplateType' => $this->printTemplate->type ?? PrintTemplateType::Advertisement,
            'printTemplateLineCount' => count($this->printTemplate->templateItems ?? []),
            'checkTemplateName' => $this->checkTemplate?->name,
            'checkTemplatePaymentType' => $this->checkTemplate?->document->paymentType ?? CheckType::Text,
            'checkTemplateTaxVariant' => $this->checkTemplate?->document->taxVariant ?? TaxSystem::Osn,
            'checkTemplateTimeZone' => $this->checkTemplate?->document->timeZone ?? CheckTimeZone::Auto,
            'checkTemplateOperationOnline' => $this->checkTemplate?->document->operationOnline ?? false,
            'checkTemplateIsReplaceTax' => $this->checkTemplate?->document->isReplaceTax ?? false,
            'checkTemplateElectronically' => $this->checkTemplate?->document->electronically ?? false,
            'checkTemplateIsFiscal' => $this->checkTemplate?->document->isFiscal ?? false,
            'checkTemplateTrustedInFn' => $this->checkTemplate?->document->trustedInFn ?? false,
            'checkTemplateSum' => $this->checkTemplate?->document->sum ?? 0.0,
            'checkTemplateChange' => $this->checkTemplate?->document->change ?? 0.0,
            'checkTemplateMtNumber' => $this->checkTemplate?->document->mtNumber ?? 0,
            'checkTemplatePrintError' => $this->checkTemplate?->document->printError ?? false,
            'checkTemplateAdditionalAttribute' => $this->checkTemplate?->document?->additionalAttribute,
            'checkTemplatePaymentsCash' => $this->checkTemplate?->document?->payments->cash ?? 0,
            'checkTemplatePaymentsElectronic' => $this->checkTemplate?->document?->payments->electronic ?? 0,
            'checkTemplatePaymentsPrePaid' => $this->checkTemplate?->document?->payments->prePaid ?? 0,
            'checkTemplatePaymentsCredit' => $this->checkTemplate?->document?->payments->credit ?? 0,
            'checkTemplatePaymentsBarter' => $this->checkTemplate?->document?->payments->barter ?? 0,
            'checkTemplateCustomerInfo' => $this->checkTemplate?->document?->customerDetail?->info,
            'checkTemplateCustomerInn' => $this->checkTemplate?->document?->customerDetail?->inn,
            'checkTemplateCustomerEmail' => $this->checkTemplate?->document?->customerDetail?->email,
            'checkTemplateCustomerPhone' => $this->checkTemplate?->document?->customerDetail?->phone,
            'checkTemplateCustomerDateOfBirth' => $this->checkTemplate?->document?->customerDetail?->dateOfBirth,
            'checkTemplateCustomerCitizenship' => $this->checkTemplate?->document?->customerDetail?->citizenship,
            'checkTemplateCustomerDocumentTypeCode' => $this->checkTemplate?->document?->customerDetail?->documentTypeCode,
            'checkTemplateCustomerDocumentData' => $this->checkTemplate?->document?->customerDetail?->documentData,
            'checkTemplateCustomerAddress' => $this->checkTemplate?->document?->customerDetail?->address,
            'checkTemplateCorrectionType' => $this->checkTemplate?->document?->correctionData->type ?? CorrectionTypes::Самостоятельно,
            'checkTemplateCorrectionDescription' => $this->checkTemplate?->document?->correctionData?->description,
            'checkTemplateCorrectionDate' => $this->checkTemplate?->document?->correctionData?->date,
            'checkTemplateCorrectionNumber' => $this->checkTemplate?->document?->correctionData?->number,
            'checkTemplateItems' => $this->checkTemplate?->document->checkItems ?? [],
            default => throw new \Error('Undefined property: ' . static::class . '::$' . $name),
        };
    }

    private function counterTax(?DocData $counter, string $rate): float
    {
        if ($counter === null || $counter->tax === null) {
            return 0.0;
        }

        return $counter->tax[$rate] ?? 0.0;
    }

    /**
     * @return PrintLine[]
     */
    private function resolveTemplateLines(): array
    {
        $lines = [];
        foreach ($this->printTemplate->templateItems ?? [] as $item) {
            if ($item->printLine !== null) {
                $lines[] = new PrintLine($item->printLine);
            }
        }
        if ($lines !== []) {
            return $lines;
        }

        foreach ($this->buildPrintLines() as $line) {
            $lines[] = new PrintLine($line);
        }

        return $lines;
    }

    /**
     * @return LocalCheckResult[]
     */
    private function resolveMarkingLocalCheckResults(): array
    {
        $out = [];
        foreach ($this->markingVerify->localCheckResults ?? [] as $result) {
            $out[] = new LocalCheckResult($result);
        }

        return $out;
    }

}
