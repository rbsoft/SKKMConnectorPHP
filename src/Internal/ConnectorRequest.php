<?php

declare(strict_types=1);

namespace RBSoftSkkm\Internal;

use DateTimeInterface;
use RBSoftSkkm\Enums\BarcodeType;
use RBSoftSkkm\Enums\LineStyle;
use RBSoftSkkm\Enums\MeasureOfQuantity;
use RBSoftSkkm\Enums\PrintAlignment;
use RBSoftSkkm\Enums\PrintFont;
use RBSoftSkkm\Enums\TaxRate;
use RBSoftSkkm\Positions\Position;
use stdClass;

/**
 * Сборка JSON запроса из входных свойств. Порт SkkmConnector.Request.cs 1.34.42.
 *
 * @internal
 */
trait ConnectorRequest
{
    /** Касса и кассир. Кассир уходит всегда, даже пустой. */
    private function CheckBase(): stdClass
    {
        return self::Obj([
            'DeviceName' => $this->DeviceName,
            'Cashier' => self::Obj([
                'Name' => trim($this->CashierName),
                'Vatin' => trim($this->CashierVatin),
            ]),
        ]);
    }

    /** Чек и чек коррекции ФФД 1.2. Данные коррекции — если заполнены. */
    private function CheckBody(): stdClass
    {
        $positions = [];
        foreach ($this->Positions as $row) {
            array_push($positions, ...$this->PositionJson($row));
        }

        return self::Add($this->CheckBase(), [
            'PaymentType' => $this->PaymentType->value,
            'TaxVariant' => $this->TaxVariant->value,
            'CorrectionData' => $this->CorrectionJson(),
            'Customer' => $this->CustomerJson(),
            'SaleLocation' => $this->SaleLocation,
            'SaleAddress' => $this->SaleAddress,
            'SenderEmail' => $this->SenderEmail,
            'OperationOnline' => $this->IsOperationOnline,
            'IndustryAttribute' => self::Group([
                'IdentifierFoiv' => $this->IndustryAttributeIdentifierFoiv,
                'DocumentDate' => $this->IndustryAttributeDocumentDate,
                'DocumentNumber' => $this->IndustryAttributeDocumentNumber,
                'AttributeValue' => self::NullIfEmpty($this->IndustryAttributeAttributeValue),
            ]),
            'UserAttribute' => self::Group([
                'Name' => $this->UserAttributeName,
                'Value' => $this->UserAttributeValue,
            ]),
            'OperationalAttribute' => self::Group([
                'DateTime' => $this->OperationalAttributeDateTime,
                'OperationId' => $this->OperationalAttributeOperationID,
                'OperationData' => $this->OperationalAttributeOperationData,
            ]),
            'ElectronicPaymentInfo' => $this->ElectronicPaymentInfo(),
            'Electronically' => $this->IsElectronically,
            'TimeZone' => $this->TimeZone?->value,
            'TextBefore' => $this->TextBefore,
            'TextAfter' => $this->TextAfter,
            'AdditionalAttribute' => self::NullIfEmpty($this->AdditionalAttribute),
            'AgentSign' => $this->AgentSign?->value,
            'AgentData' => self::Group([
                'PayingAgentOperation' => $this->PayingAgentOperation,
                'PayingAgentPhone' => self::EmptyArrayAsNull($this->PayingAgentPhone),
                'ReceivePaymentsOperatorPhone' => self::EmptyArrayAsNull($this->ReceivePaymentsOperatorPhone),
                'MoneyTransferOperatorPhone' => self::EmptyArrayAsNull($this->MoneyTransferOperatorPhone),
                'MoneyTransferOperatorName' => $this->MoneyTransferOperatorName,
                'MoneyTransferOperatorAddress' => self::NullIfEmpty($this->MoneyTransferOperatorAddress),
                'MoneyTransferOperatorVatin' => $this->MoneyTransferOperatorVatin,
            ]),
            'Vendor' => self::Group([
                'Name' => $this->VendorDataName,
                'Phones' => $this->VendorDataPhones,
                'Vatin' => $this->VendorDataVatin,
            ]),
            'Payments' => $this->PaymentsJson(),
            'Positions' => $positions,
        ]);
    }

    /** Чек коррекции ФФД 1.05: покупатель, явный DocId и суммы по ставкам. */
    private function Correction105Body(): stdClass
    {
        return self::Add($this->CheckBase(), [
            'DocId' => $this->ExplicitDocId(),
            'PaymentType' => $this->PaymentType->value,
            'TaxVariant' => $this->TaxVariant->value,
            'Customer' => $this->CustomerJson(),
            'AdditionalAttribute' => self::NullIfEmpty($this->AdditionalAttribute),
            'CorrectionData' => $this->CorrectionJson(),
            'Payments' => $this->PaymentsJson(),
            // Как в 1С: незаданные SumTax… в JSON не входят.
            'SumTaxNone' => $this->SumTaxNone,
            'SumTax0' => $this->SumTax0,
            'SumTax5' => $this->SumTax5,
            'SumTax7' => $this->SumTax7,
            'SumTax10' => $this->SumTax10,
            'SumTax18' => $this->SumTax18,
            'SumTax20' => $this->SumTax20,
            'SumTax22' => $this->SumTax22,
            'SumTax105' => $this->SumTax105,
            'SumTax107' => $this->SumTax107,
            'SumTax110' => $this->SumTax110,
            'SumTax118' => $this->SumTax118,
            'SumTax120' => $this->SumTax120,
            'SumTax122' => $this->SumTax122,
        ]);
    }

    /** Слип: сначала Text, затем нефискальные строки. Кассир не передаётся. */
    private function SlipBody(): stdClass
    {
        $lines = [];
        if ($this->Text !== '') {
            foreach (explode("\n", str_replace("\r\n", "\n", $this->Text)) as $line) {
                $lines[] = self::TextLine($line, null, null);
            }
        }
        foreach ($this->Positions as $row) {
            if (!$row->FiscalString) {
                $lines[] = self::LineJson($row);
            }
        }

        return self::Obj([
            'DeviceName' => $this->DeviceName,
            'Positions' => $lines,
        ]);
    }

    private function CashBody(): stdClass
    {
        return self::Add($this->CheckBase(), ['Sum' => $this->CashAmount]);
    }

    private function CustomerJson(): ?stdClass
    {
        return self::Group([
            'Info' => $this->CustomerInfo,
            'Vatin' => $this->CustomerVatin,
            'Email' => $this->CustomerEmail,
            'Phone' => $this->CustomerPhone,
            'DateOfBirth' => $this->CustomerDateOfBirth,
            'Citizenship' => $this->CustomerCitizenship,
            'DocumentTypeCode' => $this->CustomerDocumentTypeCode,
            'DocumentData' => $this->CustomerDocumentData,
            'Address' => $this->CustomerAddress,
        ]);
    }

    private function CorrectionJson(): ?stdClass
    {
        return self::Group([
            'Type' => $this->CorrectionDataType?->value,
            'Description' => $this->CorrectionDataDescription,
            'Date' => $this->CorrectionDataDate,
            'Number' => $this->CorrectionDataNumber,
        ]);
    }

    /** Оплаты — всегда все пять сумм, в том числе нули. */
    private function PaymentsJson(): stdClass
    {
        return self::Obj([
            'Cash' => $this->Cash,
            'ElectronicPayment' => $this->ElectronicPayment,
            'AdvancePayment' => $this->AdvancePayment,
            'Credit' => $this->Credit,
            'CashProvision' => $this->CashProvision,
        ]);
    }

    /** RequestKM: необязательные поля уходят вместе с обязательными, в том числе false и 0. */
    private function RequestKmBody(): stdClass
    {
        return self::Obj([
            'DeviceName' => $this->DeviceName,
            'RequestKM' => self::Obj([
                'Guid' => $this->Guid,
                'NotSendToServer' => $this->NotSendToServer,
                'WaitForResult' => $this->WaitForResult,
                'MarkingCode' => $this->MarkingCode,
                'PlannedStatus' => $this->PlannedStatus->value,
                'Quantity' => $this->Quantity,
                'MeasureOfQuantity' => $this->MeasureOfQuantity->value,
                'FractionalQuantityNumerator' => $this->FractionalQuantityNumerator,
                'FractionalQuantityDenominator' => $this->FractionalQuantityDenominator,
            ]),
        ]);
    }

    /**
     * Сведения о безналичной оплате. Обязательна только сумма.
     *
     * @return list<stdClass>|null
     */
    private function ElectronicPaymentInfo(): ?array
    {
        if ($this->electronicPayments === []) {
            return null;
        }
        $rows = [];
        foreach ($this->electronicPayments as [$amount, $method, $identifiers, $information]) {
            $rows[] = self::Obj([
                'Amount' => $amount,
                'PaymentMethod' => $method?->value,
                'Identifiers' => self::NullIfEmpty($identifiers),
                'AdditionalInformation' => self::NullIfEmpty($information),
            ]);
        }

        return $rows;
    }

    /** @return list<stdClass> */
    private function PositionJson(Position $row): array
    {
        $result = [self::LineJson($row)];
        if ($row->FiscalString && (string) $row->Text !== '') {
            $result[] = self::TextLine((string) $row->Text, $row->TextFont, $row->TextAlignment);
        }

        return $result;
    }

    private static function LineJson(Position $row): stdClass
    {
        if ($row->FiscalString) {
            return self::Obj(['FiscalString' => self::FiscalString($row)]);
        }
        if ((string) $row->PictureValue !== '') {
            return self::Obj(['Picture' => self::Obj([
                'Value' => $row->PictureValue,
                'Alignment' => $row->PictureAlignment->value,
            ])]);
        }
        if ((string) $row->BarcodeValue !== '') {
            return self::Barcode($row->BarcodeType, (string) $row->BarcodeValue, $row->BarcodeAlignment);
        }
        if ($row->lineStyle !== null) {
            return self::Obj(['SeparatorLine' => self::Obj(['lineStyle' => $row->lineStyle->value])]);
        }

        return self::TextLine($row->Text ?? '', $row->Font, $row->Alignment);
    }

    private static function FiscalString(Position $row): stdClass
    {
        return self::Obj([
            'Name' => $row->Name,
            'Quantity' => $row->Quantity,
            'PriceWithDiscount' => $row->PriceWithDiscount,
            'SumWithDiscount' => $row->SumWithDiscount,
            'DiscountSum' => $row->DiscountSum,
            'Tax' => $row->Tax,
            'TaxSum' => $row->TaxSum,
            'Department' => $row->Department,
            'SignMethodCalculation' => $row->SignMethodCalculation?->value,
            'SignCalculationObject' => $row->SignCalculationObject?->value,
            'MeasureOfQuantity' => ($row->MeasureOfQuantity ?? MeasureOfQuantity::Piece)->value,
            'MeasurementUnit' => ($row->MeasurementUnit === null || $row->MeasurementUnit === '') ? 'шт' : $row->MeasurementUnit,
            'ExciseAmount' => $row->ExciseAmount,
            'CountryOfOrigin' => $row->CountryOfOrigin,
            'CustomsDeclaration' => $row->CustomsDeclaration,
            'SignSubjectCalculationAgent' => $row->SignSubjectCalculationAgent?->value,
            'AgentData' => ($row->PayingAgentOperation === null || $row->PayingAgentOperation === '') ? null : self::Obj([
                'PayingAgentOperation' => $row->PayingAgentOperation,
                'PayingAgentPhone' => self::EmptyArrayAsNull($row->PayingAgentPhone),
                'ReceivePaymentsOperatorPhone' => self::EmptyArrayAsNull($row->ReceivePaymentsOperatorPhone),
                'MoneyTransferOperatorPhone' => self::EmptyArrayAsNull($row->MoneyTransferOperatorPhone),
                'MoneyTransferOperatorName' => self::NullIfEmpty($row->MoneyTransferOperatorName),
                'MoneyTransferOperatorAddress' => self::NullIfEmpty($row->MoneyTransferOperatorAddress),
                'MoneyTransferOperatorVatin' => self::NullIfEmpty($row->MoneyTransferOperatorVATIN),
            ]),
            'Vendor' => ($row->VendorDataName === null || $row->VendorDataName === '') ? null : self::Obj([
                'Name' => $row->VendorDataName,
                'Phones' => $row->VendorDataPhones,
                'Vatin' => $row->VendorDataVatin,
            ]),
            'FractionalQuantity' => $row->FractionalQuantityNumerator > 0 && $row->FractionalQuantityDenominator > 0
                ? self::Obj([
                    'Numerator' => $row->FractionalQuantityNumerator,
                    'Denominator' => $row->FractionalQuantityDenominator,
                ])
                : null,
            'GoodCodeData' => self::Group([
                'GTIN' => self::NullIfEmpty($row->GTIN),
                'SerialNumber' => self::NullIfEmpty($row->SerialNumber),
                'CommodityGroup' => self::NullIfEmpty($row->CommodityGroup),
                'Barcode' => self::NullIfEmpty($row->Cis),
                'MarkingCode' => self::NullIfEmpty($row->Cis_Base64),
                'StampType' => self::NullIfEmpty($row->StampType),
            ]),
            'IndustryAttribute' => ($row->IndustryAttributeIdentifierFoiv === null || $row->IndustryAttributeIdentifierFoiv === '') ? null : self::Obj([
                'IdentifierFoiv' => $row->IndustryAttributeIdentifierFoiv,
                'DocumentDate' => self::NullIfEmpty($row->IndustryAttributeDocumentDate),
                'DocumentNumber' => self::NullIfEmpty($row->IndustryAttributeDocumentNumber),
                'AttributeValue' => self::NullIfEmpty($row->IndustryAttributeAttributeValue),
            ]),
            'AdditionalAttribute' => self::NullIfEmpty($row->AdditionalAttribute),
        ]);
    }

    private static function Barcode(BarcodeType $type, string $value, ?PrintAlignment $alignment): stdClass
    {
        return self::Obj(['Barcode' => self::Obj([
            'Type' => $type->name,
            (self::IsBase64($value) ? 'ValueBase64' : 'Value') => $value,
            'Alignment' => $alignment !== null ? strtolower($alignment->name) : null,
        ])]);
    }

    /**
     * Строка в Base64: длина кратна 4 (как Convert.TryFromBase64String),
     * есть латинская буква и строка декодируется.
     */
    private static function IsBase64(string $value): bool
    {
        return $value !== ''
            && strlen($value) % 4 === 0
            && preg_match('/[A-Za-z]/', $value) === 1
            && base64_decode($value, true) !== false;
    }

    /**
     * Строка текста с разметкой в начале: [center], [big], [QR], [line], [line,dotted], [dotted].
     */
    private static function TextLine(string $line, ?PrintFont $font, ?PrintAlignment $alignment): stdClass
    {
        $barcodeType = null;
        $lineStyle = null;
        $hasLineTag = false;
        $close = str_starts_with($line, '[') ? strpos($line, ']') : false;
        if ($close !== false && $close > 0) {
            $tags = array_values(array_filter(
                array_map('trim', explode(',', substr($line, 1, $close - 1))),
                static fn (string $tag): bool => $tag !== '',
            ));
            foreach ($tags as $tag) {
                if (strcasecmp($tag, 'line') === 0) {
                    $hasLineTag = true;
                    break;
                }
            }
            $recognized = $hasLineTag;
            foreach ($tags as $tag) {
                if (ctype_digit($tag[0])) {
                    continue;
                }
                $style = self::EnumByName(LineStyle::class, $tag);
                if ($style instanceof LineStyle && ($style !== LineStyle::Bold || $hasLineTag)) {
                    $lineStyle = $style;
                    $recognized = true;
                    continue;
                }
                $barcode = self::EnumByName(BarcodeType::class, $tag);
                if ($barcode instanceof BarcodeType) {
                    $barcodeType = $barcode;
                    $recognized = true;
                    continue;
                }
                $parsedAlignment = self::EnumByName(PrintAlignment::class, $tag);
                if ($parsedAlignment instanceof PrintAlignment) {
                    $alignment = $parsedAlignment;
                    $recognized = true;
                    continue;
                }
                $parsedFont = self::EnumByName(PrintFont::class, $tag);
                if ($parsedFont instanceof PrintFont) {
                    $font = $parsedFont;
                    $recognized = true;
                }
            }
            if ($recognized) {
                $line = substr($line, $close + 1);
            }
        }

        if ($hasLineTag || ($lineStyle !== null && $line === '')) {
            return self::Obj(['SeparatorLine' => self::Obj([
                'lineStyle' => ($lineStyle ?? LineStyle::Solid)->value,
            ])]);
        }
        if ($barcodeType !== null) {
            return self::Barcode($barcodeType, trim($line), $alignment);
        }

        return self::Obj(['TextString' => self::Obj([
            'Text' => $line,
            'Font' => $font?->name,
            'Alignment' => $alignment !== null ? strtolower($alignment->name) : null,
        ])]);
    }

    private static function NullIfEmpty(?string $value): ?string
    {
        return $value === null || trim($value) === '' ? null : $value;
    }

    /**
     * @param list<string>|null $values
     * @return list<string>|null
     */
    private static function EmptyArrayAsNull(?array $values): ?array
    {
        return $values !== null && $values !== [] ? $values : null;
    }

    /** @param array<string,mixed> $fields */
    private static function Obj(array $fields): stdClass
    {
        return self::Add(new stdClass(), $fields);
    }

    /** @param array<string,mixed> $fields */
    private static function Add(stdClass $target, array $fields): stdClass
    {
        foreach ($fields as $name => $value) {
            if ($value === null) {
                continue;
            }
            $target->{$name} = self::JsonValue($value);
        }

        return $target;
    }

    /**
     * Нет ни одного заполненного поля — null. Если блок есть, пустые строки внутри остаются.
     * Ноль-decimal считается пустым, целый ноль (тип коррекции) — нет.
     *
     * @param array<string,mixed> $fields
     */
    private static function Group(array $fields): ?stdClass
    {
        foreach ($fields as $value) {
            if (!self::IsGroupEmpty($value)) {
                return self::Obj($fields);
            }
        }

        return null;
    }

    private static function IsGroupEmpty(mixed $value): bool
    {
        return $value === null || $value === '' || $value === [] || $value === 0.0;
    }

    private static function JsonValue(mixed $value): mixed
    {
        if ($value instanceof TaxRate) {
            return $value->ToText();
        }
        if ($value instanceof DateTimeInterface) {
            return $value->format('Y-m-d\TH:i:s');
        }
        if ($value instanceof stdClass) {
            return $value;
        }
        if (is_array($value)) {
            return array_map(static fn (mixed $item): mixed => self::JsonValue($item), $value);
        }

        return $value;
    }

    /**
     * @template T of \UnitEnum
     * @param class-string<T> $enum
     * @return T|null
     */
    private static function EnumByName(string $enum, string $name): ?\UnitEnum
    {
        foreach ($enum::cases() as $case) {
            if (strcasecmp($case->name, $name) === 0) {
                return $case;
            }
        }

        return null;
    }
}
