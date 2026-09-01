<?php

declare(strict_types=1);

namespace Skkm\Connector;

use Skkm\Connector\Core\Api;
use Skkm\Connector\Core\CheckInput;
use Skkm\Connector\Core\Connection;
use Skkm\Connector\Core\Internals;
use Skkm\Connector\Core\Requests;
use Skkm\Connector\Core\State;
use Skkm\Connector\Data\KkmTransport;
use Skkm\Connector\Dto\Payments;

/**
 * Клиент Сервера ККМ 4.0.
 */
final class ServerKkm
{
    use Connection;
    use CheckInput;
    use State;
    use Internals;
    use Requests;
    use Api;

    public function __construct(?KkmTransport $transport = null)
    {
        $this->http = $transport ?? new KkmTransport();
        $this->payments = new Payments();
    }
}
