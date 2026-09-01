<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Enums;

/**
 * Выравнивание строки или штрихкода при печати.
 */
enum PrintAlignment: int
{
    /** По левому краю. */
    case Left = 0;
    /** По правому краю. */
    case Right = 1;
    /** По центру. */
    case Center = 2;
    /** На всю ширину. */
    case Width = 3;
}
