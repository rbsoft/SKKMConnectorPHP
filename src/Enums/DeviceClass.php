<?php

declare(strict_types=1);

namespace RBSoftSkkm\Enums;

/**
 * Класс (тип) устройства
 */
enum DeviceClass: int
{
    /** Принтер */
    case Printer = 1;
    /** Чековый принтер */
    case CheckPrinter = 2;
    /** Фискальный регистратор */
    case Fr = 3;
    /** ККТ */
    case Kkt = 4;
    /** Эквайринг */
    case Acquiring = 5;
    /** Терминал сбора данных */
    case Tsd = 6;
    /** Весы */
    case Weigher = 7;
    /** Весы с печатью этикеток */
    case LabelWeigher = 8;
    /** Сканер штрихкода */
    case BarcodeScanner = 9;
}
