<?php

declare(strict_types=1);

namespace RBSoftSkkm\Enums;

/**
 * Ставка НДС. В запросе уходит строкой, которую ждёт сервер ККМ:
 * none, 0, 5, 7, 10, 18, 20, 22, 5/105, 7/107, 10/110, 18/118, 20/120, 22/122.
 */
enum TaxRate: int
{
    /** Без НДС */
    case None = 0;
    /** НДС 0% */
    case Vat0 = 1;
    /** НДС 5% */
    case Vat5 = 2;
    /** НДС 7% */
    case Vat7 = 3;
    /** НДС 10% */
    case Vat10 = 4;
    /** НДС 18% */
    case Vat18 = 5;
    /** НДС 20% */
    case Vat20 = 6;
    /** НДС 22% */
    case Vat22 = 7;
    /** Расчётная ставка 5/105 */
    case Vat5_105 = 8;
    /** Расчётная ставка 7/107 */
    case Vat7_107 = 9;
    /** Расчётная ставка 10/110 */
    case Vat10_110 = 10;
    /** Расчётная ставка 18/118 */
    case Vat18_118 = 11;
    /** Расчётная ставка 20/120 */
    case Vat20_120 = 12;
    /** Расчётная ставка 22/122 */
    case Vat22_122 = 13;

    /** Строка ставки для сервера ККМ (аналог TaxRateJsonConverter в C#). */
    public function ToText(): string
    {
        return match ($this) {
            self::None => 'none',
            self::Vat0 => '0',
            self::Vat5 => '5',
            self::Vat7 => '7',
            self::Vat10 => '10',
            self::Vat18 => '18',
            self::Vat20 => '20',
            self::Vat22 => '22',
            self::Vat5_105 => '5/105',
            self::Vat7_107 => '7/107',
            self::Vat10_110 => '10/110',
            self::Vat18_118 => '18/118',
            self::Vat20_120 => '20/120',
            self::Vat22_122 => '22/122',
        };
    }
}
