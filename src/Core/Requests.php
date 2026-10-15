<?php

declare(strict_types=1);

namespace Skkm\Connector\Core;

use Skkm\Connector\Dto\Correction105Taxes;
use Skkm\Connector\Dto\CorrectionData;
use Skkm\Connector\Dto\Customer;
use Skkm\Connector\Dto\ElectronicPayment;
use Skkm\Connector\Dto\Enums\BarcodeType;
use Skkm\Connector\Dto\Enums\CheckType;
use Skkm\Connector\Dto\Enums\CorrectionTypes;
use Skkm\Connector\Dto\Enums\LineStyle;
use Skkm\Connector\Dto\Enums\MeasureOfQuantity;
use Skkm\Connector\Dto\Enums\PictureAlignment;
use Skkm\Connector\Dto\Enums\PrintAlignment;
use Skkm\Connector\Dto\Enums\PrintFont;
use Skkm\Connector\Dto\Enums\PrintLineType;
use Skkm\Connector\Dto\Enums\SignCalculationObject;
use Skkm\Connector\Dto\Enums\SignMethodCalculation;
use Skkm\Connector\Dto\Enums\TaxRate;
use Skkm\Connector\Dto\Money;
use Skkm\Connector\Dto\OperationalAttribute;
use Skkm\Connector\Dto\Positions\Agent;
use Skkm\Connector\Dto\Positions\BarcodeLine;
use Skkm\Connector\Dto\Positions\FiscalLine;
use Skkm\Connector\Dto\Positions\Industry;
use Skkm\Connector\Dto\Positions\PictureLine;
use Skkm\Connector\Dto\Positions\SeparatorLine;
use Skkm\Connector\Dto\Positions\TextLine;
use Skkm\Connector\Dto\Positions\Vendor;
use Skkm\Connector\Dto\Results\Picture;
use Skkm\Connector\Dto\Results\PrintFormBarcode;
use Skkm\Connector\Dto\Templates\CheckTemplateDocument;
use Skkm\Connector\Dto\Templates\PrintLine;
use Skkm\Connector\Dto\Templates\PrintTemplate;
use Skkm\Connector\Dto\Templates\TemplateItem;
use Skkm\Connector\Dto\UserAttribute;
use Skkm\Connector\Support\SlipTextParser;

/**
 * Сборка тела запросов из входных свойств
 */
trait Requests
{
    /**
     * Касса и кассир — базовые поля любого кассового документа.
     *
     * @return array<string,mixed>
     */
    private function fillBase(): array
    {
        $cashier = [];
        if ($this->cashierName !== '') {
            $cashier['Name'] = $this->cashierName;
        }
        if ($this->cashierVatin !== '') {
            $cashier['Vatin'] = $this->cashierVatin;
        }

        return [
            'DeviceName' => $this->deviceName,
            'Cashier' => $cashier !== [] ? $cashier : null,
        ];
    }

    /** Тип чека как int для тела запроса. */
    private function paymentTypeValue(): int
    {
        return $this->paymentType->value;
    }

    /** Код СНО как int для тела запроса. */
    private function taxVariantValue(): int
    {
        return $this->taxVariant->value;
    }

    /** Значение enum как int (или null) для тела запроса. */
    private static function enumInt(?\BackedEnum $value): ?int
    {
        return $value === null ? null : (int) $value->value;
    }

    /**
     * Тело обычного чека (POST check / check/async).
     *
     * @return array<string,mixed>
     */
    private function checkBody(): array
    {
        return array_merge($this->fillBase(), [
            'PaymentType' => $this->paymentTypeValue(),
            'TaxVariant' => $this->taxVariantValue(),
            'Customer' => $this->buildCustomer(),
            'SenderEmail' => $this->senderEmail,
            'SaleAddress' => $this->saleAddress,
            'SaleLocation' => $this->saleLocation,
            'AgentSign' => self::enumInt($this->agentSign),
            'AgentData' => $this->buildAgent(),
            'Vendor' => $this->buildVendor(),
            'Positions' => $this->buildPositions(),
            'Payments' => $this->buildPaymentsArray(),
            'ElectronicPaymentInfo' => $this->buildElectronicPayments(),
            'TextBefore' => $this->textBefore,
            'TextAfter' => $this->textAfter,
            'Electronically' => $this->isElectronically,
            'OperationalAttribute' => $this->buildOperational(),
            'IndustryAttribute' => $this->buildIndustry(),
            'UserAttribute' => $this->buildUser(),
            'TimeZone' => self::enumInt($this->timeZone),
            // В C#: true либо null (не false), чтобы не слать признак без нужды.
            'OperationOnline' => $this->isOperationOnline ? true : null,
            'AdditionalAttribute' => $this->additionalAttribute,
        ]);
    }

    /**
     * Оплаты чека из плоских полей.
     *
     * @return array<string,mixed>
     */
    private function buildPaymentsArray(): array
    {
        return [
            'Cash' => Money::val($this->cash),
            'ElectronicPayment' => Money::val($this->electronicPayment),
            'AdvancePayment' => Money::val($this->advancePayment),
            'Credit' => Money::val($this->credit),
            'CashProvision' => Money::val($this->cashProvision),
        ];
    }

    /**
     * Покупатель из плоских полей (null, если ничего не задано).
     *
     * @return array<string,mixed>|null
     */
    private function buildCustomer(): ?array
    {
        if (!self::anyFilled(
            $this->customerInfo, $this->customerVatin, $this->customerEmail, $this->customerPhone,
            $this->customerDateOfBirth, $this->customerCitizenship, $this->customerDocumentTypeCode,
            $this->customerDocumentData, $this->customerAddress
        )) {
            return null;
        }

        return (new Customer(
            info: $this->customerInfo,
            vatin: $this->customerVatin,
            email: $this->customerEmail,
            phone: $this->customerPhone,
            dateOfBirth: $this->customerDateOfBirth,
            citizenship: $this->customerCitizenship,
            documentTypeCode: $this->customerDocumentTypeCode,
            documentData: $this->customerDocumentData,
            address: $this->customerAddress,
        ))->toArray();
    }

    /**
     * Данные агента из плоских полей (null, если ничего не задано).
     *
     * @return array<string,mixed>|null
     */
    private function buildAgent(): ?array
    {
        if ($this->payingAgentOperation === ''
            && ($this->payingAgentPhone === null || $this->payingAgentPhone === [])
            && ($this->receivePaymentsOperatorPhone === null || $this->receivePaymentsOperatorPhone === [])
            && ($this->moneyTransferOperatorPhone === null || $this->moneyTransferOperatorPhone === [])
            && $this->moneyTransferOperatorName === ''
            && $this->moneyTransferOperatorAddress === ''
            && $this->moneyTransferOperatorVatin === ''
        ) {
            return null;
        }

        return (new Agent(
            payingAgentOperation: $this->payingAgentOperation !== '' ? $this->payingAgentOperation : null,
            payingAgentPhone: $this->payingAgentPhone,
            receivePaymentsOperatorPhone: $this->receivePaymentsOperatorPhone,
            moneyTransferOperatorPhone: $this->moneyTransferOperatorPhone,
            moneyTransferOperatorName: $this->moneyTransferOperatorName !== '' ? $this->moneyTransferOperatorName : null,
            moneyTransferOperatorAddress: $this->moneyTransferOperatorAddress !== '' ? $this->moneyTransferOperatorAddress : null,
            moneyTransferOperatorVatin: $this->moneyTransferOperatorVatin !== '' ? $this->moneyTransferOperatorVatin : null,
        ))->toArray();
    }

    /**
     * Данные поставщика из плоских полей (null, если ничего не задано).
     *
     * @return array<string,mixed>|null
     */
    private function buildVendor(): ?array
    {
        if ($this->vendorName === '' && $this->vendorVatin === ''
            && ($this->vendorPhones === null || $this->vendorPhones === [])
        ) {
            return null;
        }

        return (new Vendor(
            name: $this->vendorName !== '' ? $this->vendorName : null,
            phones: $this->vendorPhones,
            vatin: $this->vendorVatin !== '' ? $this->vendorVatin : null,
        ))->toArray();
    }

    /**
     * Отраслевой реквизит из плоских полей (null, если ничего не задано).
     *
     * @return array<string,mixed>|null
     */
    private function buildIndustry(): ?array
    {
        if ($this->industryIdentifierFoiv === '' && $this->industryAttributeDocumentDate === ''
            && $this->industryAttributeDocumentNumber === '' && $this->industryAttributeValue === ''
        ) {
            return null;
        }

        return (new Industry(
            identifierFoiv: $this->industryIdentifierFoiv !== '' ? $this->industryIdentifierFoiv : null,
            documentDate: $this->industryAttributeDocumentDate !== '' ? $this->industryAttributeDocumentDate : null,
            documentNumber: $this->industryAttributeDocumentNumber !== '' ? $this->industryAttributeDocumentNumber : null,
            attributeValue: $this->industryAttributeValue !== '' ? $this->industryAttributeValue : null,
        ))->toArray();
    }

    /**
     * Операционный реквизит из плоских полей (null, если ничего не задано).
     *
     * @return array<string,mixed>|null
     */
    private function buildOperational(): ?array
    {
        if ($this->operationalAttributeDateTime === '' && $this->operationalAttributeOperationId === null
            && $this->operationalAttributeData === ''
        ) {
            return null;
        }

        return (new OperationalAttribute(
            dateTime: $this->operationalAttributeDateTime !== '' ? $this->operationalAttributeDateTime : null,
            operationId: $this->operationalAttributeOperationId,
            operationData: $this->operationalAttributeData !== '' ? $this->operationalAttributeData : null,
        ))->toArray();
    }

    /**
     * Пользовательский реквизит из плоских полей (null, если ничего не задано).
     *
     * @return array<string,mixed>|null
     */
    private function buildUser(): ?array
    {
        if ($this->userAttributeName === '' && $this->userAttributeValue === '') {
            return null;
        }

        return (new UserAttribute(
            name: $this->userAttributeName !== '' ? $this->userAttributeName : null,
            value: $this->userAttributeValue !== '' ? $this->userAttributeValue : null,
        ))->toArray();
    }

    /**
     * Данные коррекции из плоских полей.
     *
     * @return array<string,mixed>
     */
    private function buildCorrectionData(): array
    {
        return (new CorrectionData(
            type: $this->correctionType,
            description: $this->correctionDescription,
            date: $this->correctionDate,
            number: $this->correctionNumber,
        ))->toArray();
    }

    /** @param mixed ...$values */
    private static function anyFilled(...$values): bool
    {
        foreach ($values as $v) {
            if ($v !== null && $v !== '') {
                return true;
            }
        }

        return false;
    }

    /**
     * Позиции чека в модель запроса. Каждая позиция сама отдаёт свою обёртку
     * (FiscalString / TextString / Barcode / SeparatorLine / Picture).
     *
     * @return list<array<string,mixed>>
     */
    private function buildPositions(): array
    {
        $result = [];
        foreach ($this->positions as $position) {
            $result[] = $position->toApiPosition();
        }

        return $result;
    }

    /**
     * @return list<array<string,mixed>>|null
     */
    private function buildElectronicPayments(): ?array
    {
        if ($this->electronicPayments !== []) {
            $result = [];
            foreach ($this->electronicPayments as $payment) {
                $result[] = $payment->toArray();
            }

            return $result;
        }

        // Одна безналичная оплата из плоских полей.
        $amount = Money::val($this->electronicPaymentAmount);
        if (($amount === null || $amount === 0 || $amount === 0.0)
            && $this->electronicPaymentIdentifiers === ''
            && $this->electronicPaymentAdditionalInformation === ''
        ) {
            return null;
        }

        return [
            (new ElectronicPayment(
                amount: $this->electronicPaymentAmount,
                paymentMethod: $this->electronicPaymentMethod,
                identifiers: $this->electronicPaymentIdentifiers !== '' ? $this->electronicPaymentIdentifiers : null,
                additionalInformation: $this->electronicPaymentAdditionalInformation !== '' ? $this->electronicPaymentAdditionalInformation : null,
            ))->toArray(),
        ];
    }

    /**
     * Тело чека коррекции ФФД 1.2 (обычный чек + CorrectionData).
     *
     * @return array<string,mixed>
     */
    private function correction120Body(): array
    {
        return array_merge($this->checkBody(), [
            'CorrectionData' => $this->buildCorrectionData(),
        ]);
    }

    /**
     * Тело чека коррекции ФФД 1.05.
     *
     * @return array<string,mixed>
     */
    private function correction105Body(): array
    {
        $taxes = (new Correction105Taxes(
            sumTax0: $this->correctionSumTax0,
            sumTax5: $this->correctionSumTax5,
            sumTax7: $this->correctionSumTax7,
            sumTax10: $this->correctionSumTax10,
            sumTax18: $this->correctionSumTax18,
            sumTax20: $this->correctionSumTax20,
            sumTax22: $this->correctionSumTax22,
            sumTaxNone: $this->correctionSumTaxNone,
            sumTax105: $this->correctionSumTax105,
            sumTax107: $this->correctionSumTax107,
            sumTax110: $this->correctionSumTax110,
            sumTax118: $this->correctionSumTax118,
            sumTax120: $this->correctionSumTax120,
            sumTax122: $this->correctionSumTax122,
        ))->toArray();

        return array_merge($this->fillBase(), [
            'PaymentType' => $this->paymentTypeValue(),
            'TaxVariant' => $this->taxVariantValue(),
            'Payments' => $this->buildPaymentsArray(),
            'AdditionalAttribute' => $this->additionalAttribute,
            'CorrectionData' => $this->buildCorrectionData(),
        ], $taxes);
    }

    /**
     * Тело внесения/выемки наличных.
     *
     * @return array<string,mixed>
     */
    private function cashBody(): array
    {
        return array_merge($this->fillBase(), [
            'Sum' => Money::val($this->cashAmount),
        ]);
    }

    /**
     * Тело слипа: текст с разметкой → строки документа.
     *
     * @return array<string,mixed>
     */
    private function slipBody(): array
    {
        return array_merge($this->fillBase(), [
            'Positions' => SlipTextParser::parse($this->textForPrint),
        ]);
    }

    /**
     * Тело создания/изменения шаблона печати: имя, тип и строки из addText/addBarcode/….
     *
     * @return array<string,mixed>
     */
    private function templateBody(): array
    {
        $items = [];
        foreach ($this->buildPrintLines() as $line) {
            $items[] = (new TemplateItem($line))->toArray();
        }

        return [
            'Name' => $this->templateName,
            'Type' => self::enumInt($this->templateType),
            'TemplateItems' => $items,
        ];
    }

    /**
     * Тело создания/изменения шаблона чека из текущего состояния чека.
     *
     * @return array<string,mixed>
     */
    private function checkTemplateBody(?string $name = null): array
    {
        if ($name !== null && $name !== '') {
            $this->templateName = $name;
        }

        $check = $this->checkBody();

        return [
            'Name' => $this->templateName,
            'Document' => [
                'PaymentType' => $check['PaymentType'],
                'TaxVariant' => $check['TaxVariant'],
                'Customer' => $check['Customer'],
                'SenderEmail' => $check['SenderEmail'],
                'SaleAddress' => $check['SaleAddress'],
                'SaleLocation' => $check['SaleLocation'],
                'Positions' => $check['Positions'],
                'Payments' => $check['Payments'],
                'ElectronicPaymentInfo' => $check['ElectronicPaymentInfo'],
                'Electronically' => $check['Electronically'],
                'OperationalAttribute' => $check['OperationalAttribute'],
                'IndustryAttribute' => $check['IndustryAttribute'],
                'UserAttribute' => $check['UserAttribute'],
                'TimeZone' => $check['TimeZone'],
                'OperationOnline' => $check['OperationOnline'] ?? false,
                'AdditionalAttribute' => $check['AdditionalAttribute'],
                'CorrectionData' => $this->hasCorrectionData() ? $this->buildCorrectionData() : null,
            ],
        ];
    }

    private function hasCorrectionData(): bool
    {
        return trim($this->correctionDescription) !== ''
            || trim($this->correctionNumber) !== ''
            || ($this->correctionDate !== '' && $this->correctionDate !== date('Y-m-d'))
            || $this->correctionType !== CorrectionTypes::Самостоятельно;
    }

    /**
     * Тело фискализации из плоских полей.
     *
     * @return array<string,mixed>
     */
    private function fiscalizationBody(): array
    {
        $taxation = [];
        foreach ($this->fiscalizationTaxationSystems as $sno) {
            $taxation[] = (int) $sno->value;
        }
        $agents = [];
        foreach ($this->fiscalizationAgentTypes as $agent) {
            $agents[] = (int) $agent->value;
        }

        return array_merge($this->fillBase(), [
            'RnNumber' => $this->fiscalizationRnNumber,
            'TaxationSystems' => $taxation !== [] ? implode(',', $taxation) : null,
            'Vatin' => $this->fiscalizationVatin,
            'CompanyName' => $this->fiscalizationCompanyName,
            'Fn' => $this->fiscalizationFn,
            'FfdVersionKkt' => $this->fiscalizationFfdVersionKkt,
            'FfdVersionFn' => $this->fiscalizationFfdVersionFn,
            'RegistrationLabelCodes' => $this->fiscalizationRegistrationLabelCodes,
            'OfdAddress' => $this->fiscalizationOfdAddress,
            'OfdPort' => $this->fiscalizationOfdPort,
            'AutomaticNumber' => $this->fiscalizationAutomaticNumber,
            'SenderEmail' => $this->fiscalizationSenderEmail,
            'ReasonCode' => self::enumInt($this->fiscalizationReasonCode),
            'IsmHost' => $this->fiscalizationIsmHost,
            'IsmPort' => $this->fiscalizationIsmPort,
            'FnsUrl' => $this->fiscalizationFnsUrl,
            'OfdVatin' => $this->fiscalizationOfdVatin,
            'OfdName' => $this->fiscalizationOfdName,
            'AgentTypes' => $agents !== [] ? implode(',', $agents) : null,
            'IsBsoSign' => $this->fiscalizationIsBsoSign,
            'IsMarking' => $this->fiscalizationIsMarking,
            'IsPawnshop' => $this->fiscalizationIsPawnshop,
            'IsAssurance' => $this->fiscalizationIsAssurance,
            'IsAutomatic' => $this->fiscalizationIsAutomatic,
            'IsVending' => $this->fiscalizationIsVending,
            'IsAutomaticPrinter' => $this->fiscalizationIsAutomaticPrinter,
            'IsOnline' => $this->fiscalizationIsOnline,
            'IsLottery' => $this->fiscalizationIsLottery,
            'IsGambling' => $this->fiscalizationIsGambling,
            'IsExcisable' => $this->fiscalizationIsExcisable,
            'IsService' => $this->fiscalizationIsService,
            'IsEncrypted' => $this->fiscalizationIsEncrypted,
            'IsOffline' => $this->fiscalizationIsOffline,
            'IsCateringServices' => $this->fiscalizationIsCateringServices,
            'IsWholesaleTrade' => $this->fiscalizationIsWholesaleTrade,
        ]);
    }

    /**
     * Тело запроса проверки кода маркировки (RequestKM).
     *
     * @return array<string,mixed>
     */
    private function requestKmBody(): array
    {
        return [
            'DeviceName' => $this->deviceName,
            'RequestKM' => [
                'Guid' => $this->requestKmGuid,
                'NotSendToServer' => $this->notSendToServer,
                'WaitForResult' => $this->waitForResult,
                'MarkingCode' => $this->markingCode,
                'PlannedStatus' => self::enumInt($this->plannedStatus),
                'Quantity' => Money::val($this->markingQuantity),
                'MeasureOfQuantity' => self::enumInt($this->measureOfQuantity),
                'FractionalQuantityNumerator' => $this->fractionalQuantityNumerator > 0 ? $this->fractionalQuantityNumerator : null,
                'FractionalQuantityDenominator' => $this->fractionalQuantityDenominator > 0 ? $this->fractionalQuantityDenominator : null,
            ],
        ];
    }

    /**
     * Тело запроса проверки кодов маркировки через внешний сервис.
     *
     * @return array<string,mixed>
     */
    private function markingCodesBody(): array
    {
        return [
            'DeviceName' => $this->deviceName,
            'Codes' => array_values($this->markingCodes),
        ];
    }

    /**
     * Тело загрузки картинки.
     *
     * @return array<string,mixed>
     */
    private function uploadPictureBody(string $base64, string $pictureName): array
    {
        return [
            'DeviceName' => $this->deviceName,
            'PictureName' => $pictureName,
            'Base64' => $base64,
            'Alignment' => self::enumInt($this->pictureAlignment),
        ];
    }

    private const VALIDATION_ERROR_CODE = -1;

    private function validateCheck(): bool
    {
        if (trim($this->deviceName) === '') {
            return $this->failValidation('Не указано имя кассы.');
        }

        return $this->validatePositions();
    }

    private function validateCorrection120(): bool
    {
        if (trim($this->deviceName) === '') {
            return $this->failValidation('Не указано имя кассы.');
        }
        if (!$this->isCorrectionType($this->paymentType)) {
            return $this->failValidation(
                "Тип операции {$this->paymentType->name} не является чеком коррекции. Ожидается CorrectionSale, CorrectionSaleReturn, CorrectionPurchase или CorrectionPurchaseReturn.",
            );
        }

        return $this->validatePositions();
    }

    private function validateCorrection105(): bool
    {
        if (trim($this->deviceName) === '') {
            return $this->failValidation('Не указано имя кассы.');
        }
        if (!$this->isCorrectionType($this->paymentType)) {
            return $this->failValidation(
                "Тип операции {$this->paymentType->name} не является чеком коррекции. Ожидается CorrectionSale, CorrectionSaleReturn, CorrectionPurchase или CorrectionPurchaseReturn.",
            );
        }

        return true;
    }

    private function isCorrectionType(CheckType $type): bool
    {
        return $type === CheckType::CorrectionSale
            || $type === CheckType::CorrectionSaleReturn
            || $type === CheckType::CorrectionPurchase
            || $type === CheckType::CorrectionPurchaseReturn;
    }

    private function validatePositions(): bool
    {
        $fiscalCount = 0;
        $number = 0;
        foreach ($this->positions as $position) {
            $number++;
            if (!$position instanceof FiscalLine) {
                continue;
            }
            $fiscalCount++;
            if (trim($position->name) === '') {
                return $this->failValidation("Не заполнено наименование товара в позиции №{$number} (FiscalLine.Name).");
            }
            $qty = Money::val($position->quantity);
            if ($qty !== null && $qty == 0.0) {
                // Нулевое количество автоматически заменяется на единицу.
                $position->quantity = 1;
                $qty = 1.0;
            }
            if ($qty === null || $qty < 0) {
                return $this->failValidation("Количество товара в позиции №{$number} должно быть больше нуля (FiscalLine.Quantity).");
            }
            if ($position->signMethodCalculation === null) {
                return $this->failValidation("Не указан признак способа расчёта в позиции №{$number} (FiscalLine.SignMethodCalculation)");
            }
            if ($position->signCalculationObject === null) {
                return $this->failValidation("Не указан признак предмета расчёта в позиции №{$number} (FiscalLine.SignCalculationObject)");
            }
        }

        if ($fiscalCount === 0) {
            return $this->failValidation('В чеке нет ни одной фискальной строки');
        }

        return true;
    }

    private function validateTemplate(): bool
    {
        if (!$this->validateTemplateName($this->templateName, 'шаблона печати')) {
            return false;
        }
        foreach ($this->positions as $position) {
            if (!$position instanceof FiscalLine) {
                return true;
            }
        }

        return $this->failValidation('В шаблоне печати нет ни одной строки');
    }

    private function validateCheckTemplate(string $name): bool
    {
        return $this->validateTemplateName($name, 'шаблона чека') && $this->validatePositions();
    }

    private function validateTemplateName(string $name, string $kind): bool
    {
        if (trim($name) === '') {
            return $this->failValidation("Не указано имя {$kind} (TemplateName).");
        }
        if (preg_match('/\s/u', $name) === 1) {
            return $this->failValidation("Имя {$kind} «{$name}» содержит пробелы — сервер такое имя не примет.");
        }

        return true;
    }

    private function failValidation(string $message): bool
    {
        $this->ok = false;
        $this->errorCode = self::VALIDATION_ERROR_CODE;
        $this->errorDescription = $message;
        $this->lastResult = null;
        $this->fiscalResult = null;

        return false;
    }

    /**
     * Читает BMP/PNG и кодирует в Base64. При ошибке заполняет ok/errorCode.
     */
    private function loadPicture(string $filePath, string &$base64): bool
    {
        $base64 = '';
        if (trim($filePath) === '' || !is_file($filePath)) {
            return $this->failValidation("Файл изображения не найден: «{$filePath}».");
        }

        $bytes = @file_get_contents($filePath);
        if ($bytes === false) {
            return $this->failValidation('Не удалось прочитать файл изображения.');
        }
        if (!$this->isPngOrBmp($bytes)) {
            return $this->failValidation('Файл не является изображением BMP или PNG.');
        }

        $base64 = base64_encode($bytes);

        return true;
    }

    private function isPngOrBmp(string $bytes): bool
    {
        if (strlen($bytes) >= 2 && $bytes[0] === 'B' && $bytes[1] === 'M') {
            return true;
        }

        return strlen($bytes) >= 8
            && $bytes[0] === "\x89"
            && $bytes[1] === 'P'
            && $bytes[2] === 'N'
            && $bytes[3] === 'G'
            && $bytes[4] === "\x0D"
            && $bytes[5] === "\x0A"
            && $bytes[6] === "\x1A"
            && $bytes[7] === "\x0A";
    }

    /**
     * Позиции в строки печатного шаблона (фискальные строки пропускаются).
     *
     * @return PrintLine[]
     */
    private function buildPrintLines(): array
    {
        $lines = [];
        foreach ($this->positions as $position) {
            $line = $this->toPrintLine($position);
            if ($line !== null) {
                $lines[] = $line;
            }
        }

        return $lines;
    }

    private function toPrintLine(mixed $position): ?PrintLine
    {
        if ($position instanceof TextLine) {
            return new PrintLine(
                type: PrintLineType::Text,
                line: $position->text,
                lineRight: $position->lineRight,
                alignment: $position->alignment ?? PrintAlignment::Left,
                font: $position->font ?? PrintFont::Normal,
                wrap: $position->wrap,
            );
        }
        if ($position instanceof SeparatorLine) {
            return new PrintLine(
                type: PrintLineType::Separator,
                separatorLine: $position,
            );
        }
        if ($position instanceof BarcodeLine) {
            return new PrintLine(
                type: PrintLineType::Barcode,
                alignment: $position->alignment ?? PrintAlignment::Center,
                barcode: new PrintFormBarcode(
                    type: $position->type,
                    value: $position->barcode,
                    height: $position->height,
                    barWidth: $position->barWidth,
                    printText: $position->printText,
                ),
            );
        }
        if ($position instanceof PictureLine) {
            return new PrintLine(
                type: PrintLineType::Picture,
                alignment: match ($position->alignment) {
                    PictureAlignment::Left => PrintAlignment::Left,
                    PictureAlignment::Right => PrintAlignment::Right,
                    default => PrintAlignment::Center,
                },
                picture: new Picture(
                    pictureName: null,
                    alignment: $position->alignment,
                    pictureBase64: $position->value,
                    width: $position->width,
                    height: $position->height,
                ),
            );
        }

        return null;
    }

    private function restorePositionsFromPrintLines(PrintTemplate $template): void
    {
        $this->positions = [];
        foreach ($template->templateItems as $item) {
            $line = $item->printLine;
            if ($line === null) {
                continue;
            }
            match ($line->type) {
                PrintLineType::Separator => $this->addSeparatorLine($line->separatorLine->lineStyle ?? LineStyle::Solid),
                PrintLineType::Barcode => $this->restoreBarcode($line),
                PrintLineType::Picture => $this->restorePicture($line),
                default => ($line->lineRight ?? '') !== ''
                    ? $this->addTextColumns((string) ($line->line ?? ''), (string) $line->lineRight, $line->font)
                    : $this->addText((string) ($line->line ?? ''), $line->font, $line->alignment),
            };
        }
    }

    private function restoreBarcode(PrintLine $line): void
    {
        $barcode = $line->barcode;
        if ($barcode === null) {
            return;
        }

        $type = $barcode->type instanceof BarcodeType ? $barcode->type : BarcodeType::QR;
        $this->addBarcode(
            $type,
            (string) ($barcode->value ?? ''),
            $line->alignment,
            $barcode->height,
            $barcode->barWidth,
            $barcode->printText,
        );
    }

    private function restorePicture(PrintLine $line): void
    {
        $picture = $line->picture;
        if ($picture === null) {
            return;
        }

        $this->addPictureBase64(
            (string) ($picture->pictureBase64 ?? ''),
            $picture->alignment,
            $picture->width ?? 0,
            $picture->height ?? 0,
        );
    }

    private function restoreCheckFromTemplate(CheckTemplateDocument $document): void
    {
        $this->paymentType = $document->paymentType;
        $this->taxVariant = $document->taxVariant;
        $this->isElectronically = $document->electronically;
        $this->isOperationOnline = $document->operationOnline;
        $this->timeZone = $document->timeZone;
        if ($document->additionalAttribute !== '') {
            $this->additionalAttribute = $document->additionalAttribute;
        }

        if ($document->payments !== null) {
            $this->cash = $document->payments->cash;
            $this->electronicPayment = $document->payments->electronic;
            $this->advancePayment = $document->payments->prePaid;
            $this->credit = $document->payments->credit;
            $this->cashProvision = $document->payments->barter;
        }

        if ($document->correctionData !== null) {
            $this->correctionType = $document->correctionData->type;
            $this->correctionDescription = $document->correctionData->description;
            $this->correctionDate = $document->correctionData->date;
            $this->correctionNumber = $document->correctionData->number;
        }

        $this->positions = [];
        foreach ($document->checkItems as $item) {
            if (!$item->isFiscal && trim((string) $item->name) === '') {
                continue;
            }

            $line = $this->addPosition(
                (string) ($item->name ?? ''),
                $item->quantity > 0 ? $item->quantity : 1,
                $item->sum,
                self::taxRateFromValue($item->taxValue),
                SignCalculationObject::tryFrom($item->itemType),
                SignMethodCalculation::tryFrom($item->paymentMode),
            );
            $line->price = $item->price;
            $line->taxSum = $item->taxSum;
            if ($item->department !== null) {
                $line->department = $item->department;
            }
            if ($item->exciseAmount !== null) {
                $line->exciseAmount = $item->exciseAmount;
            }
            $line->measureOfQuantity = $item->measureOfQuantity;
            $line->additionalAttribute = $item->additionalAttribute;
            $line->markingCode = $item->markingCode();
            $line->productCode = $item->productCode;
        }
    }

    private static function taxRateFromValue(int $value): TaxRate
    {
        return match ($value) {
            0 => TaxRate::Vat0,
            5 => TaxRate::Vat5,
            7 => TaxRate::Vat7,
            10 => TaxRate::Vat10,
            18, 20 => TaxRate::Vat20,
            22 => TaxRate::Vat22,
            105 => TaxRate::Vat5_105,
            107 => TaxRate::Vat7_107,
            110 => TaxRate::Vat10_110,
            120 => TaxRate::Vat20_120,
            122 => TaxRate::Vat22_122,
            default => TaxRate::None,
        };
    }
}
