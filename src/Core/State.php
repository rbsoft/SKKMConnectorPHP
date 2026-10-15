<?php

declare(strict_types=1);

namespace Skkm\Connector\Core;

use Skkm\Connector\Dto\Enums\DeviceClass;
use Skkm\Connector\Dto\Enums\ShiftState;
use Skkm\Connector\Dto\Fiscalization\FiscalizationDocument;
use Skkm\Connector\Dto\Marking\MarkingVerifyResult;
use Skkm\Connector\Dto\Operations\DeviceTaskInfo;
use Skkm\Connector\Dto\Operations\OperationKmRow;
use Skkm\Connector\Dto\Operations\OperationListItem;
use Skkm\Connector\Dto\Queue\QueueItem;
use Skkm\Connector\Dto\Queue\QueueTaskState;
use Skkm\Connector\Dto\Results\Backlog;
use Skkm\Connector\Dto\Results\CheckDocument;
use Skkm\Connector\Dto\Results\DataKkt;
use Skkm\Connector\Dto\Results\DeviceListResponse;
use Skkm\Connector\Dto\Results\FiscalResult;
use Skkm\Connector\Dto\Results\KktStatus;
use Skkm\Connector\Dto\Results\OverallTotals;
use Skkm\Connector\Dto\Results\Picture;
use Skkm\Connector\Dto\Results\ProcessingKmResult;
use Skkm\Connector\Dto\Results\RequestKmResult;
use Skkm\Connector\Facade\Check;
use Skkm\Connector\Facade\OperationHistoryEntry;
use Skkm\Connector\Facade\PrintLine;
use Skkm\Connector\Facade\RelatedOperation;
use Skkm\Connector\Dto\Results\ResponseCurrentStatus;
use Skkm\Connector\Dto\Results\ResponseTaskStatus;
use Skkm\Connector\Dto\Results\ResShiftTotal;
use Skkm\Connector\Dto\Results\ShiftListItem;
use Skkm\Connector\Dto\Results\Warnings;
use Skkm\Connector\Dto\Templates\CheckTemplate;
use Skkm\Connector\Dto\Templates\CheckTemplateListItem;
use Skkm\Connector\Dto\Templates\PrintTemplate;

/**
 * Выходные свойства — результат последнего вызова
 */
trait State
{
    /** Успех последнего вызова. */
    public bool $ok = false;

    /** Код ошибки сервера. 0 — нет ошибки. */
    public int $errorCode = 0;

    /** Текст ошибки сервера. */
    public string $errorDescription = '';

    /** Поле Result последнего ответа как разобранный JSON (сырой). */
    public mixed $lastResult = null;

    /** Фискальный признак последнего документа (вход/выход). */
    public string $fiscalSign = '';

    /** Регистрационный номер ККТ (РНМ). */
    public string $rnNumber = '';

    /** Адрес сайта ФНС. */
    public string $fnsUrl = '';

    /** ФН присутствует. */
    public bool $isFnPresent = false;

    /** Фискальный режим. */
    public bool $isFiscal = false;

    /** Состояние смены (из ответа). */
    public ?ShiftState $currentShiftState = null;

    /** Время на сервере ККМ (строка). */
    public string $serverDateTime = '';

    /** Дата и время документа по часам ФН (строка). */
    public string $fiscalDateTime = '';

    /** Время ККТ (строка). */
    public string $deviceDateTime = '';

    /** Время ПК на момент статуса. */
    public string $computerTime = '';

    /** Время в часах ККТ на момент статуса. */
    public string $deviceTime = '';

    /** Количество документов в смене (из фискального ответа). */
    public int $shiftDocumentsCount = 0;

    /** Номер чека закрытия смены (из фискального ответа). */
    public int $shiftClosingCheckNumber = 0;

    /** Модель ККТ. */
    public string $deviceModel = '';

    /** Заводской номер ККТ. */
    public string $deviceSerialNumber = '';

    /** Версия прошивки ККТ. */
    public string $deviceFirmwareVersion = '';

    /** Версия конфигурации прошивки ККТ. */
    public string $deviceConfigurationVersion = '';

    /** Версия ФФД ККТ. */
    public string $deviceFfdVersion = '';

    /** Версия ФФД ФН. */
    public string $fnFfdVersion = '';

    /** Тип (класс) устройства. */
    public ?DeviceClass $deviceClass = null;

    /** Часовая зона устройства. */
    public int $deviceTimeZone = 0;

    /** Номер чека за смену. */
    public int $checkNumberInShift = 0;

    /** Количество непереданных в ОФД документов. */
    public int $backlogDocumentsCount = 0;

    /** Номер первого непереданного документа. */
    public int $backlogFirstDocumentNumber = 0;

    /** Дата и время первого непереданного документа. */
    public ?string $backlogFirstDocumentDateTime = null;

    /** Срок действия ФН. */
    public string $fnValidityDate = '';

    /** Остаток ресурса ФН в днях. */
    public int $fnDaysResources = 0;

    /** Предупреждения ФН из ответа. */
    public ?Warnings $fnWarnings = null;

    /** Очередь непереданных в ОФД документов (для плоских Backlog*). */
    private ?Backlog $backlog = null;

    /** Фискальный блок ответа. */
    public ?FiscalResult $fiscalResult = null;

    /**
     * Список устройств (kkt/list, kkt/list/byPool).
     *
     * @var DeviceListResponse[]
     */
    public array $devices = [];

    /** Подробные данные кассы (kkt). */
    public ?DataKkt $kkt = null;

    /** Расширенный статус ККТ (kkt/status). */
    public ?KktStatus $status = null;

    /** Краткий статус смены и очереди ОФД. */
    public ?ResponseCurrentStatus $shiftStatus = null;

    /** Итоги смены (X/Z). */
    public ?ResShiftTotal $shiftTotals = null;

    /** Необнуляемые итоги за всё время работы. */
    public ?OverallTotals $overallTotals = null;

    /** Остаток наличных в денежном ящике. */
    public float $cashBalance = 0.0;

    /** Необнуляемая сумма продаж. */
    public float $nonZeroSum = 0.0;

    /** Ширина строки чека в символах. */
    public int $lineLength = 0;

    /** Ширина печатной области в пикселях. */
    public int $lineLengthPixels = 0;

    /** Документ (чек/копия/коррекция/отчёт). */
    public ?CheckDocument $check = null;

    /**
     * Список документов (чеки, коррекции, слипы, внесения/выемки) — плоские обёртки Check.
     *
     * @var Check[]
     */
    public array $checks = [];

    /** Статус задания. */
    public ?ResponseTaskStatus $taskStatus = null;

    /**
     * Печатная форма документа — плоские обёртки PrintLine.
     *
     * @var PrintLine[]
     */
    public array $printForm = [];

    /**
     * Список отчётов (смен).
     *
     * @var ShiftListItem[]
     */
    public array $shifts = [];

    /**
     * Список изображений.
     *
     * @var Picture[]
     */
    public array $pictures = [];

    /** Картинка в Base64 (результат getPicture). */
    public string $pictureBase64Result = '';

    /** Результат локальной проверки КМ. */
    public ?RequestKmResult $markingCheck = null;

    /** Результат проверки КМ в ОИСМ. */
    public ?ProcessingKmResult $markingProcessing = null;

    /** Результат проверки маркировки через внешний сервис. */
    public ?MarkingVerifyResult $markingVerify = null;

    /** Версия сервера ККМ. */
    public string $serverVersion = '';

    /** Название продукта сервера ККМ (из ping). */
    public string $serverProduct = '';

    /**
     * Список пулов устройств.
     *
     * @var string[]
     */
    public array $pools = [];

    /**
     * Очередь печати.
     *
     * @var QueueItem[]
     */
    public array $queue = [];

    /** Состояние задания очереди. */
    public ?QueueTaskState $queueTask = null;

    /** Операция. */
    public ?DeviceTaskInfo $operation = null;

    /**
     * История операции / задания — плоские обёртки OperationHistoryEntry.
     *
     * @var OperationHistoryEntry[]
     */
    public array $operationHistory = [];

    /** TLV-данные операции. */
    public string $operationTlv = '';

    /**
     * Коды маркировки операции.
     *
     * @var OperationKmRow[]
     */
    public array $operationKm = [];

    /**
     * Связанные операции — плоские обёртки RelatedOperation.
     *
     * @var RelatedOperation[]
     */
    public array $relatedOperations = [];

    /**
     * Список операций.
     *
     * @var OperationListItem[]
     */
    public array $operations = [];

    /** Шаблон печати. */
    public ?PrintTemplate $printTemplate = null;

    /**
     * Имена шаблонов печати на сервере.
     *
     * @var string[]
     */
    public array $templates = [];

    /** Шаблон чека. */
    public ?CheckTemplate $checkTemplate = null;

    /**
     * Список шаблонов чека.
     *
     * @var CheckTemplateListItem[]
     */
    public array $checkTemplates = [];

    /** Документ фискализации. */
    public ?FiscalizationDocument $fiscalizationDocument = null;

    /**
     * Список фискализаций.
     *
     * @var FiscalizationDocument[]
     */
    public array $fiscalizations = [];
}
