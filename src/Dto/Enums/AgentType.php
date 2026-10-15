<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Enums;

/**
 * Признак агента (тег 1222 ФФД):
 *
 * - BankPaymentAgent — Банковский платёжный агент
 * - BankPaymentSubagent — Банковский платёжный субагент
 * - PaymentAgent — Платёжный агент
 * - PaymentSubagent — Платёжный субагент
 * - Attorney — Поверенный
 * - Commissioner — Комиссионер
 * - Agent — Агент (иной тип)
 */
enum AgentType: int
{
    /** Банковский платёжный агент. */
    case BankPaymentAgent = 0;
    /** Банковский платёжный субагент. */
    case BankPaymentSubagent = 1;
    /** Платёжный агент. */
    case PaymentAgent = 2;
    /** Платёжный субагент. */
    case PaymentSubagent = 3;
    /** Поверенный. */
    case Attorney = 4;
    /** Комиссионер. */
    case Commissioner = 5;
    /** Агент (иной тип). */
    case Agent = 6;
}
