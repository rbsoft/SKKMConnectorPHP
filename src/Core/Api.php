<?php

declare(strict_types=1);

namespace Skkm\Connector\Core;

use Skkm\Connector\Dto\Fiscalization\FiscalizationDocument;
use Skkm\Connector\Dto\Marking\MarkingVerifyResult;
use Skkm\Connector\Dto\Operations\DeviceTaskInfo;
use Skkm\Connector\Dto\Operations\OperationHistoryItem;
use Skkm\Connector\Dto\Operations\OperationKmRow;
use Skkm\Connector\Dto\Operations\OperationListItem;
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
use Skkm\Connector\Dto\Results\OverallTotals;
use Skkm\Connector\Dto\Results\ResShiftTotal;
use Skkm\Connector\Facade\OperationHistoryEntry;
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
     * Проверка доступности сервера ККМ. Не требует api_key.
     */
    public function ping(): bool
    {
        $this->get('ping');
        if (is_array($this->lastResult)) {
            $product = $this->lastResult['product'] ?? $this->lastResult['Product'] ?? null;
            $version = $this->lastResult['version'] ?? $this->lastResult['Version'] ?? null;
            if (is_string($product)) {
                $this->serverProduct = $product;
            }
            if (is_string($version)) {
                $this->serverVersion = $version;
            }
        }

        return $this->ok;
    }

    /**
     * Получение списка зарегистрированных ККТ.
     */
    public function getDeviceList(): bool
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

        return $this->ok;
    }

    /**
     * Подробная информация об устройстве ККТ (по deviceName).
     */
    public function getKktInfo(): bool
    {
        $this->get('kkt?' . $this->deviceQuery());
        $result = $this->readResult();
        $this->kkt = is_array($result) ? DataKkt::fromArray($result) : null;

        $kkt = $this->kkt;
        if ($kkt === null) {
            return $this->ok;
        }

        if (($kkt->serverVersion ?? '') !== '') {
            $this->serverVersion = (string) $kkt->serverVersion;
        }
        $this->applyStatus($kkt->status);
        $this->applyDeviceInfo($kkt->device);
        $this->applyFnInfo($kkt->fn);
        $fnSaleLocation = $kkt->fn?->saleLocation;
        if ($fnSaleLocation !== null && $fnSaleLocation !== '') {
            $this->saleLocation = $fnSaleLocation;
        }

        return $this->ok;
    }

    /**
     * Расширенный статус ККТ.
     */
    public function getStatus(): bool
    {
        $this->get('kkt/status?' . $this->deviceQuery());
        $result = $this->readResult();
        $this->applyStatus(is_array($result) ? KktStatus::fromArray($result) : null);

        return $this->ok;
    }

    /**
     * Печать кассового чека. Тело собирается из входных свойств
     * (paymentType, taxVariant, positions, payments, customer, …).
     */
    public function printCheck(): bool
    {
        if (!$this->validateCheck()) {
            return $this->ok;
        }

        return $this->post('check', $this->checkBody());
    }

    /**
     * Поставить фискальный чек в очередь печати (асинхронно на стороне сервера).
     */
    public function printCheckAsync(): bool
    {
        if (!$this->validateCheck()) {
            return $this->ok;
        }

        return $this->post('check/async', $this->checkBody());
    }

    /**
     * Открытие кассовой смены.
     */
    public function openShift(): bool
    {
        $this->post('shift/open', $this->fillBase());
        return $this->ok;
    }

    /**
     * Закрытие смены (Z-отчёт).
     */
    public function closeShift(): bool
    {
        $this->post('shift/z', $this->fillBase());
        return $this->ok;
    }

    /**
     * X-отчёт (без закрытия смены).
     */
    public function reportX(): bool
    {
        $this->post('shift/x', $this->fillBase());
        return $this->ok;
    }

    /**
     * Отчёт о состоянии расчётов.
     */
    public function reportSettlement(): bool
    {
        $this->post('report/settlement', $this->fillBase());
        return $this->ok;
    }

    // --- Асинхронные сменные операции ---

    public function openShiftAsync(): bool
    {
        $this->post('shift/open/async', $this->fillBase());
        return $this->ok;
    }

    public function closeShiftAsync(): bool
    {
        $this->post('shift/z/async', $this->fillBase());
        return $this->ok;
    }

    public function reportXAsync(): bool
    {
        $this->post('shift/x/async', $this->fillBase());
        return $this->ok;
    }

    public function reportSettlementAsync(): bool
    {
        $this->post('report/settlement/async', $this->fillBase());
        return $this->ok;
    }

    // --- Статус смены и счётчики ---

    /** Краткий статус смены и очереди ОФД. */
    public function getShiftStatus(): bool
    {
        $this->get('kkt/shift/status?' . $this->deviceQuery());
        $this->shiftStatus = $this->readObject(ResponseCurrentStatus::fromArray(...));
        if ($this->shiftStatus !== null) {
            $this->shiftNumber = $this->shiftStatus->shiftNumber;
            $this->checkNumber = $this->shiftStatus->checkNumber;
            $this->applyBacklog($this->shiftStatus->backlog);
        }
        return $this->ok;
    }

    /** Необнуляемые (накопительные) счётчики ККТ. */
    public function getOverAll(): bool
    {
        $this->get('kkt/counters/overall?' . $this->deviceQuery());
        $this->overallTotals = $this->readObject(OverallTotals::fromArray(...));
        $this->nonZeroSum = $this->overallTotals?->counters?->sales->sum ?? 0.0;
        return $this->ok;
    }

    /** Максимальная ширина строки чека устройства. */
    public function getLineLength(): bool
    {
        $this->get('kkt/lineLength?' . $this->deviceQuery());
        $result = $this->readResult();
        if (is_array($result)) {
            $reader = new Reader($result);
            $this->lineLength = $reader->int('LineLength');
            $this->lineLengthPixels = $reader->int('LineLengthPixels');
        }
        return $this->ok;
    }

    /** Счётчики за смену. */
    public function getTotals(): bool
    {
        $this->get('kkt/counters/shift?' . $this->deviceQuery());
        $this->shiftTotals = $this->readObject(ResShiftTotal::fromArray(...));
        return $this->ok;
    }

    // --- Отчёты по docId ---

    public function getReportX(string $documentId): bool
    {
        return $this->getDocumentById('shift/x', $documentId);
    }

    public function getReportZ(string $documentId): bool
    {
        return $this->getDocumentById('shift/z', $documentId);
    }

    public function getOpenShift(string $documentId): bool
    {
        return $this->getDocumentById('shift/open', $documentId);
    }

    public function getReportSettlement(string $documentId): bool
    {
        return $this->getDocumentById('report/settlement', $documentId);
    }

    // --- Списки отчётов за период ---

    public function getShiftList(): bool
    {
        $extra = $this->reportType > 0 ? 'reportType=' . $this->reportType : null;
        $this->getReportListForPeriod('shift/z/list', $extra);
        return $this->ok;
    }

    public function getOpenShiftList(): bool
    {
        $this->getReportListForPeriod('shift/open/list');
        return $this->ok;
    }

    public function getReportXList(): bool
    {
        $this->getReportListForPeriod('shift/x/list');
        return $this->ok;
    }

    public function getReportSettlementList(): bool
    {
        $this->getReportListForPeriod('report/settlement/list');
        return $this->ok;
    }

    // --- Коррекции ---

    public function printCheckCorrection120(): bool
    {
        if (!$this->validateCorrection120()) {
            return $this->ok;
        }

        return $this->post('correction120', $this->correction120Body());
    }

    public function printCheckCorrection120Async(): bool
    {
        if (!$this->validateCorrection120()) {
            return $this->ok;
        }

        return $this->post('correction120/async', $this->correction120Body());
    }

    public function printCheckCorrection105(): bool
    {
        if (!$this->validateCorrection105()) {
            return $this->ok;
        }

        return $this->post('correction105', $this->correction105Body());
    }

    public function printCheckCorrection105Async(): bool
    {
        if (!$this->validateCorrection105()) {
            return $this->ok;
        }

        return $this->post('correction105/async', $this->correction105Body());
    }

    public function getCorrection120(string $documentId): bool
    {
        return $this->getDocumentById('correction120', $documentId);
    }

    public function getCorrection120List(): bool
    {
        $this->getCheckDocumentList('correction120/list');
        return $this->ok;
    }

    public function getCorrection105(string $documentId): bool
    {
        return $this->getDocumentById('correction105', $documentId);
    }

    public function getCorrection105List(): bool
    {
        $this->getCheckDocumentList('correction105/list');
        return $this->ok;
    }

    // --- Чеки: получение ---

    /** Список чеков за смену. */
    public function getCheckList(int $shiftNumber): bool
    {
        $this->shiftNumber = $shiftNumber;
        $query = $this->deviceQuery() . '&' . $this->dateQuery() . '&shift=' . $shiftNumber;
        $this->get('check/list?' . $query);
        $this->checks = $this->readCheckDocuments();
        return $this->ok;
    }

    /** Результат операции по docId. */
    public function getCheck(string $documentId): bool
    {
        return $this->getDocumentById('check', $documentId);
    }

    /** Статус выполнения задания по docId. */
    public function getTaskStatus(string $documentId): bool
    {
        $this->documentId = $documentId;
        $this->get('task/status?' . $this->idQuery());
        $this->taskStatus = $this->readObject(ResponseTaskStatus::fromArray(...));
        if ($this->taskStatus === null) {
            return $this->ok;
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
        return $this->ok;
    }

    /** Фискальный признак (ФП) по номеру фискального документа (ФД). */
    public function getFiscalSign(int $docNumber): bool
    {
        $this->checkNumber = $docNumber;
        $this->get('check/fiscalSign?docNumber=' . $this->checkNumber . '&' . $this->deviceQuery());
        if ($this->ok && is_string($this->lastResult)) {
            $this->fiscalSign = $this->lastResult;
        }
        return $this->ok;
    }

    /** Печать копии чека по идентификатору документа. */
    public function printCheckCopy(): bool
    {
        return $this->post('check/copy', ['DeviceName' => $this->deviceName, 'DocId' => $this->documentId]);
    }

    /** Печать копии последнего чека. */
    public function printLastCheckCopy(): bool
    {
        return $this->post('check/copy/last?' . $this->deviceQuery());
    }

    /** Печать копии чека по данным ФН. */
    public function printCheckCopyFn(): bool
    {
        $this->post('check/copy/fn', [
            'DeviceName' => $this->deviceName,
            'FnNumber' => $this->fnNumber,
            'FiscalSign' => $this->fiscalSign,
            'DocNumber' => $this->checkNumber,
        ]);
        return $this->ok;
    }

    /** Печатная форма документа по docId. */
    public function getPrintForm(string $documentId): bool
    {
        $this->documentId = $documentId;
        $this->get('task/form?' . $this->idQuery());
        $this->printForm = $this->wrapPrintForm($this->readList(PrintFormLine::fromArray(...)));
        return $this->ok;
    }

    // --- Наличные ---

    public function cashIn(): bool
    {
        $this->post('cashin', $this->cashBody());
        return $this->ok;
    }

    public function cashOut(): bool
    {
        $this->post('cashout', $this->cashBody());
        return $this->ok;
    }

    public function cashInAsync(): bool
    {
        $this->post('cashin/async', $this->cashBody());
        return $this->ok;
    }

    public function cashOutAsync(): bool
    {
        $this->post('cashout/async', $this->cashBody());
        return $this->ok;
    }

    public function openCashdrawer(): bool
    {
        $this->post('cash/open', $this->fillBase());
        return $this->ok;
    }

    /** Остаток наличных в денежном ящике. */
    public function getCash(): bool
    {
        $this->get('cash?' . $this->deviceQuery());
        $result = $this->readResult();
        $this->cashBalance = is_array($result) ? (new Reader($result))->float('Sum') : 0.0;
        return $this->ok;
    }

    public function getCashIn(string $documentId): bool
    {
        return $this->getDocumentById('cashin', $documentId);
    }

    public function getCashInList(): bool
    {
        $this->getCheckDocumentList('cashin/list');
        return $this->ok;
    }

    public function getCashOut(string $documentId): bool
    {
        return $this->getDocumentById('cashout', $documentId);
    }

    // --- Слипы ---

    public function printSlip(): bool
    {
        $this->post('slip', $this->slipBody());
        return $this->ok;
    }

    public function printSlipAsync(): bool
    {
        $this->post('slip/async', $this->slipBody());
        return $this->ok;
    }

    public function getSlip(string $documentId): bool
    {
        return $this->getDocumentById('slip', $documentId);
    }

    public function getSlipList(): bool
    {
        $this->getCheckDocumentList('slip/list');
        return $this->ok;
    }

    // --- Картинки ---

    public function sendPicture(string $filePath): bool
    {
        $base64 = '';
        if (!$this->loadPicture($filePath, $base64)) {
            return $this->ok;
        }
        $name = $this->pictureId !== '' ? $this->pictureId : pathinfo($filePath, PATHINFO_FILENAME);

        return $this->post('picture', $this->uploadPictureBody($base64, $name));
    }

    public function getPictureList(): bool
    {
        $this->get('picture/list?' . $this->deviceQuery());
        $this->pictures = $this->readList(Picture::fromArray(...));
        return $this->ok;
    }

    public function getPicture(string $pictureId): bool
    {
        $this->pictureId = $pictureId;
        $this->get('picture?' . $this->deviceQuery() . '&id=' . rawurlencode($this->pictureId));
        if ($this->ok && is_string($this->lastResult)) {
            $this->pictureBase64Result = $this->lastResult;
        }
        return $this->ok;
    }

    public function deletePicture(): bool
    {
        $this->delete('picture?' . $this->deviceQuery() . '&id=' . rawurlencode($this->pictureId));
        return $this->ok;
    }

    // --- Маркировка ---

    public function openSessionRegistrationKm(): bool
    {
        $this->post('marking/session/open', ['DeviceName' => $this->deviceName]);
        return $this->ok;
    }

    public function closeSessionRegistrationKm(): bool
    {
        $this->post('marking/session/close', ['DeviceName' => $this->deviceName]);
        return $this->ok;
    }

    /** Локальная проверка кода маркировки на ККТ (ФФД 1.2). */
    public function requestKm(): bool
    {
        if (trim($this->requestKmGuid) === '') {
            $this->requestKmGuid = self::newGuid();
        }
        $this->post('marking/km/request', $this->requestKmBody());
        $this->markingCheck = $this->readObject(RequestKmResult::fromArray(...));
        return $this->ok;
    }

    /** Результат проверки кода маркировки в ОИСМ. */
    public function getProcessingKmResult(): bool
    {
        $this->get('marking/km/result?' . $this->deviceQuery());
        $this->markingProcessing = $this->readObject(ProcessingKmResult::fromArray(...));
        $guid = $this->markingProcessing?->guid;
        if ($guid !== null && $guid !== '') {
            $this->requestKmGuid = $guid;
        }
        return $this->ok;
    }

    /** Подтверждение включения проверенного КМ в документ. */
    public function confirmKm(): bool
    {
        $this->post('marking/km/confirm', [
            'DeviceName' => $this->deviceName,
            'GUID' => $this->requestKmGuid,
            'ConfirmationType' => self::enumInt($this->confirmationType),
        ]);
        return $this->ok;
    }

    public function verifyMarking(): bool
    {
        $this->post('marking/km/verify', $this->markingCodesBody());
        $this->markingVerify = $this->readObject(MarkingVerifyResult::fromArray(...));
        return $this->ok;
    }

    public function verifyMarkingTsPiot(): bool
    {
        $this->post('marking/km/tspiot/verify', $this->markingCodesBody());
        $this->markingVerify = $this->readObject(MarkingVerifyResult::fromArray(...));
        return $this->ok;
    }

    public function verifyMarkingLmcz(): bool
    {
        $this->post('marking/km/lmcz/verify', $this->markingCodesBody());
        $this->markingVerify = $this->readObject(MarkingVerifyResult::fromArray(...));
        return $this->ok;
    }

    // --- Версия ---

    /** Версия сервера ККМ. */
    public function getVersion(): bool
    {
        $this->get('version');
        if (is_string($this->lastResult)) {
            $this->serverVersion = $this->lastResult;
        } elseif ($this->lastResult !== null) {
            $this->serverVersion = (string) json_encode($this->lastResult, JSON_UNESCAPED_UNICODE);
        }
        return $this->ok;
    }

    public function rebootDevice(): bool
    {
        $this->post('kkt/reboot', $this->fillBase());
        return $this->ok;
    }

    public function getPoolList(): bool
    {
        $this->get('pool/list');
        $this->pools = $this->readStringList();
        return $this->ok;
    }

    public function getDeviceListByPool(): bool
    {
        $this->get('kkt/list/byPool?pool=' . rawurlencode($this->poolName));
        $this->devices = $this->readList(DeviceListResponse::fromArray(...));
        return $this->ok;
    }

    // --- Шаблоны печати ---

    public function addTemplate(): bool
    {
        if (!$this->validateTemplate()) {
            return $this->ok;
        }
        $this->post('template', $this->templateBody());
        if ($this->ok && is_string($this->lastResult)) {
            $this->templateName = $this->lastResult;
        }

        return $this->ok;
    }

    public function updateTemplate(): bool
    {
        if (!$this->validateTemplate()) {
            return $this->ok;
        }

        return $this->put('template', $this->templateBody());
    }

    public function deleteTemplate(?string $name = null): bool
    {
        if ($name !== null) {
            $this->templateName = $name;
        }
        if (!$this->validateTemplateName($this->templateName, 'шаблона печати')) {
            return $this->ok;
        }

        return $this->delete('template?id=' . rawurlencode($this->templateName));
    }

    public function getTemplateList(): bool
    {
        $this->get('template/list');
        $this->templates = $this->readTemplateList();
        return $this->ok;
    }

    public function getTemplate(string $name): bool
    {
        $this->templateName = $name;
        $this->get('template?name=' . rawurlencode($this->templateName));
        $this->applyTemplate($this->readObject(PrintTemplate::fromArray(...)));
        return $this->ok;
    }

    // --- Шаблоны чека ---

    public function addCheckTemplate(?string $name = null): bool
    {
        if ($name !== null) {
            $this->templateName = $name;
        }
        if (!$this->validateCheckTemplate($this->templateName)) {
            return $this->ok;
        }

        return $this->post('checkTemplate', $this->checkTemplateBody($this->templateName));
    }

    public function updateCheckTemplate(?string $name = null): bool
    {
        if ($name !== null) {
            $this->templateName = $name;
        }
        if (!$this->validateCheckTemplate($this->templateName)) {
            return $this->ok;
        }

        return $this->put('checkTemplate', $this->checkTemplateBody($this->templateName));
    }

    public function deleteCheckTemplate(?string $name = null): bool
    {
        if ($name !== null) {
            $this->templateName = $name;
        }
        if (!$this->validateTemplateName($this->templateName, 'шаблона чека')) {
            return $this->ok;
        }

        return $this->delete('checkTemplate?id=' . rawurlencode($this->templateName));
    }

    public function getCheckTemplateList(): bool
    {
        $this->get('checkTemplate/list');
        $this->checkTemplates = $this->readList(CheckTemplateListItem::fromArray(...));
        return $this->ok;
    }

    public function getCheckTemplate(string $name): bool
    {
        $this->templateName = $name;
        $this->get('checkTemplate?id=' . rawurlencode($this->templateName));
        $this->applyCheckTemplate($this->readObject(CheckTemplate::fromArray(...)));
        return $this->ok;
    }

    // --- Очередь печати ---

    public function getQueue(): bool
    {
        $this->get('queue');
        $this->queue = $this->readList(QueueItem::fromArray(...));
        return $this->ok;
    }

    public function getQueueTask(string $taskId): bool
    {
        $this->queueTaskId = $taskId;
        $this->get('queue/task?taskId=' . rawurlencode($this->queueTaskId));
        $this->queueTask = $this->readObject(QueueTaskState::fromArray(...));
        return $this->ok;
    }

    public function getQueueTaskHistory(string $taskId): bool
    {
        $this->queueTaskId = $taskId;
        $this->get('queue/task/history?taskId=' . rawurlencode($this->queueTaskId));
        $this->queueTask = $this->readObject(QueueTaskState::fromArray(...));
        $this->operationHistory = [];
        $history = $this->queueTask !== null ? $this->queueTask->history : [];
        foreach ($history as $h) {
            $this->operationHistory[] = new OperationHistoryEntry(new OperationHistoryItem(
                time: $h->time,
                state: $h->state,
                description: $h->description,
                info: $h->info,
                document: null,
            ));
        }
        return $this->ok;
    }

    public function cancelQueueTask(): bool
    {
        $this->delete('queue/task?taskId=' . rawurlencode($this->queueTaskId));
        return $this->ok;
    }

    // --- Фискализация ---

    public function fiscalization(): bool
    {
        $this->post('fiscalization', $this->fiscalizationBody());
        return $this->ok;
    }

    public function fiscalizationAsync(): bool
    {
        $this->post('fiscalization/async', $this->fiscalizationBody());
        return $this->ok;
    }

    public function getFiscalization(string $documentId): bool
    {
        $this->getDocumentById('fiscalization', $documentId);
        $this->fiscalizationDocument = $this->readObject(FiscalizationDocument::fromArray(...));
        return $this->ok;
    }

    public function getFiscalizationList(): bool
    {
        $this->get('fiscalization/list?' . $this->deviceQuery());
        $this->fiscalizations = $this->readList(FiscalizationDocument::fromArray(...));
        return $this->ok;
    }

    // --- Операции ---

    /** Последняя операция из базы (tasktype = paymentType, isProcessed). */
    public function getOperationLast(): bool
    {
        $processed = $this->isProcessed ? 'true' : 'false';
        $this->get('operation/last?tasktype=' . $this->paymentTypeValue() . '&isProcessed=' . $processed);
        $this->applyOperation($this->readObject(DeviceTaskInfo::fromArray(...)));
        return $this->ok;
    }

    public function getOperation(string $documentId): bool
    {
        $this->documentId = $documentId;
        $this->get('operation?' . $this->docIdQuery());
        $this->applyOperation($this->readObject(DeviceTaskInfo::fromArray(...)));
        return $this->ok;
    }

    public function getOperationHistory(string $documentId): bool
    {
        $this->documentId = $documentId;
        $this->get('operation/history?' . $this->docIdQuery());
        $this->operationHistory = $this->wrapOperationHistory($this->readList(OperationHistoryItem::fromArray(...)));
        return $this->ok;
    }

    public function getOperationTlv(string $documentId): bool
    {
        $this->documentId = $documentId;
        $this->get('operation/tlv?' . $this->docIdQuery());
        if ($this->ok && is_string($this->lastResult)) {
            $this->operationTlv = $this->lastResult;
        }
        return $this->ok;
    }

    public function getOperationKm(string $documentId): bool
    {
        $this->documentId = $documentId;
        $this->get('operation/km?' . $this->docIdQuery());
        $this->operationKm = $this->readList(OperationKmRow::fromArray(...));
        return $this->ok;
    }

    public function getOperationRelated(string $documentId): bool
    {
        $this->documentId = $documentId;
        $this->get('operation/related?' . $this->docIdQuery());
        $this->relatedOperations = $this->wrapRelatedOperations($this->readList(DeviceTaskInfo::fromArray(...)));
        return $this->ok;
    }

    public function getOperationList(): bool
    {
        $this->get('operation/list?' . $this->dateQuery());
        $this->operations = $this->readList(OperationListItem::fromArray(...));
        return $this->ok;
    }

    /**
     * Список имён шаблонов печати (как C# string[] Templates).
     *
     * @return string[]
     */
    private function readTemplateList(): array
    {
        $result = $this->readResult();
        $list = [];
        if (is_array($result)) {
            foreach ($result as $item) {
                if (is_string($item) && $item !== '') {
                    $list[] = $item;
                } elseif (is_array($item)) {
                    $name = $item['Name'] ?? $item['name'] ?? '';
                    if (is_string($name) && $name !== '') {
                        $list[] = $name;
                    }
                }
            }
        }

        return $list;
    }

    private static function newGuid(): string
    {
        $bytes = random_bytes(16);
        $bytes[6] = chr((ord($bytes[6]) & 0x0f) | 0x40);
        $bytes[8] = chr((ord($bytes[8]) & 0x3f) | 0x80);

        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($bytes), 4));
    }
}
