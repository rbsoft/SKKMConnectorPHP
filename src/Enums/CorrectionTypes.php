<?php

declare(strict_types=1);

namespace RBSoftSkkm\Enums;

/**
 * Тип коррекции
 */
enum CorrectionTypes: int
{
    /** Самостоятельно */
    case OnOwn = 0;
    /** По предписанию налогового органа */
    case AsPrescribed = 1;
}
