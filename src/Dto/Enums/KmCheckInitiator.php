<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Enums;

/**
 * Инициатор проверки кода маркировки.
 */
enum KmCheckInitiator: int
{
    /** По запросу (RequestKM). */
    case Request = 0;
    /** Из интерфейса. */
    case Interface = 1;
    /** В составе чека. */
    case InReceipt = 2;
}
