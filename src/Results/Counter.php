<?php

declare(strict_types=1);

namespace RBSoftSkkm\Results;

/**
 * Строка таблицы счётчиков (SkkmConnector::$Counter) — итоги по одному типу операции.
 */
final class Counter
{
    public function __construct(
        /** Тип операции: «Приход», «Возврат прихода», «Расход», «Возврат расхода». */
        public readonly string $Operation = '',
        /** Количество операций. */
        public readonly int $Count = 0,
        /** Сумма операций. */
        public readonly float $Sum = 0,
        /** Количество коррекций этого типа операции. */
        public readonly int $SalesCorrectionCount = 0,
        /** Сумма коррекций этого типа операции. */
        public readonly float $SalesCorrectionSum = 0,
        /** Сумма оплат наличными. */
        public readonly float $Cash = 0,
        /** Сумма оплат безналичными. */
        public readonly float $Electronically = 0,
        /** Сумма оплат авансом. */
        public readonly float $Prepaid = 0,
        /** Сумма оплат в кредит. */
        public readonly float $Credit = 0,
        /** Сумма оплат встречным предоставлением. */
        public readonly float $Barter = 0,
        /** Сумма предоставленных скидок. */
        public readonly float $DiscountSum = 0,
        /** Количество предоставленных скидок. */
        public readonly int $DiscountCount = 0,
        /** Сумма надбавок. */
        public readonly float $AddingSum = 0,
        /** Количество надбавок. */
        public readonly int $AddingCount = 0,
    ) {
    }
}
