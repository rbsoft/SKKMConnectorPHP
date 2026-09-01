<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Enums;

/**
 * Тип коррекции: 0 — самостоятельно; 1 — по предписанию налогового органа.
 *
 * В C# кейсы названы кириллицей; здесь — латиницей.
 */
enum CorrectionTypes: int
{
    /** Самостоятельно. */
    case Independent = 0;
    
    /** По предписанию налогового органа (рекомендуется указать номер предписания). */
    case ByPrescription = 1;
}
