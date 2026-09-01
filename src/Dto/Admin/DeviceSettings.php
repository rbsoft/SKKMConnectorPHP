<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Admin;

use Skkm\Connector\Dto\DtoInterface;

/**
 * Настройки кассы на сервере ККМ
 */
final class DeviceSettings implements DtoInterface
{
    public function __construct(
        public string $deviceName = '',
        public int $deviceType = 0,
        public bool $available = false,
        public int $methodConnection = 0,
        public int $portNumber = 0,
        public int $baudRate = 0,
        public string $ipAddress = '',
        public int $tcpPort = 0,
        public string $password = '',
        public string $accessPassword = '',
        public string $serialNumber = '',
        public string $vatin = '',
        public string $organizationName = '',
        public string $saleAddress = '',
        public string $clientSaleLocation = '',
        public string $cashier = '',
        public string $cashierVatin = '',
        public string $senderEmail = '',
        public int $timeoutConnection = 0,
        public int $timeoutWaitForPrinting = 0,
        public string $ofdAddress = '',
        public int $ofdPort = 0,
        public string $pool = '',
        public string $templateSettingH1 = '',
        public string $templateSettingH2 = '',
        public string $templateSettingH3 = '',
        public string $templateSettingH4 = '',
        public string $templateSettingH5 = '',
    ) {
    }

    public function toArray(): array
    {
        return [
            'DeviceName' => $this->deviceName,
            'DeviceType' => $this->deviceType,
            'Available' => $this->available,
            'MethodConnection' => $this->methodConnection,
            'PortNumber' => $this->portNumber,
            'BaudRate' => $this->baudRate,
            'IpAddress' => $this->ipAddress,
            'TcpPort' => $this->tcpPort,
            'Password' => $this->password,
            'AccessPassword' => $this->accessPassword,
            'SerialNumber' => $this->serialNumber,
            'Vatin' => $this->vatin,
            'OrganizationName' => $this->organizationName,
            'SaleAddress' => $this->saleAddress,
            'ClientSaleLocation' => $this->clientSaleLocation,
            'Cashier' => $this->cashier,
            'CashierVatin' => $this->cashierVatin,
            'SenderEmail' => $this->senderEmail,
            'TimeoutConnection' => $this->timeoutConnection,
            'TimeoutWaitForPrinting' => $this->timeoutWaitForPrinting,
            'OfdAddress' => $this->ofdAddress,
            'OfdPort' => $this->ofdPort,
            'Pool' => $this->pool,
            'TemplateSettingH1' => $this->templateSettingH1,
            'TemplateSettingH2' => $this->templateSettingH2,
            'TemplateSettingH3' => $this->templateSettingH3,
            'TemplateSettingH4' => $this->templateSettingH4,
            'TemplateSettingH5' => $this->templateSettingH5,
        ];
    }
}
