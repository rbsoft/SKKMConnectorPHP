<?php

declare(strict_types=1);

namespace Skkm\Connector\Core;

use Skkm\Connector\Dto\Admin\ServiceSettings;
use Skkm\Connector\Dto\Admin\ServiceUser;
use Skkm\Connector\Dto\Admin\UserToken;
use Skkm\Connector\Dto\Enums\CheckType;
use Skkm\Connector\Dto\Enums\TaxSystem;
use Skkm\Connector\Dto\Fiscalization\FiscalizationDocument;
use Skkm\Connector\Dto\Marking\MarkingVerifyResult;
use Skkm\Connector\Dto\Operations\DeviceTaskInfo;
use Skkm\Connector\Dto\Operations\OperationHistoryItem;
use Skkm\Connector\Dto\Operations\OperationKmRow;
use Skkm\Connector\Dto\Operations\OperationListItem;
use Skkm\Connector\Dto\Payments;
use Skkm\Connector\Dto\Queue\QueueItem;
use Skkm\Connector\Dto\Queue\QueueTaskState;
use Skkm\Connector\Dto\Results\DataKkt;
use Skkm\Connector\Dto\Results\DeviceListResponse;
use Skkm\Connector\Dto\Results\KktStatus;
use Skkm\Connector\Dto\Results\Picture;
use Skkm\Connector\Dto\Results\PrintFormLine;
use Skkm\Connector\Dto\Results\ProcessingKmResult;
use Skkm\Connector\Dto\Results\RequestKmResult;
use Skkm\Connector\Dto\Results\ResponseCurrentStatus;
use Skkm\Connector\Dto\Results\ResponseTaskStatus;
use Skkm\Connector\Dto\Results\ResShiftTotal;
use Skkm\Connector\Dto\Results\ShiftCounters;
use Skkm\Connector\Dto\Templates\CheckTemplate;
use Skkm\Connector\Dto\Templates\CheckTemplateListItem;
use Skkm\Connector\Dto\Templates\PrintTemplate;
use Skkm\Connector\Support\Reader;

/**
 * Публичные методы API Сервера ККМ
 */
trait Api
{
    /**
     * Сброс входных данных и результатов прошлого вызова перед новым запросом
     */
    public function newRequest(): void
    {
        // Входные данные документа
        $this->paymentType = CheckType::Sale;
        $this->taxVariant = TaxSystem::Osn;
        $this->cashier = null;
        $this->positions = [];
        $this->payments = new Payments();
        $this->electronicPayments = [];
        $this->customer = null;
        $this->agentSign = null;
        $this->agent = null;
        $this->vendor = null;
        $this->industryAttribute = null;
        $this->userAttribute = null;
        $this->operationalAttribute = null;
        $this->electronically = false;
        $this->operationOnline = false;
        $this->timeZone = null;
        $this->textBefore = '';
        $this->textAfter = '';
        $this->saleLocation = '';
        $this->saleAddress = '';
        $this->senderEmail = '';
        $this->additionalAttribute = '';

        // Результаты прошлого вызова
        $this->ok = false;
        $this->errorCode = 0;
        $this->errorDescription = '';
        $this->lastResult = null;
        $this->fiscalResult = null;
        $this->devices = [];
        $this->kkt = null;
        $this->status = null;
        $this->check = null;
    }

    /**
     * Проверка доступности сервера ККМ. Не требует api_key.
     */
    public function ping(): void
    {
        $this->get('ping');
    }

    /**
     * Получение списка зарегистрированных ККТ.
     */
    public function getDeviceList(): void
    {
        $this->get('kkt/list');
        $result = $this->readResult();
        $this->devices = [];
        if (is_array($result)) {
            foreach ($result as $item) {
                if (is_array($item)) {
                    $this->devices[] = DeviceListResponse::fromArray($item);
                }
            }
        }
    }

    /**
     * Подробная информация об устройстве ККТ (по deviceName).
     */
    public function connect(): void
    {
        $this->get('kkt?' . $this->deviceQuery());
        $result = $this->readResult();
        $this->kkt = is_array($result) ? DataKkt::fromArray($result) : null;

        if ($this->kkt === null) {
            return;
        }

        if ($this->kkt->status !== null) {
            $this->status = $this->kkt->status;
            $this->lineLength = $this->kkt->status->lineLength;
        }
        if ($this->kkt->device !== null) {
            $this->lineLength = $this->kkt->device->lineLength;
        }
        $fnSaleLocation = $this->kkt->fn?->saleLocation;
        if ($fnSaleLocation !== null && $fnSaleLocation !== '') {
            $this->saleLocation = $fnSaleLocation;
        }
    }

    /**
     * Расширенный статус ККТ.
     */
    public function getStatus(): void
    {
        $this->get('kkt/status?' . $this->deviceQuery());
        $result = $this->readResult();
        $this->status = is_array($result) ? KktStatus::fromArray($result) : null;

        if ($this->status !== null) {
            $this->lineLength = $this->status->lineLength;
            $this->shiftNumber = $this->status->shiftNumber;
            $this->checkNumber = $this->status->docNumber;
        }
    }

    /**
     * Печать кассового чека. Тело собирается из входных свойств
     * (paymentType, taxVariant, positions, payments, customer, …).
     */
    public function printCheck(): void
    {
        $this->post('check', $this->checkBody());
    }

    /**
     * Поставить фискальный чек в очередь печати (асинхронно на стороне сервера).
     */
    public function printCheckAsync(): void
    {
        $this->post('check/async', $this->checkBody());
    }

    /**
     * Открытие кассовой смены.
     */
    public function openShift(): void
    {
        $this->post('shift/open', $this->fillBase());
    }

    /**
     * Закрытие смены (Z-отчёт).
     */
    public function closeShift(): void
    {
        $this->post('shift/z', $this->fillBase());
    }

    /**
     * X-отчёт (без закрытия смены).
     */
    public function reportX(): void
    {
        $this->post('shift/x', $this->fillBase());
    }

    /**
     * Отчёт о состоянии расчётов.
     */
    public function reportSettlement(): void
    {
        $this->post('report/settlement', $this->fillBase());
    }

    // --- Асинхронные сменные операции ---

    public function openShiftAsync(): void
    {
        $this->post('shift/open/async', $this->fillBase());
    }

    public function closeShiftAsync(): void
    {
        $this->post('shift/z/async', $this->fillBase());
    }

    public function reportXAsync(): void
    {
        $this->post('shift/x/async', $this->fillBase());
    }

    public function reportSettlementAsync(): void
    {
        $this->post('report/settlement/async', $this->fillBase());
    }

    // --- Статус смены и счётчики ---

    /** Краткий статус смены и очереди ОФД. */
    public function getShiftStatus(): void
    {
        $this->get('kkt/shift/status?' . $this->deviceQuery());
        $this->shiftStatus = $this->readObject(ResponseCurrentStatus::fromArray(...));
        if ($this->shiftStatus !== null) {
            $this->shiftNumber = $this->shiftStatus->shiftNumber;
            $this->checkNumber = $this->shiftStatus->checkNumber;
        }
    }

    /** Необнуляемые (накопительные) счётчики ККТ. */
    public function getOverAll(): void
    {
        $this->get('kkt/counters/overall?' . $this->deviceQuery());
        $result = $this->readResult();
        $this->nonZeroSum = 0.0;
        if (is_array($result)) {
            $counters = (new Reader($result))->obj('Counters', ShiftCounters::fromArray(...));
            $sales = $counters?->sales;
            $this->nonZeroSum = $sales !== null ? $sales->sum : 0.0;
        }
    }

    /** Максимальная ширина строки чека устройства. */
    public function getLineLength(): void
    {
        $this->get('kkt/lineLength?' . $this->deviceQuery());
        $result = $this->readResult();
        if (is_array($result)) {
            $reader = new Reader($result);
            $this->lineLength = $reader->int('LineLength');
            $this->lineLengthPixels = $reader->int('LineLengthPixels');
        }
    }

    /** Счётчики за смену. */
    public function getTotals(): void
    {
        $this->get('kkt/counters/shift?' . $this->deviceQuery());
        $this->shiftTotals = $this->readObject(ResShiftTotal::fromArray(...));
    }

    // --- Отчёты по docId ---

    public function getReportX(): void
    {
        $this->getDocumentById('shift/x');
    }

    public function getReportZ(): void
    {
        $this->getDocumentById('shift/z');
    }

    public function getOpenShift(): void
    {
        $this->getDocumentById('shift/open');
    }

    public function getReportSettlement(): void
    {
        $this->getDocumentById('report/settlement');
    }

    // --- Списки отчётов за период ---

    public function getShiftList(): void
    {
        $extra = $this->reportType > 0 ? 'reportType=' . $this->reportType : null;
        $this->getReportListForPeriod('shift/z/list', $extra);
    }

    public function getOpenShiftList(): void
    {
        $this->getReportListForPeriod('shift/open/list');
    }

    public function getReportXList(): void
    {
        $this->getReportListForPeriod('shift/x/list');
    }

    public function getReportSettlementList(): void
    {
        $this->getReportListForPeriod('report/settlement/list');
    }

    // --- Коррекции ---

    public function printCheckCorrection120(): void
    {
        $this->post('correction120', $this->correction120Body());
    }

    public function printCheckCorrection120Async(): void
    {
        $this->post('correction120/async', $this->correction120Body());
    }

    public function printCheckCorrection105(): void
    {
        $this->post('correction105', $this->correction105Body());
    }

    public function printCheckCorrection105Async(): void
    {
        $this->post('correction105/async', $this->correction105Body());
    }

    public function getCorrection120(): void
    {
        $this->getDocumentById('correction120');
    }

    public function getCorrection120List(): void
    {
        $this->getCheckDocumentList('correction120/list');
    }

    public function getCorrection105(): void
    {
        $this->getDocumentById('correction105');
    }

    public function getCorrection105List(): void
    {
        $this->getCheckDocumentList('correction105/list');
    }

    // --- Чеки: получение ---

    /** Список чеков за смену (по shiftNumber). */
    public function getChecksByShift(): void
    {
        $this->get('check/list?' . $this->deviceQuery() . '&shift=' . $this->shiftNumber);
        $this->checks = $this->readCheckDocuments();
    }

    /** Список чеков за период (и опц. смену). */
    public function getCheckList(): void
    {
        $query = $this->deviceQuery() . '&' . $this->dateQuery($this->shiftsFrom, $this->shiftsTo);
        if ($this->shiftNumber > 0) {
            $query .= '&shift=' . $this->shiftNumber;
        }
        $this->get('check/list?' . $query);
        $this->checks = $this->readCheckDocuments();
    }

    /** Результат операции по docId. */
    public function getCheck(): void
    {
        $this->getDocumentById('check');
    }

    /** Статус выполнения задания по docId. */
    public function getTaskStatus(): void
    {
        $this->get('task/status?' . $this->idQuery());
        $this->taskStatus = $this->readObject(ResponseTaskStatus::fromArray(...));
        if ($this->taskStatus === null) {
            return;
        }
        if (($this->taskStatus->fiscalSign ?? '') !== '') {
            $this->fiscalSign = (string) $this->taskStatus->fiscalSign;
        }
        if ($this->taskStatus->docNumber > 0) {
            $this->checkNumber = $this->taskStatus->docNumber;
        }
        if ($this->taskStatus->shiftNumber > 0) {
            $this->shiftNumber = $this->taskStatus->shiftNumber;
        }
        if (($this->taskStatus->docId ?? '') !== '') {
            $this->documentId = (string) $this->taskStatus->docId;
        }
    }

    /** Фискальный признак (ФП) по номеру фискального документа (ФД). */
    public function getFiscalSign(): void
    {
        $this->get('check/fiscalSign?docNumber=' . $this->checkNumber . '&' . $this->deviceQuery());
        if ($this->ok && is_string($this->lastResult)) {
            $this->fiscalSign = $this->lastResult;
        }
    }

    /** Печать копии чека. */
    public function printCheckCopy(): void
    {
        if (trim($this->documentId) === '') {
            $this->post('check/copy/last?' . $this->deviceQuery());
        } else {
            $this->post('check/copy', ['DeviceName' => $this->deviceName, 'DocId' => $this->documentId]);
        }
    }

    /** Печать копии чека по данным ФН. */
    public function printCheckCopyFn(): void
    {
        $this->post('check/copy/fn', [
            'DeviceName' => $this->deviceName,
            'FnNumber' => $this->fnNumber,
            'FiscalSign' => $this->fiscalSign,
            'DocNumber' => $this->checkNumber,
        ]);
    }

    /** Печатная форма документа по docId. */
    public function getPrintForm(): void
    {
        $this->get('task/form?' . $this->idQuery());
        $this->printForm = $this->readList(PrintFormLine::fromArray(...));
    }

    // --- Наличные ---

    public function cashIn(): void
    {
        $this->post('cashin', $this->cashBody());
    }

    public function cashOut(): void
    {
        $this->post('cashout', $this->cashBody());
    }

    public function cashInAsync(): void
    {
        $this->post('cashin/async', $this->cashBody());
    }

    public function cashOutAsync(): void
    {
        $this->post('cashout/async', $this->cashBody());
    }

    public function openCashdrawer(): void
    {
        $this->post('cash/open', $this->fillBase());
    }

    /** Остаток наличных в денежном ящике. */
    public function getCash(): void
    {
        $this->get('cash?' . $this->deviceQuery());
        $result = $this->readResult();
        $this->cashBalance = is_array($result) ? (new Reader($result))->float('Sum') : 0.0;
    }

    public function getCashIn(): void
    {
        $this->getDocumentById('cashin');
    }

    public function getCashInList(): void
    {
        $this->getCheckDocumentList('cashin/list');
    }

    public function getCashOut(): void
    {
        $this->getDocumentById('cashout');
    }

    // --- Слипы ---

    public function printSlip(): void
    {
        $this->post('slip', $this->slipBody());
    }

    public function printSlipAsync(): void
    {
        $this->post('slip/async', $this->slipBody());
    }

    public function getSlip(): void
    {
        $this->getDocumentById('slip');
    }

    public function getSlipList(): void
    {
        $this->getCheckDocumentList('slip/list');
    }

    // --- Картинки ---

    public function sendPicture(): void
    {
        $this->post('picture', $this->uploadPictureBody());
    }

    public function getPictureList(): void
    {
        $this->get('picture/list?' . $this->deviceQuery());
        $this->pictures = $this->readList(Picture::fromArray(...));
    }

    public function getPicture(): void
    {
        $this->get('picture?' . $this->deviceQuery() . '&id=' . rawurlencode($this->pictureId));
        if ($this->ok && is_string($this->lastResult)) {
            $this->pictureBase64Result = $this->lastResult;
        }
    }

    public function deletePicture(): void
    {
        $this->delete('picture?' . $this->deviceQuery() . '&id=' . rawurlencode($this->pictureId));
    }

    // --- Маркировка ---

    public function openSessionRegistrationKm(): void
    {
        $this->post('marking/session/open', ['DeviceName' => $this->deviceName]);
    }

    public function closeSessionRegistrationKm(): void
    {
        $this->post('marking/session/close', ['DeviceName' => $this->deviceName]);
    }

    /** Локальная проверка кода маркировки на ККТ (ФФД 1.2). */
    public function requestKm(): void
    {
        if (trim($this->requestKmGuid) === '') {
            $this->requestKmGuid = self::newGuid();
        }
        $this->post('marking/km/request', $this->requestKmBody());
        $this->markingCheck = $this->readObject(RequestKmResult::fromArray(...));
    }

    /** Результат проверки кода маркировки в ОИСМ. */
    public function getProcessingKmResult(): void
    {
        $this->get('marking/km/result?' . $this->deviceQuery());
        $this->markingProcessing = $this->readObject(ProcessingKmResult::fromArray(...));
        $guid = $this->markingProcessing?->guid;
        if ($guid !== null && $guid !== '') {
            $this->requestKmGuid = $guid;
        }
    }

    /** Подтверждение включения проверенного КМ в документ. */
    public function confirmKm(): void
    {
        $this->post('marking/km/confirm', [
            'DeviceName' => $this->deviceName,
            'GUID' => $this->requestKmGuid,
            'ConfirmationType' => $this->confirmationType,
        ]);
    }

    public function verifyMarking(): void
    {
        $this->post('marking/km/verify', $this->markingCodesBody());
        $this->markingVerify = $this->readObject(MarkingVerifyResult::fromArray(...));
    }

    public function verifyMarkingTsPiot(): void
    {
        $this->post('marking/km/tspiot/verify', $this->markingCodesBody());
        $this->markingVerify = $this->readObject(MarkingVerifyResult::fromArray(...));
    }

    public function verifyMarkingLmcz(): void
    {
        $this->post('marking/km/lmcz/verify', $this->markingCodesBody());
        $this->markingVerify = $this->readObject(MarkingVerifyResult::fromArray(...));
    }

    // --- Версия / токен ---

    /** Версия сервера ККМ. */
    public function getVersion(): void
    {
        $this->get('version');
        if (is_string($this->lastResult)) {
            $this->serverVersion = $this->lastResult;
        } elseif ($this->lastResult !== null) {
            $this->serverVersion = (string) json_encode($this->lastResult, JSON_UNESCAPED_UNICODE);
        }
    }

    /** Получение токена авторизации по логину и паролю (Basic Auth). */
    public function getUserToken(): void
    {
        if (trim($this->authUserName) === '' || trim($this->authPassword) === '') {
            $this->ok = false;
            $this->errorCode = -1;
            $this->errorDescription = 'Укажите authUserName и authPassword для получения токена.';

            return;
        }
        $this->get('user/token', true);
        $this->userToken = $this->readObject(UserToken::fromArray(...));
        $tokenId = $this->userToken?->tokenId;
        if ($tokenId !== null && $tokenId !== '') {
            $this->token = $tokenId;
        }
    }

    // --- Пользователи ---

    public function getUserList(): void
    {
        $this->get('user/list');
        $this->users = $this->readList(ServiceUser::fromArray(...));
    }

    public function addUser(): void
    {
        $this->post('user', ['User' => $this->serviceUser?->toArray()]);
    }

    public function updateUser(): void
    {
        $this->put('user?id=' . rawurlencode($this->userId), $this->serviceUser?->toArray());
    }

    public function deleteUser(): void
    {
        $this->delete('user?id=' . rawurlencode($this->userId));
    }

    // --- Настройки службы ---

    public function getServiceSettings(): void
    {
        $this->get('service/settings');
        $this->serviceSettingsResult = $this->readObject(ServiceSettings::fromArray(...));
    }

    public function saveServiceSettings(): void
    {
        $this->post('service/settings', ['ServiceSettings' => $this->serviceSettings?->toArray()]);
    }

    // --- Устройства (администрирование) ---

    public function addDevice(): void
    {
        $this->post('kkt', $this->deviceSettingsRequest());
    }

    public function updateDevice(): void
    {
        $this->put('kkt', $this->deviceSettingsRequest());
    }

    public function deleteDevice(): void
    {
        $this->delete('kkt?device=' . rawurlencode($this->deviceName));
    }

    public function rebootDevice(): void
    {
        $this->post('kkt/reboot', $this->fillBase());
    }

    public function setDeviceFont(): void
    {
        $settings = $this->deviceSettings;
        $this->post('kkt/font/setting', [
            'DeviceName' => $this->deviceName,
            'TemplateSettingH1' => $settings?->templateSettingH1,
            'TemplateSettingH2' => $settings?->templateSettingH2,
            'TemplateSettingH3' => $settings?->templateSettingH3,
            'TemplateSettingH4' => $settings?->templateSettingH4,
            'TemplateSettingH5' => $settings?->templateSettingH5,
        ]);
    }

    public function getPoolList(): void
    {
        $this->get('pool/list');
        $this->pools = $this->readStringList();
    }

    public function getDeviceListByPool(): void
    {
        $this->get('kkt/list/byPool?pool=' . rawurlencode($this->poolName));
        $this->devices = $this->readList(DeviceListResponse::fromArray(...));
    }

    // --- Шаблоны печати ---

    public function addTemplate(): void
    {
        $this->post('template', $this->templateParameters?->toArray());
    }

    public function updateTemplate(): void
    {
        $this->put('template', $this->templateParameters?->toArray());
    }

    public function deleteTemplate(): void
    {
        $this->delete('template?id=' . rawurlencode($this->templateName));
    }

    public function getTemplateList(): void
    {
        $this->get('template/list');
        $this->templates = $this->readTemplateList();
    }

    public function getTemplate(): void
    {
        $this->get('template?name=' . rawurlencode($this->templateName));
        $this->printTemplate = $this->readObject(PrintTemplate::fromArray(...));
    }

    // --- Шаблоны чека ---

    public function addCheckTemplate(): void
    {
        $this->post('checkTemplate', $this->checkTemplateBody());
    }

    public function updateCheckTemplate(): void
    {
        $this->put('checkTemplate', $this->checkTemplateBody());
    }

    public function deleteCheckTemplate(): void
    {
        $this->delete('checkTemplate?id=' . rawurlencode($this->templateName));
    }

    public function getCheckTemplateList(): void
    {
        $this->get('checkTemplate/list');
        $this->checkTemplates = $this->readList(CheckTemplateListItem::fromArray(...));
    }

    public function getCheckTemplate(): void
    {
        $this->get('checkTemplate?id=' . rawurlencode($this->templateName));
        $this->checkTemplate = $this->readObject(CheckTemplate::fromArray(...));
    }

    // --- Очередь печати ---

    public function getQueue(): void
    {
        $this->get('queue');
        $this->queue = $this->readList(QueueItem::fromArray(...));
    }

    public function getQueueTask(): void
    {
        $this->get('queue/task?taskId=' . rawurlencode($this->queueTaskId));
        $this->queueTask = $this->readObject(QueueTaskState::fromArray(...));
    }

    public function getQueueTaskHistory(): void
    {
        $this->get('queue/task/history?taskId=' . rawurlencode($this->queueTaskId));
        $this->queueTask = $this->readObject(QueueTaskState::fromArray(...));
        $this->operationHistory = [];
        $history = $this->queueTask !== null ? $this->queueTask->history : [];
        foreach ($history as $h) {
            $this->operationHistory[] = new OperationHistoryItem(
                time: $h->time,
                state: $h->state,
                description: $h->description,
                document: null,
            );
        }
    }

    public function cancelQueueTask(): void
    {
        $this->delete('queue/task?taskId=' . rawurlencode($this->queueTaskId));
    }

    // --- Фискализация ---

    public function fiscalization(): void
    {
        $this->post('fiscalization', $this->fiscalizationBody());
    }

    public function fiscalizationAsync(): void
    {
        $this->post('fiscalization/async', $this->fiscalizationBody());
    }

    public function getFiscalization(): void
    {
        $this->getDocumentById('fiscalization');
        $this->fiscalizationDocument = $this->readObject(FiscalizationDocument::fromArray(...));
    }

    public function getFiscalizationList(): void
    {
        $this->get('fiscalization/list?' . $this->deviceQuery());
        $this->fiscalizations = $this->readList(FiscalizationDocument::fromArray(...));
    }

    // --- Операции ---

    /** Последняя операция из базы (tasktype = paymentType, isProcessed). */
    public function getOperationLast(): void
    {
        $processed = $this->isProcessed ? 'true' : 'false';
        $this->get('operation/last?tasktype=' . $this->paymentTypeValue() . '&isProcessed=' . $processed);
        $this->applyOperation($this->readObject(DeviceTaskInfo::fromArray(...)));
    }

    public function getOperation(): void
    {
        $this->get('operation?' . $this->docIdQuery());
        $this->applyOperation($this->readObject(DeviceTaskInfo::fromArray(...)));
    }

    public function getOperationHistory(): void
    {
        $this->get('operation/history?' . $this->docIdQuery());
        $this->operationHistory = $this->readList(OperationHistoryItem::fromArray(...));
    }

    public function getOperationTlv(): void
    {
        $this->get('operation/tlv?' . $this->docIdQuery());
        if ($this->ok && is_string($this->lastResult)) {
            $this->operationTlv = $this->lastResult;
        }
    }

    public function getOperationKm(): void
    {
        $this->get('operation/km?' . $this->docIdQuery());
        $this->operationKm = $this->readList(OperationKmRow::fromArray(...));
    }

    public function getOperationRelated(): void
    {
        $this->get('operation/related?' . $this->docIdQuery());
        $this->relatedOperations = $this->readList(DeviceTaskInfo::fromArray(...));
    }

    public function getOperationList(): void
    {
        $this->get('operation/list?' . $this->dateQuery($this->shiftsFrom, $this->shiftsTo));
        $this->operations = $this->readList(OperationListItem::fromArray(...));
    }

    /**
     * Список шаблонов печати: элементы могут быть строкой (только имя) или объектом.
     *
     * @return PrintTemplate[]
     */
    private function readTemplateList(): array
    {
        $result = $this->readResult();
        $list = [];
        if (is_array($result)) {
            foreach ($result as $item) {
                if (is_string($item)) {
                    $list[] = new PrintTemplate($item, 0, []);
                } elseif (is_array($item)) {
                    $list[] = PrintTemplate::fromArray($item);
                }
            }
        }

        return $list;
    }

    /**
     * @return array<string,mixed>
     */
    private function deviceSettingsRequest(): array
    {
        $settings = $this->deviceSettings;
        $name = $settings !== null && $settings->deviceName !== '' ? $settings->deviceName : $this->deviceName;
        if ($settings !== null) {
            $settings->deviceName = $name;
        }

        return [
            'DeviceName' => $name,
            'Settings' => $settings?->toArray(),
        ];
    }

    private static function newGuid(): string
    {
        $bytes = random_bytes(16);
        $bytes[6] = chr((ord($bytes[6]) & 0x0f) | 0x40);
        $bytes[8] = chr((ord($bytes[8]) & 0x3f) | 0x80);

        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($bytes), 4));
    }
}
