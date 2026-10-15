<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Enums;

/**
 * Признак предмета расчёта (тег 1212 ФФД):
 *
 * - NotApplicable — Не применяется
 * - Goods — Товар (за исключением подакцизного)
 * - ExcisableGoods — Подакцизный товар
 * - Work — Работа
 * - Service — Услуга
 * - GamblingStake — Ставка (азартные игры)
 * - GamblingPrize — Выигрыш (азартные игры)
 * - LotteryTicket — Лотерейный билет или ставка
 * - LotteryPrize — Выигрыш в лотерее
 * - IntellectualProperty — Право на использование РИД или средств индивидуализации
 * - Advance — Аванс, задаток, предоплата и аналогичные предметы расчёта
 * - AgentFee — Агентское вознаграждение
 * - Payout — Выплата (взнос, пени, штраф, вознаграждение, бонус и т.п.)
 * - Other — Иной предмет расчёта
 * - PropertyRight — Имущественное право
 * - NonOperatingIncome — Внереализационный доход
 * - OtherPayments — Иные платежи и взносы
 * - TradeFee — Торговый сбор
 * - TouristTax — Туристический налог
 * - Deposit — Залог
 * - Expense — Расход
 * - PensionContributionIp — Взносы на ОПС ИП
 * - PensionContribution — Взносы на ОПС
 * - MedicalContributionIp — Взносы на ОМС ИП
 * - MedicalContribution — Взносы на ОМС
 * - SocialContribution — Взносы на ОСС
 * - CasinoPayment — Платёж казино
 * - CashWithdrawalByAgent — Выдача денежных средств банковским платёжным агентом
 * - АТНМ — Подакцизный товар с маркировкой без кода (АТНМ)
 * - АТМ — Подакцизный товар с маркировкой с кодом (АТМ)
 * - ТНМ — Товар с маркировкой без кода, не подакцизный (ТНМ)
 * - ТМ — Товар с маркировкой с кодом, не подакцизный (ТМ)
 */
enum SignCalculationObject: int
{
    /** Не применяется. */
    case NotApplicable = 0;
    /** Товар (за исключением подакцизного). */
    case Goods = 1;
    /** Подакцизный товар. */
    case ExcisableGoods = 2;
    /** Работа. */
    case Work = 3;
    /** Услуга. */
    case Service = 4;
    /** Ставка (азартные игры). */
    case GamblingStake = 5;
    /** Выигрыш (азартные игры). */
    case GamblingPrize = 6;
    /** Лотерейный билет или ставка. */
    case LotteryTicket = 7;
    /** Выигрыш в лотерее. */
    case LotteryPrize = 8;
    /** Право на использование РИД или средств индивидуализации. */
    case IntellectualProperty = 9;
    /** Аванс, задаток, предоплата и аналогичные предметы расчёта. */
    case Advance = 10;
    /** Агентское вознаграждение. */
    case AgentFee = 11;
    /** Выплата (взнос, пени, штраф, вознаграждение, бонус и т.п.). */
    case Payout = 12;
    /** Иной предмет расчёта. */
    case Other = 13;
    /** Имущественное право. */
    case PropertyRight = 14;
    /** Внереализационный доход. */
    case NonOperatingIncome = 15;
    /** Иные платежи и взносы. */
    case OtherPayments = 16;
    /** Торговый сбор. */
    case TradeFee = 17;
    /** Туристический налог. */
    case TouristTax = 18;
    /** Залог. */
    case Deposit = 19;
    /** Расход. */
    case Expense = 20;
    /** Взносы на ОПС ИП. */
    case PensionContributionIp = 21;
    /** Взносы на ОПС. */
    case PensionContribution = 22;
    /** Взносы на ОМС ИП. */
    case MedicalContributionIp = 23;
    /** Взносы на ОМС. */
    case MedicalContribution = 24;
    /** Взносы на ОСС. */
    case SocialContribution = 25;
    /** Платёж казино. */
    case CasinoPayment = 26;
    /** Выдача денежных средств банковским платёжным агентом. */
    case CashWithdrawalByAgent = 27;
    /** Подакцизный товар с маркировкой без кода (АТНМ). */
    case АТНМ = 30;
    /** Подакцизный товар с маркировкой с кодом (АТМ). */
    case АТМ = 31;
    /** Товар с маркировкой без кода, не подакцизный (ТНМ). */
    case ТНМ = 32;
    /** Товар с маркировкой с кодом, не подакцизный (ТМ). */
    case ТМ = 33;
}
