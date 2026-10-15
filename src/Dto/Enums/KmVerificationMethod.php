<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Enums;

/**
 * Способ проверки кода маркировки.
 */
enum KmVerificationMethod: int
{
    /** Не проверялся. */
    case None = 0;
    /** ТС ПИоТ. */
    case TsPiot = 1;
    /** ГИС МТ. */
    case GisMt = 2;
    /** ЛМЧЗ. */
    case Lmcz = 3;
    /** ТС ПИоТ + ЛМЧЗ. */
    case TsPiotLmcz = 4;
}
