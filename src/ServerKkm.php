<?php

declare(strict_types=1);

namespace Skkm\Connector;

use Skkm\Connector\Core\Api;
use Skkm\Connector\Core\CheckInput;
use Skkm\Connector\Core\Builders;
use Skkm\Connector\Core\Connection;
use Skkm\Connector\Core\Internals;
use Skkm\Connector\Core\Requests;
use Skkm\Connector\Core\Response;
use Skkm\Connector\Core\State;
use Skkm\Connector\Data\KkmTransport;

/**
 * Клиент Сервера ККМ 4.0.
 */
final class ServerKkm
{
    use Connection;
    use CheckInput;
    use State;
    use Response;
    use Internals;
    use Requests;
    use Api;
    use Builders;

    public function __construct(?KkmTransport $transport = null)
    {
        $this->http = $transport ?? new KkmTransport();
        $this->shiftsFrom = date('Y-m-d', strtotime('-7 days') ?: time());
        $this->shiftsTo = date('Y-m-d');
    }

    /** Отменяет текущий HTTP-запрос к серверу ККМ. */
    public function cancel(): void
    {
        $this->http->cancel();
    }

    /** Освобождает HTTP-соединение. После этого создайте новый экземпляр. */
    public function close(): void
    {
        $this->http->close();
    }
}
