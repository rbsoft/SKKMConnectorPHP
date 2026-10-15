<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Enums;

/**
 * Статус проверки кода маркировки (результат проверки КМ в позиции).
 */
enum KmResultCheckStatus: int
{
    /** Возможна реализация (восстанавливаемый статус). */
    case Recoverable = 0;
    /** Реализован. */
    case Realized = 1;
    /** Заблокирован. */
    case Blocked = 2;
    /** Возвращён. */
    case Returned = 3;
    /** Проверен. */
    case Checked = 4;
    /** В обороте (реализуемый). */
    case Realizable = 5;
}
