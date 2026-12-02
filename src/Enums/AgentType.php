<?php

declare(strict_types=1);

namespace RBSoftSkkm\Enums;

/**
 * Признак агента (тег 1222 ФФД)
 */
enum AgentType: int
{
    /** Банковский платежный агент */
    case BankPaymentAgent = 0;
    /** Банковский платежный субагент */
    case BankPaymentSubagent = 1;
    /** Платежный агент */
    case PaymentAgent = 2;
    /** Платёжный субагент */
    case PaymentSubagent = 3;
    /** Поверенный */
    case Attorney = 4;
    /** Комиссионер */
    case Commissioner = 5;
    /** Агент (иной тип) */
    case Agent = 6;
}
