<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Enums;

/**
 * Метод подключения устройства.
 */
enum ConnectionMethod: int
{
    /** COM-порт. */
    case Com = 0;
    /** TCP/IP. */
    case TcpIp = 1;
}
