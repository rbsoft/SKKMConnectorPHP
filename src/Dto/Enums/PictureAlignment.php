<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Enums;

/**
 * Выравнивание изображения при печати или загрузке в ККТ:
 *
 * - Left — По левому краю
 * - Center — По центру
 * - Right — По правому краю
 */
enum PictureAlignment: int
{
    /** По левому краю. */
    case Left = 1;
    /** По центру. */
    case Center = 2;
    /** По правому краю. */
    case Right = 3;
}
