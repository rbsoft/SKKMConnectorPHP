<?php

declare(strict_types=1);

namespace RBSoftSkkm\Enums;

/**
 * Статус локального модуля Честного знака.
 */
enum LocalModuleStatus: int
{
    /** Неизвестно. */
    case Unknown = 0;
    /** Готов. */
    case Ready = 1;
    /** Инициализация. */
    case Initialization = 2;
    /** Ошибка. */
    case Failure = 3;
    /** Не настроен. */
    case NotConfigured = 4;
}
