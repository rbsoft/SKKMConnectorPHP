<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Enums;

/**
 * Система налогообложения.
 */
enum TaxSystem: int
{
    /** ОСН — общая система налогообложения. */
    case Osn = 0;
    /** УСН (доход). */
    case Usn = 1;
    /** УСН доход минус расход (УСНД_Р). */
    case UsnIncomeMinusExpense = 2;
    /** ЕНВД. */
    case Envd = 3;
    /** ЕСН. */
    case Esn = 4;
    /** ПСН. */
    case Psn = 5;
}
