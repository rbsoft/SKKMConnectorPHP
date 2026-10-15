<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Enums;

/**
 * Класс (тип) устройства.
 */
enum DeviceClass: int
{
    /** Принтер */
    case Printer = 1;
    /** Чековый принтер */
    case CheckPrinter = 2;
    /** Фискальный регистратор (не онлайн-ККМ). */
    case Fr = 3;
    /** Онлайн-ККМ, применяемая в РФ в соответствии с ФЗ-54. */
    case Kkt = 4;
    /** Эквайринговый терминал. */
    case Acquiring = 5;
    /** Терминал сбора данных. */
    case Tsd = 6;
    /** Электронные весы. */
    case Weigher = 7;
    /** Электронные весы с печатью этикеток. */
    case LabelWeigher = 8;
    /** Сканер штрихкодов. */
    case BarcodeScanner = 9;
}
