<?php

declare(strict_types=1);

namespace RBSoftSkkm\Enums;

/**
 * Статус лицензии Сервера ККМ.
 */
enum LicenseStatus: int
{
    /** Проверка ещё не проводилась. */
    case None = 0;
    /** Лицензия присутствует. */
    case Ok = 1;
    /** Лицензия отсутствует. */
    case Fail = 2;
    /** Лицензия заблокирована. */
    case Blocked = 3;
}
