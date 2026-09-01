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

// Формируем и печатаем чек
$kkm->newRequest();
$kkm->deviceName = 'Emu';
$kkm->cashier = new Cashier(name: 'Тестовый Кассир');
$kkm->paymentType = 5;
$kkm->taxVariant = 1;

$kkm->correctionData = new CorrectionData(
    type: CorrectionTypes::Independent,
    description: 'Чек коррекции',
    date: '2026-09-01',
    number: '',
);

$kkm->positions[] = new FiscalLine(
    name: 'Тестовый товар',
    tax: '20',            
    quantity: 1,
    price: '10.00',
    sum: '10.00',
    signMethodCalculation: 4,  // полный расчёт
    signCalculationObject: 1,  // товар
    
);
$kkm->payments->cash = '10.00';

echo "\nПечатаю чек коррекции...\n";
$kkm->printCheckCorrection120();

echo "printCheck: ok={$kkm->ok} code={$kkm->errorCode} desc={$kkm->errorDescription}\n";
if ($kkm->ok) {
    echo "  ФП (fiscalSign): {$kkm->fiscalSign}\n";
    echo "  смена №{$kkm->shiftNumber}, чек №{$kkm->checkNumber}\n";
}
