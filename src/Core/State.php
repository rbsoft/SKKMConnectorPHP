<?php

declare(strict_types=1);

namespace Skkm\Connector\Core;

use Skkm\Connector\Dto\Admin\ServiceSettings;
use Skkm\Connector\Dto\Admin\ServiceUser;
use Skkm\Connector\Dto\Admin\UserToken;
use Skkm\Connector\Dto\Fiscalization\FiscalizationDocument;
use Skkm\Connector\Dto\Marking\MarkingVerifyResult;
use Skkm\Connector\Dto\Operations\DeviceTaskInfo;
use Skkm\Connector\Dto\Operations\OperationHistoryItem;
use Skkm\Connector\Dto\Operations\OperationKmRow;
use Skkm\Connector\Dto\Operations\OperationListItem;
use Skkm\Connector\Dto\Queue\QueueItem;
use Skkm\Connector\Dto\Queue\QueueTaskState;
use Skkm\Connector\Dto\Results\CheckDocument;
use Skkm\Connector\Dto\Results\DataKkt;
use Skkm\Connector\Dto\Results\DeviceListResponse;
use Skkm\Connector\Dto\Results\FiscalResult;
use Skkm\Connector\Dto\Results\KktStatus;
use Skkm\Connector\Dto\Results\Picture;
use Skkm\Connector\Dto\Results\PrintFormLine;
use Skkm\Connector\Dto\Results\ProcessingKmResult;
use Skkm\Connector\Dto\Results\RequestKmResult;
use Skkm\Connector\Dto\Results\ResponseCurrentStatus;
use Skkm\Connector\Dto\Results\ResponseTaskStatus;
use Skkm\Connector\Dto\Results\ResShiftTotal;
use Skkm\Connector\Dto\Results\ShiftListItem;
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
     * Список документов (чеки, коррекции, слипы, внесения/выемки).
     *
     * @var CheckDocument[]
     */
    public array $checks = [];

    /** Статус задания. */
    public ?ResponseTaskStatus $taskStatus = null;

    /**
     * Печатная форма документа.
     *
     * @var PrintFormLine[]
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

    /** Токен пользователя. */
    public ?UserToken $userToken = null;

    /**
     * Список пользователей сервера.
     *
     * @var ServiceUser[]
     */
    public array $users = [];

    /** Настройки службы печати (результат). */
    public ?ServiceSettings $serviceSettingsResult = null;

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
     * История операции / задания.
     *
     * @var OperationHistoryItem[]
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
     * Связанные операции.
     *
     * @var DeviceTaskInfo[]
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
     * Список шаблонов печати.
     *
     * @var PrintTemplate[]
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
