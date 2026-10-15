# skkm-php

PHP-библиотека для работы с **Сервером ККМ 4.0** — порт `SkkmConnector` на PHP 8.1+.
Работа классом `ServerKkm`: заполняете свойства, вызываете метод, читаете результат.

## Быстрый старт

```php
use Skkm\Connector\Dto\Enums\CheckType;
use Skkm\Connector\Dto\Enums\SignCalculationObject;
use Skkm\Connector\Dto\Enums\SignMethodCalculation;
use Skkm\Connector\Dto\Enums\TaxRate;
use Skkm\Connector\Dto\Enums\TaxSystem;
use Skkm\Connector\ServerKkm;

$kkm = new ServerKkm();
$kkm->address = '127.0.0.1:4398';
$kkm->deviceName = 'Atol';
$kkm->token = '...';
$kkm->timeout = 60;

if (!$kkm->getKktInfo()) {
    echo $kkm->errorDescription;
}

$kkm->newCheck(CheckType::Sale, cashierName: 'Иванов А.И.', taxVariant: TaxSystem::Osn);
$kkm->addPosition(
    'Кофе',
    1,
    150,
    TaxRate::Vat20,
    SignCalculationObject::Service,
    SignMethodCalculation::FullPayment,
);
$kkm->cash = 150;

if ($kkm->printCheck()) {
    echo $kkm->fiscalSign, $kkm->shiftNumber, $kkm->checkNumber;
}
```

Публичный контракт совпадает с C# `SkkmConnector`: `address`, `setCashier`, `newCheck`, `addPosition`, плоские оплаты, методы возвращают `bool`.
