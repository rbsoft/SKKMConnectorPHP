<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Templates;

use Skkm\Connector\Dto\CorrectionData;
use Skkm\Connector\Dto\Customer;
use Skkm\Connector\Dto\DtoInterface;
use Skkm\Connector\Dto\OperationalAttribute;
use Skkm\Connector\Dto\Payments;
use Skkm\Connector\Dto\Positions\Industry;
use Skkm\Connector\Dto\Positions\Position;
use Skkm\Connector\Dto\Results\CheckItem;
use Skkm\Connector\Dto\UserAttribute;
use Skkm\Connector\Support\Reader;

/**
 * Документ шаблона чека
 */
final class CheckTemplateDocument implements DtoInterface
{
    /**
     * @param Position[] $positions
     * @param CheckItem[] $checkItems
     * @param \Skkm\Connector\Dto\ElectronicPayment[] $electronicPayments
     */
    public function __construct(
        public int $paymentType = 0,
        public int $taxVariant = 0,
        public ?int $timeZone = null,
        public bool $operationOnline = false,
        public string $senderEmail = '',
        public string $saleAddress = '',
        public string $saleLocation = '',
        public bool $electronically = false,
        public ?Customer $customer = null,
        public array $positions = [],
        public array $checkItems = [],
        public ?Payments $payments = null,
        public array $electronicPayments = [],
        public ?CorrectionData $correctionData = null,
        public ?Industry $industryAttribute = null,
        public ?UserAttribute $userAttribute = null,
        public ?OperationalAttribute $operationalAttribute = null,
        public string $additionalAttribute = '',
    ) {
    }

    public function toArray(): array
    {
        $positions = [];
        foreach ($this->positions as $position) {
            $positions[] = $position->toApiPosition();
        }

        $electronic = [];
        foreach ($this->electronicPayments as $payment) {
            $electronic[] = $payment->toArray();
        }

        return [
            'PaymentType' => $this->paymentType,
            'TaxVariant' => $this->taxVariant,
            'Customer' => $this->customer?->toArray(),
            'SenderEmail' => $this->senderEmail === '' ? null : $this->senderEmail,
            'SaleAddress' => $this->saleAddress === '' ? null : $this->saleAddress,
            'SaleLocation' => $this->saleLocation === '' ? null : $this->saleLocation,
            'Positions' => $positions,
            'Payments' => $this->payments?->toArray(),
            'ElectronicPaymentInfo' => $electronic === [] ? null : $electronic,
            'Electronically' => $this->electronically,
            'OperationalAttribute' => $this->operationalAttribute?->toArray(),
            'IndustryAttribute' => $this->industryAttribute?->toArray(),
            'UserAttribute' => $this->userAttribute?->toArray(),
            'TimeZone' => $this->timeZone,
            'OperationOnline' => $this->operationOnline,
            'AdditionalAttribute' => $this->additionalAttribute === '' ? null : $this->additionalAttribute,
            'CorrectionData' => $this->correctionData?->toArray(),
        ];
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            paymentType: $r->int('PaymentType'),
            taxVariant: $r->int('TaxVariant'),
            timeZone: $r->raw('TimeZone') === null ? null : $r->int('TimeZone'),
            operationOnline: $r->bool('OperationOnline'),
            senderEmail: $r->string('SenderEmail'),
            saleAddress: $r->string('SaleAddress'),
            saleLocation: $r->string('SaleLocation'),
            electronically: $r->bool('Electronically'),
            customer: $r->obj('Customer', Customer::fromArray(...)),
            checkItems: $r->listOf('CheckItems', CheckItem::fromArray(...)),
            correctionData: $r->obj('CorrectionData', CorrectionData::fromArray(...)),
            additionalAttribute: $r->string('AdditionalAttribute'),
        );
    }
}
