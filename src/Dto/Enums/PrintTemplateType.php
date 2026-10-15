<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Enums;

/**
 * Тип печатного шаблона:
 *
 * - Advertisement — Реклама
 * - CheckLines — Строки чека
 * - HeaderOrFooter — Шапка или подвал чека
 */
enum PrintTemplateType: int
{
    /** Реклама. */
    case Advertisement = 0;
    /** Строки чека. */
    case CheckLines = 1;
    /** Шапка или подвал чека. */
    case HeaderOrFooter = 2;
}
