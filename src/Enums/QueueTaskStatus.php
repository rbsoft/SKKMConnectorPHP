<?php

declare(strict_types=1);

namespace RBSoftSkkm\Enums;

/**
 * Статус выполнения задачи печати в очереди
 */
enum QueueTaskStatus: int
{
    /** Новое задание */
    case New = 0;
    /** Отправлено на печать */
    case Sent = 1;
    /** Выполнено */
    case Ok = 2;
    /** Ошибка */
    case Error = -1;
}
