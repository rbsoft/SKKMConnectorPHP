<?php

/**
 * Проверка связи с Сервером ККМ (только чтение, ничего не печатает).
 *
 * Запуск:  php examples/check_connection.php
 */

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Skkm\Connector\ServerKkm;

$kkm = new ServerKkm();
$kkm->address = '127.0.0.1:4398';
$kkm->timeout = 10;
// $kkm->token = 'ВАШ_ТОКЕН'; // если на сервере выключен анонимный доступ

echo "=== ping ===\n";
$kkm->ping();
echo "ok={$kkm->ok} code={$kkm->errorCode} desc={$kkm->errorDescription}\n";
if ($kkm->serverProduct !== '' || $kkm->serverVersion !== '') {
    echo "product={$kkm->serverProduct} version={$kkm->serverVersion}\n";
}
echo "\n";

echo "=== список ККТ ===\n";
if (!$kkm->getDeviceList()) {
    echo "Ошибка: {$kkm->errorDescription}\n";
    exit(1);
}
foreach ($kkm->devices as $device) {
    echo " - {$device->deviceName}  ({$device->deviceStatusDescription})\n";
}

echo "\n=== статус устройства 'Emu' ===\n";
$kkm->deviceName = 'Emu';
if ($kkm->getStatus()) {
    echo "смена №{$kkm->shiftNumber}, документ №{$kkm->checkNumber}, ширина строки {$kkm->lineLength}\n";
} else {
    echo "Ошибка: {$kkm->errorDescription}\n";
}
