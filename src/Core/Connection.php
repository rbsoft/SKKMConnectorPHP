<?php

declare(strict_types=1);

namespace Skkm\Connector\Core;

use Skkm\Connector\Dto\Enums\AgentType;
use Skkm\Connector\Dto\Enums\FiscalizationReasonCode;
use Skkm\Connector\Dto\Enums\TaxSystem;

/**
 * Входные свойства подключения к Серверу ККМ и параметры фискализации.
 * Можно менять между запросами, пока живёт объект.
 */
trait Connection
{
    /** Адрес сервера ККМ в виде хост:порт (например, "localhost:4398"). Порт можно опустить — тогда 4398. */
    public string $address = 'localhost:4398';

    /** Таймаут запроса, секунд. По умолчанию 60. */
    public int $timeout = 60;

    /** Токен авторизации (заголовок api_key). */
    public string $token = '';

    /** Идентификатор терминала (заголовок TerminalId). */
    public string $terminalId = '';

    /** Имя устройства (ККТ). */
    public string $deviceName = '';

    /** Имя (ФИО) кассира. Задавайте через setCashier(). */
    public string $cashierName = '';

    /** ИНН кассира (при наличии). Задавайте через setCashier(). */
    public string $cashierVatin = '';

    /** Задать кассира на смену. */
    public function setCashier(string $cashierName, string $cashierVatin = ''): void
    {
        $this->cashierName = $cashierName;
        $this->cashierVatin = $cashierVatin;
    }

    /** Имя пула устройств. */
    public string $poolName = '';

    /** Идентификатор документа (для запросов по id/docId). */
    public string $documentId = '';

    /** Номер ФН для печати копии чека по данным ФН. */
    public string $fnNumber = '';

    /** Идентификатор задания в очереди печати. */
    public string $queueTaskId = '';

    /** Имя картинки или шаблона на сервере. */
    public string $pictureId = '';

    // --- Фискализация (плоские поля, как в C#) ---

    /** Регистрационный номер ККТ (РНМ) для фискализации. */
    public string $fiscalizationRnNumber = '';

    /**
     * Системы налогообложения, поддерживаемые ККТ.
     *
     * @var TaxSystem[]
     */
    public array $fiscalizationTaxationSystems = [];

    /** ИНН организации. */
    public string $fiscalizationVatin = '';

    /** Наименование организации. */
    public string $fiscalizationCompanyName = '';

    /** Номер фискального накопителя (ФН). */
    public string $fiscalizationFn = '';

    /** Версия ФФД ККТ. */
    public string $fiscalizationFfdVersionKkt = '';

    /** Версия ФФД ФН. */
    public string $fiscalizationFfdVersionFn = '';

    /** Коды причин перерегистрации (метки). */
    public string $fiscalizationRegistrationLabelCodes = '';

    /** Адрес ОФД. */
    public string $fiscalizationOfdAddress = '';

    /** Порт ОФД. */
    public int $fiscalizationOfdPort = 0;

    /** Номер автомата (для автоматического режима). */
    public string $fiscalizationAutomaticNumber = '';

    /** Адрес электронной почты отправителя. */
    public string $fiscalizationSenderEmail = '';

    /** Код причины перерегистрации. */
    public ?FiscalizationReasonCode $fiscalizationReasonCode = null;

    /** Хост ИСМ. */
    public string $fiscalizationIsmHost = '';

    /** Порт ИСМ. */
    public string $fiscalizationIsmPort = '';

    /** Адрес сайта ФНС. */
    public string $fiscalizationFnsUrl = '';

    /** ИНН ОФД. */
    public string $fiscalizationOfdVatin = '';

    /** Наименование ОФД. */
    public string $fiscalizationOfdName = '';

    /**
     * Признаки агента, поддерживаемые ККТ.
     *
     * @var AgentType[]
     */
    public array $fiscalizationAgentTypes = [];

    /** Признак БСО. */
    public bool $fiscalizationIsBsoSign = false;

    /** Работа с маркировкой. */
    public bool $fiscalizationIsMarking = false;

    /** Ломбард. */
    public bool $fiscalizationIsPawnshop = false;

    /** Страхование. */
    public bool $fiscalizationIsAssurance = false;

    /** Автоматический режим. */
    public bool $fiscalizationIsAutomatic = false;

    /** Торговый автомат (вендинг). */
    public bool $fiscalizationIsVending = false;

    /** Автоматический принтер. */
    public bool $fiscalizationIsAutomaticPrinter = false;

    /** Расчёты только в интернете. */
    public bool $fiscalizationIsOnline = false;

    /** Проведение лотерей. */
    public bool $fiscalizationIsLottery = false;

    /** Проведение азартных игр. */
    public bool $fiscalizationIsGambling = false;

    /** Продажа подакцизных товаров. */
    public bool $fiscalizationIsExcisable = false;

    /** Применение в сфере услуг. */
    public bool $fiscalizationIsService = false;

    /** Шифрование данных. */
    public bool $fiscalizationIsEncrypted = false;

    /** Автономный режим. */
    public bool $fiscalizationIsOffline = false;

    /** Услуги общественного питания. */
    public bool $fiscalizationIsCateringServices = false;

    /** Оптовая торговля. */
    public bool $fiscalizationIsWholesaleTrade = false;
}
