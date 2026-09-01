<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Enums;

/**
 * Шрифт текстовой строки документа.
 */
enum PrintFont: int
{
    /** Обычный. */
    case Normal = 0;
    /** Жирный. */
    case Bold = 1;
    /** Мелкий. */
    case Small = 2;
    /** Средний. */
    case Medium = 3;
    /** Крупный. */
    case Big = 4;
    /** Заголовок 1. */
    case H1 = 5;
    /** Заголовок 2. */
    case H2 = 6;
    /** Заголовок 3. */
    case H3 = 7;
    /** Заголовок 4. */
    case H4 = 8;
    /** Заголовок 5. */
    case H5 = 9;
}
