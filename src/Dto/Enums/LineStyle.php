<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Enums;

/**
 * Стиль разделительной линии:
 *
 * - Solid — Сплошная линия (по умолчанию)
 * - Bold — Жирная линия
 * - Dashed — Штриховая линия
 * - Dotted — Пунктирная линия
 * - Double — Двойная линия
 */
enum LineStyle: int
{
    /** Сплошная линия (по умолчанию). */
    case Solid = 0;
    
    /** Жирная линия. */
    case Bold = 1;
    
    /** Штриховая линия. */
    case Dashed = 2;
    
    /** Пунктирная линия. */
    case Dotted = 3;
    
    /** Двойная линия. */
    case Double = 4;
}
