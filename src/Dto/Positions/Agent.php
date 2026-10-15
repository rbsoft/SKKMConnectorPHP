<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Positions;

use Skkm\Connector\Dto\DtoInterface;

/**
 * Данные агента в чеке:
 *
 * - PayingAgentOperation — Операция платёжного агента
 * - PayingAgentPhone — Телефон(ы) платёжного агента
 * - ReceivePaymentsOperatorPhone — Телефон(ы) оператора по приёму платежей
 * - MoneyTransferOperatorPhone — Телефон(ы) оператора перевода
 * - MoneyTransferOperatorName — Наименование оператора перевода
 * - MoneyTransferOperatorAddress — Адрес оператора перевода
 * - MoneyTransferOperatorVatin — ИНН оператора перевода
 */
final class Agent implements DtoInterface
{
    /**
     * @param string[]|null $payingAgentPhone Телефон платёжного агента
     * @param string[]|null $receivePaymentsOperatorPhone Телефон оператора по приёму платежей
     * @param string[]|null $moneyTransferOperatorPhone Телефон оператора перевода
     */
    public function __construct(
        /** Операция платёжного агента. */
        public ?string $payingAgentOperation = null,
        
        /** Телефон платёжного агента. */
        public ?array $payingAgentPhone = null,
        /** Телефон оператора по приёму платежей. */
        public ?array $receivePaymentsOperatorPhone = null,
        /** Телефон оператора перевода. */
        public ?array $moneyTransferOperatorPhone = null,
        
        /** Наименование оператора перевода. */
        public ?string $moneyTransferOperatorName = null,
        
        /** Адрес оператора перевода. */
        public ?string $moneyTransferOperatorAddress = null,
        
        /** ИНН оператора перевода. */
        public ?string $moneyTransferOperatorVatin = null,
    ) {
    }

    public function toArray(): array
    {
        return [
            'PayingAgentOperation' => $this->payingAgentOperation,
            'PayingAgentPhone' => $this->payingAgentPhone,
            'ReceivePaymentsOperatorPhone' => $this->receivePaymentsOperatorPhone,
            'MoneyTransferOperatorPhone' => $this->moneyTransferOperatorPhone,
            'MoneyTransferOperatorName' => $this->moneyTransferOperatorName,
            'MoneyTransferOperatorAddress' => $this->moneyTransferOperatorAddress,
            'MoneyTransferOperatorVatin' => $this->moneyTransferOperatorVatin,
        ];
    }
}
