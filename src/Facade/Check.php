<?php

declare(strict_types=1);

namespace Skkm\Connector\Facade;

use Skkm\Connector\Dto\Enums\CheckType;
use Skkm\Connector\Dto\Enums\CorrectionTypes;
use Skkm\Connector\Dto\Enums\DeviceClass;
use Skkm\Connector\Dto\Enums\TaxSystem;
use Skkm\Connector\Dto\Results\CheckDocument;

/**
 * Плоское представление одного чека из списка.
 * Обёртка только для чтения поверх CheckDocument: разворачивает под-объекты
 * (DocumentHeader/QrData/Payments/…) в плоские свойства.
 */
final class Check
{
    // Прямые поля документа
    public readonly ?string $docId;
    public readonly CheckType $taskType;
    public readonly int $docNumber;
    public readonly int $docNumberInShift;
    public readonly int $shiftNumber;
    public readonly ?string $fiscalSign;
    public readonly ?string $fn;
    public readonly ?string $fiscalDate;
    public readonly ?string $date;
    public readonly float $sum;
    public readonly float $change;
    public readonly ?float $cashSum;
    public readonly int $drawerNumber;
    public readonly TaxSystem $taxType;
    public readonly bool $isFiscal;
    public readonly bool $isElectronically;
    public readonly bool $isOperationOnline;
    public readonly bool $isProcessed;
    public readonly bool $isReplaceTax;
    public readonly bool $isTrustedInFn;
    public readonly ?string $clientContact;
    public readonly int $timeZone;
    public readonly ?string $additionalAttribute;
    public readonly ?string $cashierName;
    public readonly ?string $cashierVatin;
    public readonly ?string $saleAddress;
    public readonly ?string $saleLocation;
    public readonly ?string $ffdVersion;
    public readonly ?string $tlv;
    public readonly ?string $deviceName;
    public readonly ?string $terminalId;
    public readonly ?string $poolId;
    public readonly int $resultCode;
    public readonly ?string $resultDescription;
    public readonly ?string $serverVersion;
    public readonly int $anullatesCount;
    public readonly ?string $senderEmail;

    // Суммы НДС по ставкам
    public readonly float $taxSum0;
    public readonly float $taxSum5;
    public readonly float $taxSum7;
    public readonly float $taxSum10;
    public readonly float $taxSum18;
    public readonly float $taxSum20;
    public readonly float $taxSum22;
    public readonly float $taxSumNone;
    public readonly float $taxSum105;
    public readonly float $taxSum107;
    public readonly float $taxSum110;
    public readonly float $taxSum118;
    public readonly float $taxSum120;
    public readonly float $taxSum122;

    // DocumentHeader
    public readonly ?string $organizationInfo;
    public readonly ?string $organizationVatin;
    public readonly ?string $ofdName;
    public readonly ?string $ofdVatin;
    public readonly ?string $rnNumber;
    public readonly ?string $fnsUrl;

    // QrData
    public readonly ?string $qrDataDate;
    public readonly float $qrDataAmount;
    public readonly ?string $qrDataFn;
    public readonly int $qrDataFd;
    public readonly ?string $qrDataFp;
    public readonly int $qrDataN;

    // Payments
    public readonly float $paymentsCash;
    public readonly float $paymentsElectronic;
    public readonly float $paymentsPrePaid;
    public readonly float $paymentsCredit;
    public readonly float $paymentsBarter;

    // CustomerDetail
    public readonly ?string $customerDetailInfo;
    public readonly ?string $customerDetailInn;
    public readonly ?string $customerDetailEmail;
    public readonly ?string $customerDetailPhone;
    public readonly ?string $customerDetailDateOfBirth;
    public readonly ?string $customerDetailCitizenship;
    public readonly ?int $customerDetailDocumentTypeCode;
    public readonly ?string $customerDetailDocumentData;
    public readonly ?string $customerDetailAddress;

    // OfdStatus
    public readonly bool $ofdStatusIsCompleted;
    public readonly bool $ofdStatusIsConnectedOFD;
    public readonly bool $ofdStatusIsExistDocsToSend;
    public readonly int $ofdStatusDocumentsCount;
    public readonly int $ofdStatusFirstDocumentNumber;
    public readonly ?string $ofdStatusFirstDocumentDate;
    public readonly bool $ofdStatusIsOfdMessageRead;
    public readonly bool $ofdStatusIsWaitRequestFromOFD;
    public readonly bool $ofdStatusIsExistCommandFromOFD;
    public readonly bool $ofdStatusIsConnectionParametersChanged;
    public readonly bool $ofdStatusIsWaitingForResponseToCommandFromOFD;

    // DeviceInfo
    public readonly ?string $deviceModel;
    public readonly ?string $deviceModelName;
    public readonly ?string $deviceSerialNumber;
    public readonly ?string $deviceFirmwareVersion;
    public readonly ?string $deviceConfigurationVersion;
    public readonly ?string $deviceFfdVersion;
    public readonly ?string $deviceFnFfdVersion;
    public readonly ?DeviceClass $deviceClass;
    public readonly int $deviceTimeZone;
    public readonly bool $deviceIsFiscal;

    // CorrectionData
    public readonly CorrectionTypes $correctionDataType;
    public readonly ?string $correctionDataDescription;
    public readonly ?string $correctionDataDate;
    public readonly ?string $correctionDataNumber;

    // Позиции и строки печатной формы
    public readonly int $itemsCount;
    /**
     * Позиции чека.
     *
     * @var \Skkm\Connector\Dto\Results\CheckItem[]
     */
    public readonly array $items;
    public readonly int $linesCount;
    /**
     * Строки печатной формы документа (плоские обёртки).
     *
     * @var PrintLine[]
     */
    public readonly array $lines;

    public function __construct(CheckDocument $d)
    {
        $this->docId = $d->docId;
        $this->taskType = $d->taskType;
        $this->docNumber = $d->docNumber;
        $this->docNumberInShift = $d->docNumberInShift;
        $this->shiftNumber = $d->shiftNumber;
        $this->fiscalSign = $d->fiscalSign;
        $this->fn = $d->fn;
        $this->fiscalDate = $d->fiscalDate;
        $this->date = $d->date;
        $this->sum = $d->sum;
        $this->change = $d->change;
        $this->cashSum = $d->cashSum;
        $this->drawerNumber = $d->drawerNumber;
        $this->taxType = TaxSystem::tryFrom($d->taxType) ?? TaxSystem::Osn;
        $this->isFiscal = $d->isFiscal;
        $this->isElectronically = $d->electronically;
        $this->isOperationOnline = $d->operationOnline;
        $this->isProcessed = $d->processed;
        $this->isReplaceTax = $d->isReplaceTax;
        $this->isTrustedInFn = $d->trustedInFn;
        $this->clientContact = $d->clientContact;
        $this->timeZone = $d->timeZone;
        $this->additionalAttribute = $d->additionalAttribute;
        $this->cashierName = $d->cashierName;
        $this->cashierVatin = $d->cashierVatin;
        $this->saleAddress = $d->saleAddress;
        $this->saleLocation = $d->saleLocation;
        $this->ffdVersion = $d->ffdVersion;
        $this->tlv = $d->tlv;
        $this->deviceName = $d->deviceName;
        $this->terminalId = $d->terminalId;
        $this->poolId = $d->poolId;
        $this->resultCode = $d->resultCode;
        $this->resultDescription = $d->resultDescription;
        $this->serverVersion = $d->serverVersion;
        $this->anullatesCount = $d->anullatesCount;
        $this->senderEmail = $d->senderEmail;

        $this->taxSum0 = $d->taxSum0;
        $this->taxSum5 = $d->taxSum5;
        $this->taxSum7 = $d->taxSum7;
        $this->taxSum10 = $d->taxSum10;
        $this->taxSum18 = $d->taxSum18;
        $this->taxSum20 = $d->taxSum20;
        $this->taxSum22 = $d->taxSum22;
        $this->taxSumNone = $d->taxSumNone;
        $this->taxSum105 = $d->taxSum105;
        $this->taxSum107 = $d->taxSum107;
        $this->taxSum110 = $d->taxSum110;
        $this->taxSum118 = $d->taxSum118;
        $this->taxSum120 = $d->taxSum120;
        $this->taxSum122 = $d->taxSum122;

        $h = $d->documentHeader;
        $this->organizationInfo = $h?->organizationInfo;
        $this->organizationVatin = $h?->vatin;
        $this->ofdName = $h?->ofdOrganizationName;
        $this->ofdVatin = $h?->ofdVatin;
        $this->rnNumber = $h?->rnNumber;
        $this->fnsUrl = $h?->fnsUrl;

        $q = $d->qrData;
        $this->qrDataDate = $q?->date;
        $this->qrDataAmount = $q !== null ? $q->amount : 0.0;
        $this->qrDataFn = $q?->fn;
        $this->qrDataFd = $q !== null ? $q->fd : 0;
        $this->qrDataFp = $q?->fp;
        $this->qrDataN = $q !== null ? $q->n : 0;

        $p = $d->payments;
        $this->paymentsCash = $p !== null ? $p->cash : 0.0;
        $this->paymentsElectronic = $p !== null ? $p->electronic : 0.0;
        $this->paymentsPrePaid = $p !== null ? $p->prePaid : 0.0;
        $this->paymentsCredit = $p !== null ? $p->credit : 0.0;
        $this->paymentsBarter = $p !== null ? $p->barter : 0.0;

        $c = $d->customerDetail;
        $this->customerDetailInfo = $c?->info;
        $this->customerDetailInn = $c?->inn;
        $this->customerDetailEmail = $c?->email;
        $this->customerDetailPhone = $c?->phone;
        $this->customerDetailDateOfBirth = $c?->dateOfBirth;
        $this->customerDetailCitizenship = $c?->citizenship;
        $this->customerDetailDocumentTypeCode = $c?->documentTypeCode;
        $this->customerDetailDocumentData = $c?->documentData;
        $this->customerDetailAddress = $c?->address;

        $o = $d->ofdStatus;
        $this->ofdStatusIsCompleted = $o !== null ? $o->isCompleted : false;
        $this->ofdStatusIsConnectedOFD = $o !== null ? $o->isConnectedOFD : false;
        $this->ofdStatusIsExistDocsToSend = $o !== null ? $o->isExistDocsToSend : false;
        $this->ofdStatusDocumentsCount = $o !== null ? $o->documentsCount : 0;
        $this->ofdStatusFirstDocumentNumber = $o !== null ? $o->firstDocumentNumber : 0;
        $this->ofdStatusFirstDocumentDate = $o?->firstDocumentDate;
        $this->ofdStatusIsOfdMessageRead = $o !== null ? $o->ofdMessageRead : false;
        $this->ofdStatusIsWaitRequestFromOFD = $o !== null ? $o->isWaitRequestFromOFD : false;
        $this->ofdStatusIsExistCommandFromOFD = $o !== null ? $o->isExistCommandFromOFD : false;
        $this->ofdStatusIsConnectionParametersChanged = $o !== null ? $o->isConnectionParametersChanged : false;
        $this->ofdStatusIsWaitingForResponseToCommandFromOFD = $o !== null ? $o->waitingForResponseToCommandFromOFD : false;

        $dev = $d->deviceInfo;
        $this->deviceModel = $dev?->model;
        $this->deviceModelName = $dev?->modelName;
        $this->deviceSerialNumber = $dev?->serialNumber;
        $this->deviceFirmwareVersion = $dev?->firmwareVersion;
        $this->deviceConfigurationVersion = $dev?->configurationVersion;
        $this->deviceFfdVersion = $dev?->ffdVersion;
        $this->deviceFnFfdVersion = $dev?->fnFfdVersion;
        $this->deviceClass = $dev?->deviceClass;
        $this->deviceTimeZone = $dev !== null ? $dev->timeZone : 0;
        $this->deviceIsFiscal = $dev !== null ? $dev->isFiscal : false;

        $corr = $d->correctionData;
        $this->correctionDataType = $corr !== null ? $corr->type : CorrectionTypes::Самостоятельно;
        $this->correctionDataDescription = $corr?->description;
        $this->correctionDataDate = $corr?->date;
        $this->correctionDataNumber = $corr?->number;

        $this->items = $d->checkItems;
        $this->itemsCount = count($d->checkItems);
        $lines = [];
        foreach ($d->lines as $line) {
            $lines[] = new PrintLine($line);
        }
        $this->lines = $lines;
        $this->linesCount = count($lines);
    }
}
