# SKKM Connector PHP

Библиотека `RBSoftSkkm\SkkmConnector` — работа с REST API Сервера ККМ из PHP 8.2+. 

## Возможности

- **Полное покрытие REST API Сервера ККМ 4.0**.
- **Объектный доступ к функциям Сервера ККМ** — создать объект `SkkmConnector` и вызывать его методы.

Полный список методов и какие свойства они изменяют — в [Методы](Методы.md). Примеры их использования и вывода — в [Примеры использования.md](Примеры%20использования.md). История изменений — в [CHANGELOG.md](CHANGELOG.md).

## Требования

- PHP >= 8.2
- `ext-json`, Guzzle 7
- Сервер ККМ 4.0 (порт по умолчанию `4398`)
- `Token` — только если на сервере выключен анонимный доступ

## Использование

Один экземпляр `SkkmConnector` — одна рабочая сессия.

1. Задайте подключение: адрес, токен, имя кассы, кассира.
2. Перед новым чеком вызовите `NewCheck` — очистятся позиции, оплаты, покупатель и коррекция. Кассир, `PaymentType` и `TaxVariant` не сбрасываются.
3. Заполните свойства под операцию.
4. Вызовите метод.
5. При ошибке читайте `ErrorCode` и `ErrorDescription`.

```php
use RBSoftSkkm\SkkmConnector;

$kkm = new SkkmConnector();
$kkm->Address = 'localhost:4398';
$kkm->DeviceName = 'Emulator';

if (!$kkm->PrintCheck()) {
    throw new RuntimeException("{$kkm->ErrorCode}: {$kkm->ErrorDescription}");
}
```

Ограничения:

- коннектор не проверяет состав чека;
- после `Dispose()` экземпляр использовать нельзя.

### Параметры подключения

| Свойство     | Тип    | Обязательный | По умолчанию     | Назначение                                                                                                     |
| ------------ | ------ | ------------ | ---------------- | -------------------------------------------------------------------------------------------------------------- |
| Address      | string | +            | localhost:4398   | Адрес сервера ККМ (`хост` или `хост:порт`). Порт можно опустить — тогда 4398.                                  |
| Token        | string | -            |                  | Токен авторизации (`api_key`). Если включен анонимный доступ к REST API, токен необязателен.                   |
| DeviceName   | string | +            |                  | Имя устройства на сервере                                                                                      |
| CashierName  | string | -            |                  | ФИО кассира                                                                                                    |
| CashierVatin | string | -            |                  | ИНН кассира                                                                                                    |
| TerminalId   | string | -            |                  | Идентификатор рабочего места (`terminalId`)                                                                    |

### Примеры

#### Получение подробной информации о ККТ

```php
use RBSoftSkkm\SkkmConnector;

$kkm = new SkkmConnector();
$kkm->Address = 'localhost';
$kkm->DeviceName = 'Emulator';
$kkm->Token = 'a6261fa7-6675-41c6-a9f5-cee920e1d71c';

if ($kkm->GetKktInfo()) {
    echo "ФФД: {$kkm->DeviceFfdVersion}, строка: {$kkm->DeviceLineLength}\n";
} else {
    echo "{$kkm->ErrorCode}: {$kkm->ErrorDescription}\n";
}
```

#### Открытие смены

```php
use RBSoftSkkm\SkkmConnector;

$kkm = new SkkmConnector();
$kkm->Address = 'localhost';
$kkm->DeviceName = 'Emulator';
$kkm->CashierName = 'Иванов И.В.';
$kkm->CashierVatin = '520205004556';

if ($kkm->OpenShift()) {
    echo "Смена открыта: {$kkm->ShiftNumber}\n";
} else {
    echo "{$kkm->ErrorCode}: {$kkm->ErrorDescription}\n";
}
```

#### Чек прихода

```php
use RBSoftSkkm\Enums\CheckType;
use RBSoftSkkm\Enums\MeasureOfQuantity;
use RBSoftSkkm\Enums\SignCalculationObject;
use RBSoftSkkm\Enums\SignMethodCalculation;
use RBSoftSkkm\Enums\TaxRate;
use RBSoftSkkm\Enums\TaxSystem;
use RBSoftSkkm\SkkmConnector;

$kkm = new SkkmConnector();
$kkm->Address = 'localhost';
$kkm->DeviceName = 'Emulator';
$kkm->CashierName = 'Иванов И.В.';

$kkm->NewCheck(CheckType::Sale, TaxSystem::Osn);

$kkm->AddPosition(
    'Кофе',
    2,
    50,
    100,
    TaxRate::Vat22,
    SignCalculationObject::Goods,
    SignMethodCalculation::FullPayment,
    MeasureOfQuantity::Piece);

$kkm->Cash = 100;

if ($kkm->PrintCheck()) {
    echo "ФП: {$kkm->FiscalSign}, смена: {$kkm->ShiftNumber}, DocId: {$kkm->DocId}\n";
} else {
    echo "{$kkm->ErrorCode}: {$kkm->ErrorDescription}\n";
}
```

## Установка

Пространство имён: `RBSoftSkkm`.

В демо-приложении всегда лежит последняя версия коннектора. Сборка и подключение пакета ниже — для тех, кто внёс свою доработку в коннектор и подключает её к своему проекту.

Подключайте готовый архив `rbsoft-skkm-connector-<версия>.zip` из папки `packages/` или ссылку на папку проекта.

### Собрать пакет

Из папки `skkm-php`:

```bash
composer pack
```

В `packages/` появится файл вида `rbsoft-skkm-connector-1.34.42.zip`. Версию задаёт `version` в `composer.json`.

### Подключить пакет

Из каталога вашего приложения, рядом с папкой `PHPConnector`:

```bash
composer config repositories.skkm artifact ../PHPConnector/skkm-php/packages
composer require rbsoft/skkm-connector:1.34.42
```

Либо один раз прописать источник в `composer.json` проекта:

```json
{
  "repositories": [
    { "type": "artifact", "url": "../PHPConnector/skkm-php/packages" }
  ],
  "require": {
    "rbsoft/skkm-connector": "1.34.42"
  }
}
```

```bash
composer update rbsoft/skkm-connector
```

Если `packages` лежит не рядом с проектом, в `url` укажите полный путь к папке.

### Ссылка на проект

Когда коннектор лежит рядом и пакет собирать не нужно (изменения в папке видны сразу):

```json
{
  "repositories": [
    { "type": "path", "url": "../PHPConnector/skkm-php", "options": { "symlink": true } }
  ],
  "require": {
    "rbsoft/skkm-connector": "@dev"
  }
}
```
