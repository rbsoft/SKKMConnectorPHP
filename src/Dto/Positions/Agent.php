<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Positions;

use Skkm\Connector\Dto\DtoInterface;

/**
 * Данные агента в чеке.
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
        
        public ?array $payingAgentPhone = null,
        public ?array $receivePaymentsOperatorPhone = null,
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
