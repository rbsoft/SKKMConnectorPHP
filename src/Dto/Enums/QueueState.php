<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Enums;

/**
 * Состояние очереди печати.
 */
enum QueueState: int
{
    /** Остановлена. */
    case Stopped = 0;
    /** Выполняется. */
    case Running = 1;
    /** Приостановлена. */
    case Paused = 2;
    /** Останавливается. */
    case StopPending = 3;
    /** Возобновляется. */
    case ContinuePending = 4;
    /** Переполнение очереди. */
    case QueueOverflow = 5;
}
