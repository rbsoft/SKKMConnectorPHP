<?php

declare(strict_types=1);

namespace RBSoftSkkm\Enums;

/**
 * Признак способа оплаты безналичными
 */
enum ElectronicPaymentMethod: int
{
    /** Предоплата 100% */
    case FullPrepayment = 0;
    /** Предоплата */
    case PartialPrepayment = 1;
    /** Аванс */
    case Advance = 2;
    /** Полный расчёт */
    case FullPayment = 3;
    /** Частичный расчёт и кредит */
    case PartialPaymentAndCredit = 4;
    /** Передача в кредит */
    case CreditTransfer = 5;
    /** Оплата кредита */
    case CreditPayment = 6;
}
