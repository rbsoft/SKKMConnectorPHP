<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Enums;

/**
 * Статус локального модуля проверки маркировки.
 */
enum LocalModuleStatus: int
{
    /** Неизвестно. */
    case Unknown = 0;
    /** Готов к работе. */
    case Ready = 1;
    /** Инициализация. */
    case Initialization = 2;
    /** Сбой. */
    case Failure = 3;
    /** Не настроен. */
    case NotConfigured = 4;
}
