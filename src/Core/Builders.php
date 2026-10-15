<?php

declare(strict_types=1);

namespace Skkm\Connector\Core;

use Brick\Math\BigDecimal;
use Skkm\Connector\Dto\Enums\BarcodePrintText;
use Skkm\Connector\Dto\Enums\BarcodeType;
use Skkm\Connector\Dto\Enums\CheckType;
use Skkm\Connector\Dto\Enums\CorrectionTypes;
use Skkm\Connector\Dto\Enums\ElectronicPaymentMethod;
use Skkm\Connector\Dto\Enums\KmConfirmationType;
use Skkm\Connector\Dto\Enums\LineStyle;
use Skkm\Connector\Dto\Enums\MarkingPlannedStatus;
use Skkm\Connector\Dto\Enums\MeasureOfQuantity;
use Skkm\Connector\Dto\Enums\PictureAlignment;
use Skkm\Connector\Dto\Enums\PrintAlignment;
use Skkm\Connector\Dto\Enums\PrintFont;
use Skkm\Connector\Dto\Enums\PrintTemplateType;
use Skkm\Connector\Dto\Enums\SignCalculationObject;
use Skkm\Connector\Dto\Enums\SignMethodCalculation;
use Skkm\Connector\Dto\Enums\TaxRate;
use Skkm\Connector\Dto\Enums\TaxSystem;
use Skkm\Connector\Dto\ElectronicPayment;
use Skkm\Connector\Dto\Money;
use Skkm\Connector\Dto\Positions\BarcodeLine;
use Skkm\Connector\Dto\Positions\FiscalLine;
use Skkm\Connector\Dto\Positions\PictureLine;
use Skkm\Connector\Dto\Positions\SeparatorLine;
use Skkm\Connector\Dto\Positions\TextLine;

/**
 * Удобные методы построения чека (как в C#): Clear/NewCheck и билдеры Add*.
 */
trait Builders
{
    /**
     * Очищает входные данные чека/операции и результат прошлого вызова.
     */
    public function clear(): void
    {
        $this->paymentType = CheckType::Sale;
        $this->isElectronically = false;
        $this->isOperationOnline = false;
        $this->timeZone = null;
        $this->textBefore = '';
        $this->textAfter = '';
        $this->saleLocation = '';
        $this->saleAddress = '';
        $this->senderEmail = '';
        $this->additionalAttribute = '';
        $this->positions = [];
        $this->cash = 0;
        $this->electronicPayment = 0;
        $this->advancePayment = 0;
        $this->credit = 0;
        $this->cashProvision = 0;
        $this->electronicPaymentAmount = 0;
        $this->electronicPaymentMethod = ElectronicPaymentMethod::FullPrepayment;
        $this->electronicPaymentIdentifiers = '';
        $this->electronicPaymentAdditionalInformation = '';
        $this->electronicPayments = [];

        $this->customerInfo = null;
        $this->customerVatin = null;
        $this->customerEmail = null;
        $this->customerPhone = null;
        $this->customerDateOfBirth = null;
        $this->customerDocumentTypeCode = null;
        $this->customerDocumentData = null;
        $this->customerCitizenship = null;
        $this->customerAddress = null;

        $this->agentSign = null;
        $this->payingAgentOperation = '';
        $this->payingAgentPhone = null;
        $this->receivePaymentsOperatorPhone = null;
        $this->moneyTransferOperatorPhone = null;
        $this->moneyTransferOperatorName = '';
        $this->moneyTransferOperatorAddress = '';
        $this->moneyTransferOperatorVatin = '';
        $this->vendorName = '';
        $this->vendorPhones = null;
        $this->vendorVatin = '';

        $this->industryIdentifierFoiv = '';
        $this->industryAttributeDocumentDate = '';
        $this->industryAttributeDocumentNumber = '';
        $this->industryAttributeValue = '';
        $this->userAttributeName = '';
        $this->userAttributeValue = '';
        $this->operationalAttributeDateTime = '';
        $this->operationalAttributeOperationId = null;
        $this->operationalAttributeData = '';

        $this->correctionType = CorrectionTypes::Самостоятельно;
        $this->correctionDescription = '';
        $this->correctionDate = '';
        $this->correctionNumber = '';
        $this->correctionSumTaxNone = 0;
        $this->correctionSumTax0 = 0;
        $this->correctionSumTax5 = 0;
        $this->correctionSumTax7 = 0;
        $this->correctionSumTax10 = 0;
        $this->correctionSumTax18 = 0;
        $this->correctionSumTax20 = 0;
        $this->correctionSumTax22 = 0;
        $this->correctionSumTax105 = 0;
        $this->correctionSumTax107 = 0;
        $this->correctionSumTax110 = 0;
        $this->correctionSumTax118 = 0;
        $this->correctionSumTax120 = 0;
        $this->correctionSumTax122 = 0;

        $this->cashAmount = 0;
        $this->textForPrint = '';
        $this->pictureAlignment = PictureAlignment::Center;

        $this->markingCode = '';
        $this->plannedStatus = MarkingPlannedStatus::Sold;
        $this->markingQuantity = 1;
        $this->measureOfQuantity = MeasureOfQuantity::Piece;
        $this->fractionalQuantityNumerator = 0;
        $this->fractionalQuantityDenominator = 0;
        $this->notSendToServer = false;
        $this->waitForResult = false;
        $this->requestKmGuid = '';
        $this->confirmationType = KmConfirmationType::Included;
        $this->markingCodes = [];

        $this->templateName = '';
        $this->templateType = PrintTemplateType::Advertisement;

        $this->ok = false;
        $this->errorCode = 0;
        $this->errorDescription = '';
        $this->lastResult = null;
        $this->resetResponse();
    }

    /** Полная очистка: дополнительно сбрасывает кассира и СНО. */
    public function clearAll(): void
    {
        $this->clear();
        $this->cashierName = '';
        $this->cashierVatin = '';
        $this->taxVariant = TaxSystem::Osn;
    }

    /**
     * Очищает предыдущий чек и задаёт тип операции.
     * Кассир и СНО — именованные аргументы
     */
    public function newCheck(
        CheckType $paymentType,
        ?string $cashierName = null,
        ?TaxSystem $taxVariant = null,
    ): void {
        $this->clear();
        $this->paymentType = $paymentType;
        if ($cashierName !== null && $cashierName !== '') {
            $this->cashierName = $cashierName;
        }
        if ($taxVariant !== null) {
            $this->taxVariant = $taxVariant;
        }
    }

    /**
     * Очищает предыдущий чек и задаёт тип операции и данные коррекции.
     */
    public function newCheckCorrection(
        CheckType $paymentType,
        CorrectionTypes $correctionType,
        string $correctionDescription,
        string $correctionDate,
        string $correctionNumber = '',
        ?string $cashierName = null,
        ?TaxSystem $taxVariant = null,
    ): void {
        $this->newCheck($paymentType, cashierName: $cashierName, taxVariant: $taxVariant);
        $this->correctionType = $correctionType;
        $this->correctionDescription = $correctionDescription;
        $this->correctionDate = $correctionDate;
        $this->correctionNumber = $correctionNumber;
    }

    /**
     * Очищает предыдущий шаблон печати и задаёт имя и тип нового.
     */
    public function newTemplate(string $name, PrintTemplateType $type = PrintTemplateType::Advertisement): void
    {
        $this->clear();
        $this->templateName = $name;
        $this->templateType = $type;
    }

    /**
     * Очищает предыдущий шаблон чека и задаёт его имя.
     * Тип/кассир/СНО — именованные
     */
    public function newCheckTemplate(
        string $name,
        ?CheckType $paymentType = null,
        ?string $cashierName = null,
        ?TaxSystem $taxVariant = null,
    ): void {
        if ($paymentType !== null) {
            $this->newCheck($paymentType, cashierName: $cashierName, taxVariant: $taxVariant);
        } else {
            $this->clear();
            if ($cashierName !== null && $cashierName !== '') {
                $this->cashierName = $cashierName;
            }
            if ($taxVariant !== null) {
                $this->taxVariant = $taxVariant;
            }
        }
        $this->templateName = $name;
    }

    /**
     * Добавление фискальной строки. Цена за единицу вычисляется как сумма / количество.
     */
    public function addPosition(
        string $name,
        int|float|string|BigDecimal $quantity,
        int|float|string|BigDecimal $sum,
        TaxRate $tax,
        ?SignCalculationObject $signCalculationObject = null,
        ?SignMethodCalculation $signMethodCalculation = null,
    ): FiscalLine {
        $qty = Money::val($quantity);
        $sumVal = Money::val($sum);
        $price = ($qty !== null && $qty != 0 && $sumVal !== null) ? $sumVal / $qty : $sum;

        $line = new FiscalLine(
            name: $name,
            tax: $tax,
            quantity: $quantity,
            price: $price,
            sum: $sum,
            signMethodCalculation: $signMethodCalculation,
            signCalculationObject: $signCalculationObject,
        );
        $this->positions[] = $line;

        return $line;
    }

    /** Добавление текстовой строки в чек или печатный шаблон. */
    public function addText(string $text, PrintFont $font = PrintFont::Normal, PrintAlignment $alignment = PrintAlignment::Left): TextLine
    {
        $line = new TextLine(text: $text, font: $font, alignment: $alignment);
        $this->positions[] = $line;

        return $line;
    }

    /** Добавление двухколоночной текстовой строки (левая/правая части); перенос отключается. */
    public function addTextColumns(string $left, string $right, PrintFont $font = PrintFont::Normal): TextLine
    {
        $line = new TextLine(text: $left, lineRight: $right, font: $font, wrap: false);
        $this->positions[] = $line;

        return $line;
    }

    /** Добавление строки штрихкода в чек или печатный шаблон. */
    public function addBarcode(
        BarcodeType $type,
        string $value,
        PrintAlignment $alignment = PrintAlignment::Center,
        int $height = 0,
        int $barWidth = 0,
        BarcodePrintText $printText = BarcodePrintText::None,
    ): BarcodeLine {
        $line = new BarcodeLine(
            type: $type,
            barcode: $value,
            alignment: $alignment,
            height: $height,
            barWidth: $barWidth,
            printText: $printText,
        );
        $this->positions[] = $line;

        return $line;
    }

    /** Добавление разделительной линии. */
    public function addSeparatorLine(LineStyle $lineStyle = LineStyle::Solid): SeparatorLine
    {
        $line = new SeparatorLine($lineStyle);
        $this->positions[] = $line;

        return $line;
    }

    /**
     * Добавление изображения из файла в чек или печатный шаблон.
     * Файл (BMP или PNG) читается и кодируется в Base64.
     */
    public function addPicture(
        string $filePath,
        PictureAlignment $alignment = PictureAlignment::Center,
        int $width = 0,
        int $height = 0,
    ): PictureLine {
        $base64 = '';
        if (!$this->loadPicture($filePath, $base64)) {
            return new PictureLine(alignment: $alignment);
        }

        return $this->addPictureBase64($base64, $alignment, $width, $height);
    }

    /**
     * Добавление изображения из строки Base64 в чек или печатный шаблон.
     */
    public function addPictureBase64(
        string $valueBase64,
        PictureAlignment $alignment = PictureAlignment::Center,
        int $width = 0,
        int $height = 0,
    ): PictureLine {
        $line = new PictureLine(
            value: $valueBase64,
            alignment: $alignment,
            width: $width > 0 ? $width : null,
            height: $height > 0 ? $height : null,
        );
        $this->positions[] = $line;

        return $line;
    }

    /**
     * Добавление детализированной безналичной оплаты.
     * Для нескольких безналичных оплат вызвать несколько раз (каждая попадает в список
     * ElectronicPayments). Для одной оплаты можно также использовать плоские поля
     * ElectronicPaymentAmount / Method / Identifiers / AdditionalInformation.
     */
    public function addElectronicPayment(
        int|float|string|BigDecimal $amount,
        ?ElectronicPaymentMethod $paymentMethod = null,
        ?string $identifiers = null,
        ?string $additionalInformation = null,
    ): ElectronicPayment {
        $payment = new ElectronicPayment(
            amount: $amount,
            paymentMethod: $paymentMethod,
            identifiers: $identifiers,
            additionalInformation: $additionalInformation,
        );
        $this->electronicPayments[] = $payment;

        return $payment;
    }
}
