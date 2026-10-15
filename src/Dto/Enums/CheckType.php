<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Enums;

/**
 * Тип чека:
 *
 * - Text — Текст
 * - Sale — Продажа (приход)
 * - SaleReturn — Возврат (возврат прихода)
 * - Purchase — Покупка (расход)
 * - PurchaseReturn — Возврат покупки (возврат расхода)
 * - CorrectionSale — Чек коррекции прихода
 * - CorrectionSaleReturn — Чек коррекции возврата прихода
 * - CorrectionPurchase — Чек коррекции расхода
 * - CorrectionPurchaseReturn — Чек коррекции возврата расхода
 * - Slip — Слип, нефискальный документ
 * - Fiscalization — Фискализация
 * - OpenShift — Открытие смены
 * - CloseShift — Z-отчёт
 * - ReportX — X-отчёт
 * - ReportSettlement — Отчёт о состоянии расчётов
 * - CashOut — Выемка
 * - CashIn — Внесение
 * - OpenCashDrawer — Открытие денежного ящика
 * - CopyFromFn — Копия из ФН
 * - DocumentCopy — Дубликат документа
 */
enum CheckType: int
{
    /** Текст. */
    case Text = 0;

    /** Продажа (приход). */
    case Sale = 1;

    /** Возврат (возврат прихода). */
    case SaleReturn = 2;

    /** Покупка (расход). */
    case Purchase = 3;

    /** Возврат покупки (возврат расхода). */
    case PurchaseReturn = 4;

    /** Чек коррекции прихода. */
    case CorrectionSale = 5;

    /** Чек коррекции возврата прихода. */
    case CorrectionSaleReturn = 6;

    /** Чек коррекции расхода. */
    case CorrectionPurchase = 7;

    /** Чек коррекции возврата расхода. */
    case CorrectionPurchaseReturn = 8;

    /** Слип. */
    case Slip = 9;

    /** Фискализация. */
    case Fiscalization = 10;

    /** Открытие смены. */
    case OpenShift = 11;

    /** Закрытие смены (Z-отчёт). */
    case CloseShift = 12;

    /** X-отчёт. */
    case ReportX = 13;

    /** Отчёт о состоянии расчётов. */
    case ReportSettlement = 14;

    /** Выемка. */
    case CashOut = 20;

    /** Внесение. */
    case CashIn = 21;

    /** Открытие денежного ящика. */
    case OpenCashDrawer = 22;

    /** Копия из ФН. */
    case CopyFromFn = 23;
    
    /** Дубликат документа. */
    case DocumentCopy = 24;
}
