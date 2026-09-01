<?php

declare(strict_types=1);

namespace Skkm\Connector\Core;

use Brick\Math\BigDecimal;
use Skkm\Connector\Dto\Admin\DeviceSettings;
use Skkm\Connector\Dto\Admin\ServiceSettings;
use Skkm\Connector\Dto\Admin\ServiceUser;
use Skkm\Connector\Dto\Cashier;
use Skkm\Connector\Dto\Correction105Taxes;
use Skkm\Connector\Dto\CorrectionData;
use Skkm\Connector\Dto\Customer;
use Skkm\Connector\Dto\Enums\CheckType;
use Skkm\Connector\Dto\Enums\TaxSystem;
use Skkm\Connector\Dto\Fiscalization\FiscalizationParameters;
use Skkm\Connector\Dto\OperationalAttribute;
use Skkm\Connector\Dto\Payments;
use Skkm\Connector\Dto\Positions\Agent;
use Skkm\Connector\Dto\Positions\Industry;
use Skkm\Connector\Dto\Positions\Position;
use Skkm\Connector\Dto\Positions\Vendor;
use Skkm\Connector\Dto\Templates\CheckTemplateParameters;
use Skkm\Connector\Dto\Templates\TemplateParameters;
use Skkm\Connector\Dto\UserAttribute;

/**
 * Входные данные запросов
 * Заполняются перед вызовом операции; часть сбрасывается в newRequest().
 */
trait CheckInput
{
    // --- Чек ---

    /** Тип чека. Можно задавать enum (CheckType::Sale) или int (1) — как в C#. */
    public int|CheckType $paymentType = CheckType::Sale;

    /** Система налогообложения. Можно задавать enum (TaxSystem::Osn) или int (0). */
    public int|TaxSystem $taxVariant = TaxSystem::Osn;

    /** Сведения о кассире. */
    public ?Cashier $cashier = null;

    /**
     * Товары и строки печати.
     *
     * @var Position[]
     */
    public array $positions = [];

    /** Оплаты. */
    public Payments $payments;

    /**
     * Сведения об оплате безналичными.
     *
     * @var \Skkm\Connector\Dto\ElectronicPayment[]
     */
    public array $electronicPayments = [];

    /** Сведения о покупателе. */
    public ?Customer $customer = null;

    /** Признак агента. */
    public ?int $agentSign = null;

    /** Данные агента. */
    public ?Agent $agent = null;

    /** Данные поставщика. */
    public ?Vendor $vendor = null;

    /** Отраслевой реквизит чека. */
    public ?Industry $industryAttribute = null;

    /** Дополнительный реквизит пользователя. */
    public ?UserAttribute $userAttribute = null;

    /** Операционный реквизит чека. */
    public ?OperationalAttribute $operationalAttribute = null;

    /** Формирование чека только в электронном виде. */
    public bool $electronically = false;

    /** Расчёт в безналичном порядке в сети «Интернет». */
    public bool $operationOnline = false;

    /** Номер часовой зоны места расчётов. */
    public ?int $timeZone = null;

    /** Текст перед товарной частью. */
    public string $textBefore = '';

    /** Текст после товарной части. */
    public string $textAfter = '';

    /** Место проведения расчётов. */
    public string $saleLocation = '';

    /** Адрес проведения расчётов. */
    public string $saleAddress = '';

    /** Адрес электронной почты отправителя чека. */
    public string $senderEmail = '';

    /** Дополнительный реквизит чека (БСО), тег 1192. */
    public string $additionalAttribute = '';

    // --- Коррекция ---

    /** Данные коррекции. */
    public ?CorrectionData $correctionData = null;

    /** Суммы НДС по ставкам для чека коррекции ФФД 1.05. */
    public ?Correction105Taxes $correction105Taxes = null;

    // --- Документы / смены / период ---

    /** Номер смены (вход для запросов; также заполняется как результат). */
    public int $shiftNumber = 0;

    /** Номер фискального документа (вход/выход). */
    public int $checkNumber = 0;

    /** Начало периода отбора (строка даты YYYY-MM-DD). */
    public string $shiftsFrom = '';

    /** Конец периода отбора (строка даты YYYY-MM-DD). */
    public string $shiftsTo = '';

    /** Тип отчёта для списка Z-отчётов. */
    public int $reportType = 0;

    // --- Наличные ---

    /** Сумма внесения или выемки. */
    public int|float|string|BigDecimal $cashAmount = 0;

    // --- Слип ---

    /** Текст нефискального документа (с разметкой). */
    public string $textForPrint = '';

    // --- Картинки ---

    /** Название изображения (для загрузки). */
    public string $pictureName = '';

    /** Изображение в Base64. */
    public string $pictureBase64 = '';

    /** Выравнивание изображения при печати. */
    public int $pictureAlignment = 2;

    /** Имя картинки на сервере (для получения/удаления). */
    public string $pictureId = '';

    // --- Маркировка (вход) ---

    /** Код маркировки в Base64. */
    public string $markingCode = '';

    /** Планируемый статус товара. */
    public int $plannedStatus = 1;

    /** Количество товара. */
    public int|float|string|BigDecimal $markingQuantity = 1;

    /** Мера количества предмета расчёта. */
    public int $measureOfQuantity = 0;

    /** Числитель дробного количества товара. */
    public int $fractionalQuantityNumerator = 0;

    /** Знаменатель дробного количества товара. */
    public int $fractionalQuantityDenominator = 0;

    /** Не отправлять результат проверки на сервер ОИСМ. */
    public bool $notSendToServer = false;

    /** Ожидать ответ ОИСМ. */
    public bool $waitForResult = false;

    /** Уникальный код запроса КМ. */
    public string $requestKmGuid = '';

    /** Признак подтверждения кода маркировки. */
    public int $confirmationType = 0;

    /**
     * Коды маркировки для проверки.
     *
     * @var string[]
     */
    public array $markingCodes = [];

    // --- Операции ---

    /** Только обработанные операции */
    public bool $isProcessed = false;

    // --- Администрирование / шаблоны / фискализация ---

    /** Настройки кассы для добавления/изменения. */
    public ?DeviceSettings $deviceSettings = null;

    /** Настройки службы печати. */
    public ?ServiceSettings $serviceSettings = null;

    /** Пользователь сервера ККМ. */
    public ?ServiceUser $serviceUser = null;

    /** Параметры шаблона печати. */
    public ?TemplateParameters $templateParameters = null;

    /** Параметры шаблона чека. */
    public ?CheckTemplateParameters $checkTemplateParameters = null;

    /** Параметры фискализации. */
    public ?FiscalizationParameters $fiscalizationParameters = null;

    /** Имя шаблона печати или чека (для получения/удаления). */
    public string $templateName = '';

    /** Идентификатор задания в очереди печати. */
    public string $queueTaskId = '';
}
