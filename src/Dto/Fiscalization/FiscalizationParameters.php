<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Fiscalization;

/**
 * Параметры фискализации ККТ 
 */
final class FiscalizationParameters
{
    public function __construct(
        public string $rnNumber = '',
        public string $taxationSystems = '',
        public string $vatin = '',
        public string $companyName = '',
        public string $fn = '',
        public string $ffdVersionKkt = '',
        public string $ffdVersionFn = '',
        public string $registrationLabelCodes = '',
        public string $ofdAddress = '',
        public int $ofdPort = 0,
        public string $automaticNumber = '',
        public string $senderEmail = '',
        public int $reasonCode = 0,
        public string $ismHost = '',
        public int $ismPort = 0,
        public string $fnsUrl = '',
        public string $ofdVatin = '',
        public string $ofdName = '',
        public string $agentTypes = '',
        public bool $isBsoSign = false,
        public bool $isMarking = false,
        public bool $isPawnshop = false,
        public bool $isAssurance = false,
        public bool $isAutomatic = false,
        public bool $isVending = false,
        public bool $isAutomaticPrinter = false,
        public bool $isOnline = false,
        public bool $isLottery = false,
        public bool $isGambling = false,
        public bool $isExcisable = false,
        public bool $isService = false,
        public bool $isEncrypted = false,
        public bool $isOffline = false,
        public bool $isCateringServices = false,
        public bool $isWholesaleTrade = false,
        public string $saleAddress = '',
        public string $saleLocation = '',
    ) {
    }

    /** @return array<string,mixed> */
    public function toArray(): array
    {
        return [
            'RnNumber' => $this->rnNumber,
            'TaxationSystems' => $this->taxationSystems,
            'Vatin' => $this->vatin,
            'CompanyName' => $this->companyName,
            'Fn' => $this->fn,
            'FfdVersionKkt' => $this->ffdVersionKkt,
            'FfdVersionFn' => $this->ffdVersionFn,
            'RegistrationLabelCodes' => $this->registrationLabelCodes,
            'OfdAddress' => $this->ofdAddress,
            'OfdPort' => $this->ofdPort,
            'AutomaticNumber' => $this->automaticNumber,
            'SenderEmail' => $this->senderEmail,
            'ReasonCode' => $this->reasonCode,
            'IsmHost' => $this->ismHost,
            'IsmPort' => $this->ismPort,
            'FnsUrl' => $this->fnsUrl,
            'OfdVatin' => $this->ofdVatin,
            'OfdName' => $this->ofdName,
            'AgentTypes' => $this->agentTypes,
            'IsBsoSign' => $this->isBsoSign,
            'IsMarking' => $this->isMarking,
            'IsPawnshop' => $this->isPawnshop,
            'IsAssurance' => $this->isAssurance,
            'IsAutomatic' => $this->isAutomatic,
            'IsVending' => $this->isVending,
            'IsAutomaticPrinter' => $this->isAutomaticPrinter,
            'IsOnline' => $this->isOnline,
            'IsLottery' => $this->isLottery,
            'IsGambling' => $this->isGambling,
            'IsExcisable' => $this->isExcisable,
            'IsService' => $this->isService,
            'IsEncrypted' => $this->isEncrypted,
            'IsOffline' => $this->isOffline,
            'IsCateringServices' => $this->isCateringServices,
            'IsWholesaleTrade' => $this->isWholesaleTrade,
            'SaleAddress' => $this->saleAddress,
            'SaleLocation' => $this->saleLocation,
        ];
    }
}
