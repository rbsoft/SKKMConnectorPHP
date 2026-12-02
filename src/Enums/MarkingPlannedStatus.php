<?php

declare(strict_types=1);

namespace RBSoftSkkm\Enums;

/**
 * Планируемый статус товара при проверке кода маркировки (таблица 105 ФФД)
 */
enum MarkingPlannedStatus: int
{
    /** Не задан (значение по умолчанию в запросе) */
    case NotSpecified = 0;
    /** Реализован */
    case Sold = 1;
    /** Мерный товар в стадии реализации */
    case InSale = 2;
    /** Возвращён */
    case Returned = 3;
    /** Часть товара возвращена */
    case PartiallyReturned = 4;
    /** Штучный товар в стадии реализации */
    case PieceInSale = 5;
    /** Мерный товар реализован */
    case MeasuredSold = 6;
    /** Статус не изменился */
    case Unchanged = 255;
}
