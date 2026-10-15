<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Enums;

/**
 * Код причины перерегистрации ККТ:
 *
 * - FnReplacement — Замена ФН
 * - OfdReplacement — Замена ОФД
 * - RequisitesChange — Изменение реквизитов
 * - SettingsChange — Изменение настроек ККТ
 */
enum FiscalizationReasonCode: int
{
    /** Замена ФН. */
    case FnReplacement = 1;
    /** Замена ОФД. */
    case OfdReplacement = 2;
    /** Изменение реквизитов. */
    case RequisitesChange = 3;
    /** Изменение настроек ККТ. */
    case SettingsChange = 4;
}
