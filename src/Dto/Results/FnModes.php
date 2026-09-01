<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Support\Reader;

/**
 * Разрешённые режимы работы ККТ.
 */
final class FnModes
{
    public function __construct(
        public readonly bool $printerAutomatic,
        public readonly bool $offlineMode,
        public readonly bool $serviceSign,
        public readonly bool $bsoSign,
        public readonly bool $calcOnlineSign,
        public readonly bool $dataEncryption,
        public readonly bool $saleExcisableGoods,
        public readonly bool $signOfGambling,
        public readonly bool $signOfLottery,
        public readonly bool $pawnshop,
        public readonly bool $assurance,
        public readonly bool $marking,
        public readonly bool $vendingMachine,
        public readonly bool $cateringServices,
        public readonly bool $wholesaleTrade,
        public readonly bool $automaticMode,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            printerAutomatic: $r->bool('PrinterAutomatic'),
            offlineMode: $r->bool('OfflineMode'),
            serviceSign: $r->bool('ServiceSign'),
            bsoSign: $r->bool('BsoSign'),
            calcOnlineSign: $r->bool('CalcOnlineSign'),
            dataEncryption: $r->bool('DataEncryption'),
            saleExcisableGoods: $r->bool('SaleExcisableGoods'),
            signOfGambling: $r->bool('SignOfGambling'),
            signOfLottery: $r->bool('SignOfLottery'),
            pawnshop: $r->bool('Pawnshop'),
            assurance: $r->bool('Assurance'),
            marking: $r->bool('Marking'),
            vendingMachine: $r->bool('VendingMachine'),
            cateringServices: $r->bool('CateringServices'),
            wholesaleTrade: $r->bool('WholesaleTrade'),
            automaticMode: $r->bool('AutomaticMode'),
        );
    }
}
