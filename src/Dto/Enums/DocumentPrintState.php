<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Enums;

/**
 * Состояние документа в очереди печати.
 */
enum DocumentPrintState: int
{
    /** Документ не найден. */
    case NotFound = -1;
    /** Начало печати. */
    case BeginPrinting = 0;
    /** Напечатан. */
    case Printed = 1;
    /** Ошибка печати. */
    case PrintingError = 2;
    /** Повтор печати. */
    case PrintingRepeat = 3;
    /** Добавлен в очередь. */
    case AddedToQueue = 4;
    /** Удалён из очереди. */
    case RemovedFromQueue = 5;
    /** Не добавлен в очередь. */
    case NotAddedToQueue = 6;
    /** Некорректный тип задания. */
    case IncorrectTaskType = 7;
    /** Неизвестный тип задания. */
    case UnknownTaskType = 8;
    /** Устройство назначено пулу. */
    case PoolDeviceAssigned = 9;
    /** Устройство удалено из пула. */
    case PoolDeviceErased = 10;
    /** Печать выполняется. */
    case Printing = 11;
    /** Начало открытия чека. */
    case BeginOpenCheck = 12;
    /** Начало закрытия чека. */
    case BeginCloseCheck = 13;
    /** Печать невозможна. */
    case CantPrinting = 14;
    /** Восстановление невозможно. */
    case CantReanimation = 15;
    /** Восстановление выполнено успешно. */
    case ReanimationSuccessed = 16;
    /** Бумага не найдена. */
    case PaperNotFound = 17;
    /** Печать с коррекцией. */
    case PrintingWithCorrection = 18;
}
