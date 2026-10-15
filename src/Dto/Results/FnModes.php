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
        /** Принтер в автомате */
        public readonly bool $printerAutomatic,
        /** Автономный режим (без передачи в ОФД) */
        public readonly bool $offlineMode,
        /** Признак расчетов за услуги */
        public readonly bool $serviceSign,
        /** Признак формирования БСО */
        public readonly bool $bsoSign,
        /** ККТ для расчетов только в Интернет */
        public readonly bool $calcOnlineSign,
        /** Шифрование данных */
        public readonly bool $dataEncryption,
        /** Продажа подакцизного товара */
        public readonly bool $saleExcisableGoods,
        /** Признак проведения азартных игр */
        public readonly bool $signOfGambling,
        /** Признак проведения лотереи */
        public readonly bool $signOfLottery,
        /** Ломбард */
        public readonly bool $pawnshop,
        /** Страхование */
        public readonly bool $assurance,
        /** Продажа маркированного товара */
        public readonly bool $marking,
        /** Вендинговый автомат */
        public readonly bool $vendingMachine,
        /** Общественное питание */
        public readonly bool $cateringServices,
        /** Оптовая торговля */
        public readonly bool $wholesaleTrade,
        /** Автоматический режим */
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
