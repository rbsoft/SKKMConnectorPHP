<?php

declare(strict_types=1);

namespace RBSoftSkkm\Enums;

/**
 * Выравнивание изображения при печати или загрузке в ККТ
 */
enum PictureAlignment: int
{
    /** По левому краю */
    case Left = 1;
    /** По центру */
    case Center = 2;
    /** По правому краю */
    case Right = 3;
}
