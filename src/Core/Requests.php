<?php

declare(strict_types=1);

namespace Skkm\Connector\Core;

use Skkm\Connector\Dto\Enums\CheckType;
use Skkm\Connector\Dto\Enums\TaxSystem;
use Skkm\Connector\Dto\Money;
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
        return [
            'DeviceName' => $this->deviceName,
            'Cashier' => $this->cashier?->toArray(),
        ];
    }

    /** Тип чека как int (принимает и enum CheckType, и голый int). */
    private function paymentTypeValue(): int
    {
        return $this->paymentType instanceof CheckType ? $this->paymentType->value : $this->paymentType;
    }

    /** Код СНО как int (принимает и enum TaxSystem, и голый int). */
    private function taxVariantValue(): int
    {
        return $this->taxVariant instanceof TaxSystem ? $this->taxVariant->value : $this->taxVariant;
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
            'Customer' => $this->customer?->toArray(),
            'SenderEmail' => $this->senderEmail,
            'SaleAddress' => $this->saleAddress,
            'SaleLocation' => $this->saleLocation,
            'AgentSign' => $this->agentSign,
            'AgentData' => $this->agent?->toArray(),
            'Vendor' => $this->vendor?->toArray(),
            'Positions' => $this->buildPositions(),
            'Payments' => $this->payments->toArray(),
            'ElectronicPaymentInfo' => $this->buildElectronicPayments(),
            'TextBefore' => $this->textBefore,
            'TextAfter' => $this->textAfter,
            'Electronically' => $this->electronically,
            'OperationalAttribute' => $this->operationalAttribute?->toArray(),
            'IndustryAttribute' => $this->industryAttribute?->toArray(),
            'UserAttribute' => $this->userAttribute?->toArray(),
            'TimeZone' => $this->timeZone,
            // В C#: true либо null (не false), чтобы не слать признак без нужды.
            'OperationOnline' => $this->operationOnline ? true : null,
            'AdditionalAttribute' => $this->additionalAttribute,
        ]);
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
        if ($this->electronicPayments === []) {
            return null;
        }

        $result = [];
        foreach ($this->electronicPayments as $payment) {
            $result[] = $payment->toArray();
        }

        return $result;
    }

    /**
     * Тело чека коррекции ФФД 1.2 (обычный чек + CorrectionData).
     *
     * @return array<string,mixed>
     */
    private function correction120Body(): array
    {
        return array_merge($this->checkBody(), [
            'CorrectionData' => $this->correctionData?->toArray(),
        ]);
    }

    /**
     * Тело чека коррекции ФФД 1.05.
     *
     * @return array<string,mixed>
     */
    private function correction105Body(): array
    {
        $taxes = $this->correction105Taxes?->toArray() ?? [];

        return array_merge($this->fillBase(), [
            'PaymentType' => $this->paymentTypeValue(),
            'TaxVariant' => $this->taxVariantValue(),
            'Payments' => $this->payments->toArray(),
            'AdditionalAttribute' => $this->additionalAttribute,
            'CorrectionData' => $this->correctionData?->toArray(),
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
     * Тело создания/изменения шаблона чека.
     *
     * @return array<string,mixed>
     */
    private function checkTemplateBody(): array
    {
        $source = $this->checkTemplateParameters;
        $document = $source?->document;

        // Если в документе шаблона нет позиций — используем позиции фасада.
        if ($document !== null && $document->positions === []) {
            $document->positions = $this->positions;
        }

        return [
            'Name' => $source !== null ? $source->name : '',
            'Document' => $document?->toArray(),
        ];
    }

    /**
     * Тело фискализации.
     *
     * @return array<string,mixed>
     */
    private function fiscalizationBody(): array
    {
        $params = $this->fiscalizationParameters?->toArray() ?? [];

        return array_merge($this->fillBase(), $params);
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
                'PlannedStatus' => $this->plannedStatus,
                'Quantity' => Money::val($this->markingQuantity),
                'MeasureOfQuantity' => $this->measureOfQuantity,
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
    private function uploadPictureBody(): array
    {
        return [
            'DeviceName' => $this->deviceName,
            'PictureName' => $this->pictureName,
            'Base64' => $this->pictureBase64,
            'Alignment' => $this->pictureAlignment,
        ];
    }
}
