<?php

declare(strict_types=1);

namespace RBSoftSkkm\Enums;

/**
 * Выравнивание строки или штрихкода при печати
 */
enum PrintAlignment: int
{
    /** По левому краю */
    case Left = 0;
    /** По центру */
    case Center = 1;
    /** По правому краю */
    case Right = 2;
    /** На всю ширину */
    case Width = 3;
}
