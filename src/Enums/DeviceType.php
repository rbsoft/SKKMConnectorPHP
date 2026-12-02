<?php

declare(strict_types=1);

namespace RBSoftSkkm\Enums;

/**
 * Тип драйвера устройства
 */
enum DeviceType: int
{
    /** Shtrih */
    case Shtrih = 1;
    /** 1С(4.7) */
    case Native1C = 2;
    /** Atol */
    case AtolFRv10 = 3;
    /** RrElectro */
    case RrElectro = 4;
    /** 1С(5.0) */
    case Native1C5000 = 5;
    /** ККТ-Лаб */
    case KktLab = 6;
    /** Торговый баланс */
    case TorgBalance = 7;
    /** Эмулятор */
    case EmulatorFR = 100;
}
