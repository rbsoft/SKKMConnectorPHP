<?php

/**
 * Печать тестового чека продажи
 */

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Skkm\Connector\Dto\Cashier;
use Skkm\Connector\Dto\Enums\CheckType;
use Skkm\Connector\Dto\Enums\TaxSystem;
use Skkm\Connector\Dto\Positions\FiscalLine;
use Skkm\Connector\ServerKkm;

$kkm = new ServerKkm();
$kkm->host = '127.0.0.1';
$kkm->port = 4398;
$kkm->timeout = 30;
$kkm->deviceName = 'Emu';
$kkm->cashier = new Cashier(name: 'Тестовый Кассир');

// Формируем и печатаем чек
$kkm->newRequest();
$kkm->deviceName = 'Emu';
$kkm->cashier = new Cashier(name: 'Тестовый Кассир');
$kkm->paymentType = CheckType::Sale;
$kkm->taxVariant = TaxSystem::Usn;

$kkm->positions[] = new FiscalLine(
    name: 'Тестовый товар',
    tax: '0',            // ставка НДС строкой ("0", "10", "20", ...)
    quantity: 1,
    price: '10.00',
    sum: '10.00',
    signMethodCalculation: 4,  // полный расчёт
    signCalculationObject: 1,  // товар
);
$kkm->payments->cash = '10.00';

echo "\nПечатаю чек...\n";
$kkm->printCheck();

echo "printCheck: ok={$kkm->ok} code={$kkm->errorCode} desc={$kkm->errorDescription}\n";
if ($kkm->ok) {
    echo "  ФП (fiscalSign): {$kkm->fiscalSign}\n";
    echo "  смена №{$kkm->shiftNumber}, чек №{$kkm->checkNumber}\n";
}
