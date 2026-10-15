<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Enums;

/**
 * Состояние кассовой смены:
 *
 * - Closed — Смена закрыта
 * - Opened — Смена открыта
 * - Expired — Смена истекла (открыта более 24 часов)
 */
enum ShiftState: int
{
    /** Смена закрыта. */
    case Closed = 1;
    /** Смена открыта. */
    case Opened = 2;
    /** Смена истекла (открыта более 24 часов). */
    case Expired = 3;
}
