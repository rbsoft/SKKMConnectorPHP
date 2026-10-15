<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Enums;

/**
 * Мера количества предмета расчёта (таблица 114 ФФД):
 *
 * - Piece — Штука или единица (поштучная реализация)
 * - Gram — Грамм
 * - Kilogram — Килограмм
 * - Tonne — Тонна
 * - Centimeter — Сантиметр
 * - Decimeter — Дециметр
 * - Meter — Метр
 * - SquareCentimeter — Квадратный сантиметр
 * - SquareDecimeter — Квадратный дециметр
 * - SquareMeter — Квадратный метр
 * - Milliliter — Миллилитр
 * - Liter — Литр
 * - CubicMeter — Кубический метр
 * - KilowattHour — Киловатт-час
 * - Gigacalorie — Гигакалория
 * - Day — Сутки
 * - Hour — Час
 * - Minute — Минута
 * - Second — Секунда
 * - Kilobyte — Килобайт
 * - Megabyte — Мегабайт
 * - Gigabyte — Гигабайт
 * - Terabyte — Терабайт
 * - Other — Иная единица измерения
 */
enum MeasureOfQuantity: int
{
    /** Штука или единица (поштучная реализация). */
    case Piece = 0;
    /** Грамм. */
    case Gram = 10;
    /** Килограмм. */
    case Kilogram = 11;
    /** Тонна. */
    case Tonne = 12;
    /** Сантиметр. */
    case Centimeter = 20;
    /** Дециметр. */
    case Decimeter = 21;
    /** Метр. */
    case Meter = 22;
    /** Квадратный сантиметр. */
    case SquareCentimeter = 30;
    /** Квадратный дециметр. */
    case SquareDecimeter = 31;
    /** Квадратный метр. */
    case SquareMeter = 32;
    /** Миллилитр. */
    case Milliliter = 40;
    /** Литр. */
    case Liter = 41;
    /** Кубический метр. */
    case CubicMeter = 42;
    /** Киловатт-час. */
    case KilowattHour = 50;
    /** Гигакалория. */
    case Gigacalorie = 51;
    /** Сутки. */
    case Day = 70;
    /** Час. */
    case Hour = 71;
    /** Минута. */
    case Minute = 72;
    /** Секунда. */
    case Second = 73;
    /** Килобайт. */
    case Kilobyte = 80;
    /** Мегабайт. */
    case Megabyte = 81;
    /** Гигабайт. */
    case Gigabyte = 82;
    /** Терабайт. */
    case Terabyte = 83;
    /** Иная единица измерения. */
    case Other = 255;
}
