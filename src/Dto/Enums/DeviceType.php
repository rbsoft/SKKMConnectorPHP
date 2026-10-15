<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Enums;

/**
 * Тип драйвера устройства:
 *
 * - Shtrih — Shtrih
 * - Native1C — 1С(4.7)
 * - AtolFRv10 — Atol
 * - RrElectro — RrElectro
 * - Native1C5000 — 1С(5.0)
 * - KktLab — KktLab
 * - TorgBalance — ТоргБаланс
 * - EmulatorFR — Эмулятор
 */
enum DeviceType: int
{
    /** Shtrih. */
    case Shtrih = 1;
    
    /** 1С (4.7). */
    case Native1C = 2;
    
    /** Atol */
    case AtolFRv10 = 3;
    
    /** RrElectro. */
    case RrElectro = 4;
    
    /** 1С (5.0). */
    case Native1C5000 = 5;

    /** KktLab. */
    case KktLab = 6;

    /** ТоргБаланс. */
    case TorgBalance = 7;

    /** Эмулятор. */
    case EmulatorFR = 100;
}
