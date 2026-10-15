<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Enums;

/**
 * Тип строки печатного шаблона / печатной формы:
 *
 * - Fiscal — Фискальная
 * - Text — Текстовая
 * - Barcode — Штрихкод
 * - Picture — Изображение
 * - Separator — Разделительная линия
 */
enum PrintLineType: int
{
    /** Фискальная строка. */
    case Fiscal = 0;
    /** Текстовая строка. */
    case Text = 1;
    /** Штрихкод. */
    case Barcode = 2;
    /** Изображение. */
    case Picture = 3;
    /** Разделительная линия. */
    case Separator = 4;
}
