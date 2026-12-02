<?php

declare(strict_types=1);

namespace RBSoftSkkm\Enums;

/**
 * Признак способа расчёта (тег 1214 ФФД)
 */
enum SignMethodCalculation: int
{
    /** Не применяется */
    case NotApplicable = 0;
    /** Предоплата полная */
    case FullPrepayment = 1;
    /** Предоплата частичная */
    case PartialPrepayment = 2;
    /** Аванс */
    case Advance = 3;
    /** Полная оплата */
    case FullPayment = 4;
    /** Частичная оплата и кредит */
    case PartialPaymentAndCredit = 5;
    /** Передача в кредит */
    case CreditTransfer = 6;
    /** Оплата кредита */
    case CreditPayment = 7;
}
