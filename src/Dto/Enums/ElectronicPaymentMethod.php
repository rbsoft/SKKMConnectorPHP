<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Enums;

/**
 * Признак способа оплаты безналичными:
 *
 * - FullPrepayment — Предоплата 100%
 * - PartialPrepayment — Предоплата
 * - Advance — Аванс
 * - FullPayment — Полный расчёт
 * - PartialPaymentAndCredit — Частичный расчёт и кредит
 * - CreditTransfer — Передача в кредит
 * - CreditPayment — Оплата кредита
 */
enum ElectronicPaymentMethod: int
{
    /** Предоплата 100%. */
    case FullPrepayment = 0;
    /** Предоплата. */
    case PartialPrepayment = 1;
    /** Аванс. */
    case Advance = 2;
    /** Полный расчёт. */
    case FullPayment = 3;
    /** Частичный расчёт и кредит. */
    case PartialPaymentAndCredit = 4;
    /** Передача в кредит. */
    case CreditTransfer = 5;
    /** Оплата кредита. */
    case CreditPayment = 6;
}
