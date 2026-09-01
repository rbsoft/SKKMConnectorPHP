# skkm-php

PHP-библиотека для работы с **Сервером ККМ 4.0** — порт C#-библиотеки
`SkkmConnector` на PHP 8.1+. Работа классом `ServerKkm`, а не ручными
REST-запросами: заполняете свойства, вызываете метод, читаете результат.

```php
use Skkm\Connector\ServerKkm;

$kkm = new ServerKkm();
$kkm->host  = '192.168.0.10';
$kkm->token = '...';
$kkm->deviceName = 'KKM-1';

$kkm->getStatus();
if ($kkm->ok) {
    echo "Смена №{$kkm->shiftNumber}\n";
} else {
    echo $kkm->errorDescription;
}
```

## Требования

- PHP >= 8.1 (нужны enums и readonly), расширения `json`, `mbstring`
- Composer
- Доступный Сервер ККМ 4.0 (хост/порт; токен, если выключен анонимный доступ)

## Установка

```bash
composer install
```

## Зависимости

- `guzzlehttp/guzzle` — HTTP-транспорт (замена C# `HttpClient`)
- `brick/math` — точные денежные суммы (замена C# `decimal`)

Dev: `phpunit`, `phpstan` (уровень max — заменяет проверки компилятора C#),
`php-cs-fixer`.

## Структура

```
src/
├── ServerKkm.php        — фасад (в C# это partial class; здесь — трейты)
├── Core/
│   ├── Connection.php   — входные свойства подключения
│   ├── State.php        — выходные свойства (результат)
│   ├── Internals.php    — транспорт, разбор ответа
│   └── Api.php          — публичные методы операций
├── Data/
│   ├── KkmTransport.php — HTTP-обмен с сервером (Guzzle)
│   └── ResponseResult.php — конверт ответа {Success, Code, Description, Result}
└── Dto/                 — типы данных (портируются пачками)
```

## Статус портирования

Портирование **полностью завершено** — весь публичный API C#-библиотеки.

- [x] HTTP-транспорт: GET/POST/PUT/DELETE, api_key/Basic-авторизация, таймаут,
      вырезание null, кириллица без экранирования
- [x] Разбор конверта ответа, регистронезависимое чтение полей
- [x] Enums (все 9) как backed enums PHP 8.1
- [x] Входные DTO: позиции, `Payments`, `Customer`, `Cashier`, `Agent`,
      `Vendor`, `Marking`, `Industry`, реквизиты, `CorrectionData`,
      `Correction105Taxes`, админка (`DeviceSettings`/`ServiceSettings`/
      `ServiceUser`), шаблоны (`TemplateParameters`/`CheckTemplateParameters`),
      фискализация (`FiscalizationParameters`)
- [x] Все DTO результатов (`DataKkt`, `KktStatus`, `CheckDocument`, операции,
      очередь, маркировка, фискализация, шаблоны…) с `fromArray()`
- [x] `SlipTextParser` — разметка текста слипов ([center], [line], [QR]…)
- [x] **Все ~90 операций API**: чеки, коррекции 1.2/1.05, смены, X/Z-отчёты,
      отчёт о расчётах, наличные, слипы, картинки, маркировка (проверка/ОИСМ/
      внешние сервисы), фискализация, очередь печати, шаблоны печати и чека,
      операции, администрирование (пользователи, настройки, пулы, ККТ) —
      синхронные и асинхронные варианты, с типизированными результатами
- [x] PHPStan level max — чисто (100 файлов); проверено на живом Сервере ККМ

Осталось (не входит в исходную C#-библиотеку):

- [ ] Тесты PHPUnit

## Отличия от C#-версии

Кратко: `partial class` → трейты; `async Task` → синхронные методы;
`System.Text.Json` → `json_encode`/`json_decode` с ручным маппингом полей;
`decimal` → `brick/math`; проверки компилятора → PHPStan. Кроссплатформенно
(в отличие от Windows-only C#-сборки).
