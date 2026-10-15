<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Enums;

/**
 * Планируемый статус товара при проверке кода маркировки (таблица 105 ФФД):
 *
 * - NotSpecified — Не задан (значение по умолчанию в запросе)
 * - Sold — Реализован
 * - InSale — Мерный товар в стадии реализации
 * - Returned — Возвращён
 * - PartiallyReturned — Часть товара возвращена
 * - Unchanged — Статус не изменился
 */
enum MarkingPlannedStatus: int
{
    /** Не задан (значение по умолчанию в запросе). */
    case NotSpecified = 0;
    /** Реализован. */
    case Sold = 1;
    /** Мерный товар в стадии реализации. */
    case InSale = 2;
    /** Возвращён. */
    case Returned = 3;
    /** Часть товара возвращена. */
    case PartiallyReturned = 4;
    /** Статус не изменился. */
    case Unchanged = 255;
}
