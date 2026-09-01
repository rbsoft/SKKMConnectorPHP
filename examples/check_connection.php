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
$kkm->host = '127.0.0.1';   // адрес сервера ККМ
$kkm->port = 4398;          // порт
$kkm->timeout = 10;
// $kkm->token = 'ВАШ_ТОКЕН'; // если на сервере выключен анонимный доступ

echo "=== ping ===\n";
$kkm->ping();
echo "ok={$kkm->ok} code={$kkm->errorCode} desc={$kkm->errorDescription}\n\n";

echo "=== список ККТ ===\n";
$kkm->getDeviceList();
if (!$kkm->ok) {
    echo "Ошибка: {$kkm->errorDescription}\n";
    exit(1);
}
foreach ($kkm->devices as $device) {
    $name = is_array($device) ? ($device['DeviceName'] ?? '?') : '?';
    $st = is_array($device) ? ($device['DeviceStatusDescription'] ?? '') : '';
    echo " - {$name}  ({$st})\n";
}

echo "\n=== статус устройства 'Emu' ===\n";
$kkm->deviceName = 'Emu';
$kkm->getStatus();
if ($kkm->ok) {
    echo "смена №{$kkm->shiftNumber}, документ №{$kkm->checkNumber}, ширина строки {$kkm->lineLength}\n";
} else {
    echo "Ошибка: {$kkm->errorDescription}\n";
}
