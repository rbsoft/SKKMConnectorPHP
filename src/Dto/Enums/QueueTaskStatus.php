<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Enums;

/**
 * Статус выполнения задачи печати в очереди.
 */
enum QueueTaskStatus: int
{
    /** Задача вернулась из обработки с ошибкой. */
    case Error = -1;
    /** Новая задача, обработка ещё не началась (в очереди). */
    case New = 0;
    /** Задача отправлена на выполнение. */
    case Sent = 1;
    /** Задача удачно обработана. */
    case Ok = 2;
}
