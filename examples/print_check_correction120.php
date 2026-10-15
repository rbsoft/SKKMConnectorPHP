<?php

/**
 * Печать чека коррекции ФФД 1.2
 *
 * Запуск:  php examples/print_check_correction120.php
 */

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Skkm\Connector\Dto\Enums\CheckType;
use Skkm\Connector\Dto\Enums\CorrectionTypes;
use Skkm\Connector\Dto\Enums\SignCalculationObject;
use Skkm\Connector\Dto\Enums\SignMethodCalculation;
use Skkm\Connector\Dto\Enums\TaxRate;
use Skkm\Connector\Dto\Enums\TaxSystem;
use Skkm\Connector\ServerKkm;

$kkm = new ServerKkm();
$kkm->address = '127.0.0.1:4398';
$kkm->timeout = 30;
$kkm->deviceName = 'Emu';

$kkm->newCheckCorrection(
    CheckType::CorrectionSale,
    CorrectionTypes::Самостоятельно,
    'Чек коррекции',
    '2026-09-01',
    cashierName: 'Тестовый Кассир',
    taxVariant: TaxSystem::Usn,
);
$kkm->addPosition(
    'Тестовый товар',
    1,
    10,
    TaxRate::Vat20,
    SignCalculationObject::Goods,
    SignMethodCalculation::FullPayment,
);
$kkm->cash = 10;

echo "\nПечатаю чек коррекции...\n";
if (!$kkm->printCheckCorrection120()) {
    echo "printCheckCorrection120: ok={$kkm->ok} code={$kkm->errorCode} desc={$kkm->errorDescription}\n";
    exit(1);
}

echo "printCheckCorrection120: ok={$kkm->ok} code={$kkm->errorCode} desc={$kkm->errorDescription}\n";
echo "  ФП (fiscalSign): {$kkm->fiscalSign}\n";
echo "  смена №{$kkm->shiftNumber}, чек №{$kkm->checkNumber}\n";
