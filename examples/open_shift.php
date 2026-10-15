<?php

/**
 * Открытие кассовой смены
 *
 * Запуск:  php examples/open_shift.php
 */

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Skkm\Connector\ServerKkm;

$kkm = new ServerKkm();
$kkm->address = '127.0.0.1:4398';
$kkm->timeout = 30;
$kkm->deviceName = 'Emu';
$kkm->setCashier('Тестовый Кассир');

echo "\nОткрытие смены\n";
if (!$kkm->openShift()) {
    echo "openShift: ok={$kkm->ok} code={$kkm->errorCode} desc={$kkm->errorDescription}\n";
    exit(1);
}

echo "openShift: ok={$kkm->ok} code={$kkm->errorCode} desc={$kkm->errorDescription}\n";
