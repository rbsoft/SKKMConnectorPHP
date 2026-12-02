<?php

declare(strict_types=1);

namespace RBSoftSkkm\Enums;

/**
 * Признак подтверждения кода маркировки при закрытии сессии регистрации
 */
enum KmConfirmationType: int
{
    /** Код маркировки включён в документ реализации */
    case Included = 0;
    /** Код маркировки не включён в документ реализации */
    case NotIncluded = 1;
}
