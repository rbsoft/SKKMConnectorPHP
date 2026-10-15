<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto;

use Brick\Math\BigDecimal;
use Skkm\Connector\Dto\Enums\ElectronicPaymentMethod;
use Skkm\Connector\Support\EnumValue;

/**
 * Сведения об оплате безналичными.
 */
final class ElectronicPayment implements DtoInterface
{
    public function __construct(
        /** Сумма оплаты безналичными. */
        public int|float|string|BigDecimal|null $amount = 0,

        /** Признак способа оплаты безналичными (enum ElectronicPaymentMethod). */
        public ?ElectronicPaymentMethod $paymentMethod = null,
        
        /** Идентификаторы безналичной оплаты. */
        public ?string $identifiers = null,
        
        /** Дополнительные сведения о безналичной оплате. */
        public ?string $additionalInformation = null,
    ) {
    }

    public function toArray(): array
    {
        return [
            'Amount' => Money::val($this->amount),
            'PaymentMethod' => EnumValue::int($this->paymentMethod),
            'Identifiers' => $this->identifiers,
            'AdditionalInformation' => $this->additionalInformation,
        ];
    }
}
