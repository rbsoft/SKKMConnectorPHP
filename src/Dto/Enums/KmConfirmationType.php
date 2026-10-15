<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Enums;

/**
 * Признак подтверждения кода маркировки при закрытии сессии регистрации:
 *
 * - Included — Код маркировки включён в документ реализации
 * - NotIncluded — Код маркировки не включён в документ реализации
 */
enum KmConfirmationType: int
{
    /** Код маркировки включён в документ реализации. */
    case Included = 0;
    /** Код маркировки не включён в документ реализации. */
    case NotIncluded = 1;
}
