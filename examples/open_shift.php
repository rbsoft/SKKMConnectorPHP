<?php

/**
 * Печать тестового чека продажи
 */

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Skkm\Connector\Dto\Cashier;
use Skkm\Connector\Dto\CorrectionData;
use Skkm\Connector\Dto\Enums\CheckType;
use Skkm\Connector\Dto\Enums\CorrectionTypes;
use Skkm\Connector\Dto\Enums\TaxSystem;
use Skkm\Connector\Dto\Positions\FiscalLine;
use Skkm\Connector\ServerKkm;

$kkm = new ServerKkm();
$kkm->host = 'localhost';
$kkm->port = 4398;
$kkm->timeout = 30;
$kkm->deviceName = 'Emu';

$kkm->cashier = new Cashier(name: 'Тестовый Кассир');

echo "\nОткрытие смены\n";
$kkm->openShift();

echo "openShift: ok={$kkm->ok} code={$kkm->errorCode} desc={$kkm->errorDescription}\n";