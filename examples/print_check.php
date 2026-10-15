<?php

/**
 * Печать тестового чека продажи
 *
 * Запуск:  php examples/print_check.php
 */

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Skkm\Connector\Dto\Enums\CheckType;
use Skkm\Connector\Dto\Enums\SignCalculationObject;
use Skkm\Connector\Dto\Enums\SignMethodCalculation;
use Skkm\Connector\Dto\Enums\TaxRate;
use Skkm\Connector\Dto\Enums\TaxSystem;
use Skkm\Connector\ServerKkm;

$kkm = new ServerKkm();
$kkm->address = '127.0.0.1:4398';
$kkm->timeout = 30;
$kkm->deviceName = 'Emu';

$kkm->newCheck(CheckType::Sale, cashierName: 'Тестовый Кассир', taxVariant: TaxSystem::Usn);
$kkm->addPosition(
    'Тестовый товар',
    1,
    10,
    TaxRate::Vat0,
    SignCalculationObject::Goods,
    SignMethodCalculation::FullPayment,
);
$kkm->cash = 10;

echo "\nПечатаю чек...\n";
if (!$kkm->printCheck()) {
    echo "printCheck: ok={$kkm->ok} code={$kkm->errorCode} desc={$kkm->errorDescription}\n";
    exit(1);
}

echo "printCheck: ok={$kkm->ok} code={$kkm->errorCode} desc={$kkm->errorDescription}\n";
echo "  ФП (fiscalSign): {$kkm->fiscalSign}\n";
echo "  смена №{$kkm->shiftNumber}, чек №{$kkm->checkNumber}\n";
