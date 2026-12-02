<?php

declare(strict_types=1);

namespace RBSoftSkkm\Enums;

/**
 * Часовая зона места расчёта (тег 1011 ФФД)
 */
enum CheckTimeZone: int
{
    /** Авто (из настроек ККТ) */
    case Auto = 0;
    /** 1-я часовая зона (МСК−1, UTC+2) */
    case MskMinus1 = 1;
    /** 2-я часовая зона (МСК, UTC+3) */
    case Msk = 2;
    /** 3-я часовая зона (МСК+1, UTC+4) */
    case MskPlus1 = 3;
    /** 4-я часовая зона (МСК+2, UTC+5) */
    case MskPlus2 = 4;
    /** 5-я часовая зона (МСК+3, UTC+6) */
    case MskPlus3 = 5;
    /** 6-я часовая зона (МСК+4, UTC+7) */
    case MskPlus4 = 6;
    /** 7-я часовая зона (МСК+5, UTC+8) */
    case MskPlus5 = 7;
    /** 8-я часовая зона (МСК+6, UTC+9) */
    case MskPlus6 = 8;
    /** 9-я часовая зона (МСК+7, UTC+10) */
    case MskPlus7 = 9;
    /** 10-я часовая зона (МСК+8, UTC+11) */
    case MskPlus8 = 10;
    /** 11-я часовая зона (МСК+9, UTC+12) */
    case MskPlus9 = 11;
}
