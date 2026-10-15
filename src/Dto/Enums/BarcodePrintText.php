<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Enums;

/**
 * Способ печати текста штрихкода (для одномерных):
 *
 * - None — Не печатать
 * - Below — Снизу
 * - Above — Сверху
 * - AboveAndBelow — Сверху и снизу
 */
enum BarcodePrintText: int
{
    /** Не печатать. */
    case None = 0;
    /** Печатать снизу. */
    case Below = 1;
    /** Печатать сверху. */
    case Above = 2;
    /** Печатать сверху и снизу. */
    case AboveAndBelow = 3;
}
