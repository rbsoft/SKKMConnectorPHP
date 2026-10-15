<?php

declare(strict_types=1);

namespace Skkm\Connector\Core;

use Skkm\Connector\Data\KkmTransport;
use Skkm\Connector\Data\ResponseResult;
use Skkm\Connector\Dto\Operations\DeviceTaskInfo;
use Skkm\Connector\Dto\Operations\OperationHistoryItem;
use Skkm\Connector\Dto\Results\Backlog;
use Skkm\Connector\Dto\Results\CheckDocument;
use Skkm\Connector\Dto\Results\Device;
use Skkm\Connector\Dto\Results\FiscalOutputParameters;
use Skkm\Connector\Dto\Results\FiscalResult;
use Skkm\Connector\Dto\Results\FnInfo;
use Skkm\Connector\Dto\Results\KktStatus;
use Skkm\Connector\Dto\Results\PrintFormLine;
use Skkm\Connector\Dto\Results\ShiftListItem;
use Skkm\Connector\Dto\Templates\CheckTemplate;
use Skkm\Connector\Dto\Templates\PrintTemplate;
use Skkm\Connector\Facade\Check;
use Skkm\Connector\Facade\OperationHistoryEntry;
use Skkm\Connector\Facade\PrintLine;
use Skkm\Connector\Facade\RelatedOperation;

/**
 * Транспортная инфраструктура: настройка соединения, вызов, разбор ответа
 */
trait Internals
{
    private KkmTransport $http;

    private function transport(): KkmTransport
    {
        [$host, $port] = $this->parseAddress();
        $this->http->host = $host;
        $this->http->port = $port;
        $this->http->token = $this->token;
        $this->http->terminalId = $this->terminalId;
        $this->http->timeout = $this->timeout;

        return $this->http;
    }

    /**
     * Разбор Address вида "host:port" (порт по умолчанию 4398).
     *
     * @return array{0:string,1:int}
     */
    private function parseAddress(): array
    {
        $address = trim($this->address);
        if ($address === '') {
            return ['localhost', 4398];
        }

        if (str_starts_with($address, '[')) {
            $end = strpos($address, ']');
            if ($end !== false) {
                $host = substr($address, 1, $end - 1);
                $rest = substr($address, $end + 1);
                $port = str_starts_with($rest, ':') ? (int) substr($rest, 1) : 4398;

                return [$host !== '' ? $host : 'localhost', $port > 0 ? $port : 4398];
            }
        }

        $pos = strrpos($address, ':');
        if ($pos === false) {
            return [$address, 4398];
        }

        $host = substr($address, 0, $pos);
        $port = (int) substr($address, $pos + 1);

        return [$host !== '' ? $host : 'localhost', $port > 0 ? $port : 4398];
    }

    private function apply(ResponseResult $result): void
    {
        $this->resetResponse();

        $this->ok = $result->success;
        $this->errorCode = $result->code;
        $this->errorDescription = $result->description;
        $this->lastResult = $result->result;

        // Строковый Result — это идентификатор документа (docId / taskId).
        if (is_string($this->lastResult)) {
            $this->documentId = '';
            if ($this->ok && $this->lastResult !== '') {
                $this->documentId = $this->lastResult;
            }

            return;
        }

        $this->extractFiscalResult($this->lastResult);
        if (is_array($this->lastResult) && $this->looksLikeDocument($this->lastResult)) {
            $this->applyDocument(CheckDocument::fromArray($this->lastResult));
        }
    }

    /**
     * Сбрасывает данные ответа, чтобы поля не залипали между вызовами.
     */
    private function resetResponse(): void
    {
        $this->fiscalResult = null;
        $this->fiscalSign = '';
        $this->fnNumber = '';
        $this->shiftNumber = 0;
        $this->checkNumber = 0;
        $this->checkNumberInShift = 0;
        $this->rnNumber = '';
        $this->fnsUrl = '';
        $this->documentId = '';
        $this->serverDateTime = '';
        $this->fiscalDateTime = '';
        $this->deviceDateTime = '';
        $this->computerTime = '';
        $this->deviceTime = '';
        $this->currentShiftState = null;
        $this->backlog = null;
        $this->backlogDocumentsCount = 0;
        $this->backlogFirstDocumentNumber = 0;
        $this->backlogFirstDocumentDateTime = null;
        $this->fnValidityDate = '';
        $this->fnDaysResources = 0;
        $this->isFnPresent = false;
        $this->isFiscal = false;
        $this->fnWarnings = null;
        $this->cashBalance = 0.0;
        $this->nonZeroSum = 0.0;
        $this->shiftDocumentsCount = 0;
        $this->shiftClosingCheckNumber = 0;
        $this->lineLength = 0;
        $this->lineLengthPixels = 0;
        $this->deviceModel = '';
        $this->deviceSerialNumber = '';
        $this->deviceFirmwareVersion = '';
        $this->deviceConfigurationVersion = '';
        $this->deviceFfdVersion = '';
        $this->fnFfdVersion = '';
        $this->deviceClass = null;
        $this->deviceTimeZone = 0;

        $this->check = null;
        $this->checks = [];
        $this->shifts = [];
        $this->status = null;
        $this->shiftStatus = null;
        $this->shiftTotals = null;
        $this->overallTotals = null;
        $this->kkt = null;
        $this->devices = [];
        $this->pictures = [];
        $this->pictureBase64Result = '';
        $this->taskStatus = null;
        $this->printForm = [];
        $this->pools = [];
        $this->queue = [];
        $this->queueTask = null;
        $this->operation = null;
        $this->operationHistory = [];
        $this->operationTlv = '';
        $this->operationKm = [];
        $this->relatedOperations = [];
        $this->operations = [];
        $this->printTemplate = null;
        $this->templates = [];
        $this->checkTemplate = null;
        $this->checkTemplates = [];
        $this->fiscalizationDocument = null;
        $this->fiscalizations = [];
        $this->markingCheck = null;
        $this->markingProcessing = null;
        $this->markingVerify = null;
        $this->serverVersion = '';
        $this->serverProduct = '';
    }

    /**
     * @param array<array-key, mixed> $result
     */
    private function looksLikeDocument(array $result): bool
    {
        foreach (['DocumentHeader', 'CheckItems', 'TaskType', 'FiscalDate', 'DrawerNumber'] as $key) {
            if (array_key_exists($key, $result)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Раскладывает фискальный блок ответа: заполняет $fiscalResult и переносит
     * ключевые значения в плоские свойства, не затирая их при ответах без
     * фискальных полей (аналог ExtractFiscalResult).
     */
    private function extractFiscalResult(mixed $result): void
    {
        if (!is_array($result)) {
            return;
        }

        $fiscal = FiscalResult::fromArray($result);

        $hasFiscal = ($fiscal->fiscalSign ?? '') !== ''
            || $fiscal->fiscalNumber > 0
            || $fiscal->shiftNumber > 0
            || ($fiscal->docId ?? '') !== ''
            || ($fiscal->fnNumber ?? '') !== ''
            || ($fiscal->rnNumber ?? '') !== ''
            || $fiscal->cashSum !== null
            || $fiscal->cashDrawer !== null
            || $fiscal->backlog !== null
            || $fiscal->outputParameters !== null
            || $fiscal->shiftTotal !== null
            || $fiscal->overallTotals !== null
            || $fiscal->deviceInfo !== null
            || $fiscal->shiftState !== null
            || ($fiscal->dateTime ?? '') !== ''
            || ($fiscal->fiscalDateTime ?? '') !== ''
            || ($fiscal->fnsUrl ?? '') !== '';

        if (!$hasFiscal) {
            return;
        }

        $this->fiscalResult = $fiscal;

        if (($fiscal->docId ?? '') !== '') {
            $this->documentId = (string) $fiscal->docId;
        }
        if ($fiscal->shiftNumber > 0) {
            $this->shiftNumber = $fiscal->shiftNumber;
        }
        if ($fiscal->fiscalNumber > 0) {
            $this->checkNumber = $fiscal->fiscalNumber;
        }
        if ($fiscal->shiftState !== null) {
            $this->currentShiftState = $fiscal->shiftState;
        }
        if (($fiscal->fnsUrl ?? '') !== '') {
            $this->fnsUrl = (string) $fiscal->fnsUrl;
        }
        if (($fiscal->fnNumber ?? '') !== '') {
            $this->fnNumber = (string) $fiscal->fnNumber;
            $this->isFnPresent = true;
        } elseif ($fiscal->fnNumber !== null) {
            $this->isFnPresent = false;
        }
        if (($fiscal->rnNumber ?? '') !== '') {
            $this->rnNumber = (string) $fiscal->rnNumber;
            $this->isFiscal = true;
        } elseif ($fiscal->rnNumber !== null) {
            $this->isFiscal = false;
        }
        if (($fiscal->fiscalSign ?? '') !== '') {
            $this->fiscalSign = (string) $fiscal->fiscalSign;
        }
        if (($fiscal->dateTime ?? '') !== '') {
            $this->serverDateTime = (string) $fiscal->dateTime;
        }
        if (($fiscal->fiscalDateTime ?? '') !== '') {
            $this->fiscalDateTime = (string) $fiscal->fiscalDateTime;
            $this->deviceDateTime = (string) $fiscal->fiscalDateTime;
        }

        if ($fiscal->cashDrawer !== null) {
            $this->cashBalance = $fiscal->cashDrawer->sum;
        } elseif ($fiscal->cashSum !== null) {
            $this->cashBalance = $fiscal->cashSum;
        }

        if ($fiscal->shiftTotal !== null) {
            $this->shiftTotals = $fiscal->shiftTotal;
        }
        if ($fiscal->overallTotals !== null) {
            $this->overallTotals = $fiscal->overallTotals;
        }

        $this->applyBacklog($fiscal->backlog);
        $this->applyOutputParameters($fiscal->outputParameters);
        $this->applyDeviceInfo($fiscal->deviceInfo);
    }

    /**
     * Переносит очередь непереданных документов в плоские свойства
     */
    private function applyBacklog(?Backlog $backlog): void
    {
        if ($backlog === null) {
            return;
        }

        $this->backlog = $backlog;
        $this->backlogDocumentsCount = $backlog->documentsCounter;
        if ($backlog->documentsCounter > 0) {
            $this->backlogFirstDocumentNumber = $backlog->documentFirstNumber;
            if (($backlog->documentFirstDateTime ?? '') !== '') {
                $this->backlogFirstDocumentDateTime = $backlog->documentFirstDateTime;
            }
        } else {
            $this->backlogFirstDocumentNumber = 0;
            $this->backlogFirstDocumentDateTime = null;
        }
    }

    /**
     * Переносит вложенный блок OutputParameters в плоские свойства
     */
    private function applyOutputParameters(?FiscalOutputParameters $output): void
    {
        if ($output === null) {
            return;
        }

        if ($output->shiftState !== null) {
            $this->currentShiftState = $output->shiftState;
        }
        if ($output->numberOfChecks > 0) {
            $this->checkNumberInShift = $output->numberOfChecks;
        }
        if ($output->numberOfDocuments > 0) {
            $this->shiftDocumentsCount = $output->numberOfDocuments;
        }
        if ($output->shiftClosingCheckNumber > 0) {
            $this->shiftClosingCheckNumber = $output->shiftClosingCheckNumber;
        }
        if (($output->dateTime ?? '') !== '') {
            $this->fiscalDateTime = (string) $output->dateTime;
            $this->deviceDateTime = (string) $output->dateTime;
        }
        if ($output->shiftNumber > 0) {
            $this->shiftNumber = $output->shiftNumber;
        }
        if ($output->checkNumber > 0) {
            $this->checkNumber = $output->checkNumber;
        }
        $this->cashBalance = $output->cashBalance;
        if (($output->fnValidityDate ?? '') !== '') {
            $this->fnValidityDate = (string) $output->fnValidityDate;
        }
        if ($output->resourcesFn > 0) {
            $this->fnDaysResources = $output->resourcesFn;
        } elseif ($this->fnValidityDate !== '') {
            $ts = strtotime($this->fnValidityDate);
            if ($ts !== false) {
                $days = (int) floor(($ts - strtotime('today')) / 86400);
                $this->fnDaysResources = $days < 0 ? 0 : $days;
            }
        }

        $this->applyBacklog($output->backlog);

        if ($output->fnWarnings !== null) {
            $this->fnWarnings = $output->fnWarnings;
        }
    }

    /**
     * Раскладывает сведения об устройстве на плоские поля коннектора.
     */
    private function applyDeviceInfo(?Device $device): void
    {
        if ($device === null) {
            return;
        }

        if (($device->model ?? '') !== '') {
            $this->deviceModel = (string) $device->model;
        }
        if (($device->serialNumber ?? '') !== '') {
            $this->deviceSerialNumber = (string) $device->serialNumber;
        }
        if (($device->firmwareVersion ?? '') !== '') {
            $this->deviceFirmwareVersion = (string) $device->firmwareVersion;
        }
        if (($device->configurationVersion ?? '') !== '') {
            $this->deviceConfigurationVersion = (string) $device->configurationVersion;
        }
        if (($device->ffdVersion ?? '') !== '') {
            $this->deviceFfdVersion = (string) $device->ffdVersion;
        }
        if (($device->fnFfdVersion ?? '') !== '') {
            $this->fnFfdVersion = (string) $device->fnFfdVersion;
        }
        $this->deviceClass = $device->deviceClass;
        if ($device->timeZone > 0) {
            $this->deviceTimeZone = $device->timeZone;
        }
        $this->isFiscal = $device->isFiscal;
        if ($device->lineLength > 0) {
            $this->lineLength = $device->lineLength;
        }
        if ($device->lineLengthPixels > 0) {
            $this->lineLengthPixels = $device->lineLengthPixels;
        }
    }

    /**
     * Раскладывает статус ККТ на плоские поля коннектора.
     */
    private function applyStatus(?KktStatus $status): void
    {
        $this->status = $status;
        if ($status === null) {
            return;
        }

        $this->shiftNumber = $status->shiftNumber;
        $this->checkNumber = $status->docNumber;
        $this->currentShiftState = $status->shiftState();
        $this->computerTime = (string) ($status->computerTime ?? '');
        $this->deviceTime = (string) ($status->deviceTime ?? '');
        $this->lineLength = $status->lineLength;
        if ($status->lineLengthPixels > 0) {
            $this->lineLengthPixels = $status->lineLengthPixels;
        }
        $this->isFnPresent = $status->isFnPresent;
        $this->isFiscal = $status->isFiscal;
        if ($status->warnings !== null) {
            $this->fnWarnings = $status->warnings;
        }
        $this->applyBacklog($status->backlog);
    }

    /**
     * Раскладывает сведения о фискальном накопителе.
     */
    private function applyFnInfo(?FnInfo $fn): void
    {
        if ($fn === null) {
            return;
        }

        $this->fnNumber = $fn->serialNumber ?? '';
        $this->rnNumber = $fn->rnNumber ?? '';
        $this->fnsUrl = $fn->fnsUrl ?? '';
        if ($this->fnWarnings === null && $fn->warnings !== null) {
            $this->fnWarnings = $fn->warnings;
        }
        if ($this->fnFfdVersion === '' && ($fn->ffdVersion ?? '') !== '') {
            $this->fnFfdVersion = (string) $fn->ffdVersion;
        }
        if (($fn->validityDate ?? '') !== '') {
            $this->fnValidityDate = (string) $fn->validityDate;
            $ts = strtotime($this->fnValidityDate);
            if ($ts !== false) {
                $days = (int) floor(($ts - strtotime('today')) / 86400);
                $this->fnDaysResources = $days < 0 ? 0 : $days;
            }
        }
    }

    /**
     * Типизированный разбор поля Result. На первом этапе возвращает разобранный
     * массив; при наличии класса DTO здесь будет вызываться его fromArray().
     */
    private function readResult(): mixed
    {
        return $this->lastResult;
    }

    /**
     * Разбор поля Result в типизированный объект через его fromArray().
     *
     * @template T
     * @param callable(array<array-key,mixed>):T $factory
     * @return T|null
     */
    private function readObject(callable $factory): mixed
    {
        $result = $this->lastResult;

        return is_array($result) ? $factory($result) : null;
    }

    /**
     * Разбор поля Result в список типизированных объектов.
     *
     * @template T
     * @param callable(array<array-key,mixed>):T $factory
     * @return list<T>
     */
    private function readList(callable $factory): array
    {
        $result = $this->lastResult;
        $out = [];
        if (is_array($result)) {
            foreach ($result as $item) {
                if (is_array($item)) {
                    $out[] = $factory($item);
                }
            }
        }

        return $out;
    }

    /**
     * Result как строка
     */
    private function readString(): string
    {
        return is_string($this->lastResult) ? $this->lastResult : '';
    }

    /**
     * Result как список строк.
     *
     * @return list<string>
     */
    private function readStringList(): array
    {
        $result = $this->lastResult;
        $out = [];
        if (is_array($result)) {
            foreach ($result as $item) {
                if (is_string($item)) {
                    $out[] = $item;
                }
            }
        }

        return $out;
    }

    private function deviceQuery(): string
    {
        return 'device=' . rawurlencode($this->deviceName);
    }

    private function idQuery(): string
    {
        return 'id=' . rawurlencode($this->documentId);
    }

    private function docIdQuery(): string
    {
        return 'docId=' . rawurlencode($this->documentId);
    }

    private function dateQuery(?string $from = null, ?string $to = null): string
    {
        $from = $from ?? $this->shiftsFrom;
        $to = $to ?? $this->shiftsTo;
        if ($from === '') {
            $from = date('Y-m-d', strtotime('-7 days') ?: time());
        }
        if ($to === '') {
            $to = date('Y-m-d');
        }

        return 'from=' . rawurlencode($from) . '&to=' . rawurlencode($to);
    }

    /**
     * GET документа по DocumentId
     */
    private function getDocumentById(string $path, ?string $documentId = null): bool
    {
        if ($documentId !== null) {
            $this->documentId = $documentId;
        }
        $this->get($path . '?' . $this->idQuery());
        $result = $this->readResult();
        $this->applyDocument(is_array($result) ? CheckDocument::fromArray($result) : null);

        return $this->ok;
    }

    /**
     * GET списка документов по кассе
     */
    private function getCheckDocumentList(string $path): bool
    {
        $this->get($path . '?' . $this->deviceQuery());
        $this->checks = $this->readCheckDocuments();

        return $this->ok;
    }

    /**
     * GET списка за период
     */
    private function getReportListForPeriod(string $path, ?string $extraQuery = null): bool
    {
        $query = $this->deviceQuery() . '&' . $this->dateQuery();
        if ($extraQuery !== null && $extraQuery !== '') {
            $query .= '&' . $extraQuery;
        }
        $this->get($path . '?' . $query);
        $result = $this->readResult();
        $this->shifts = [];
        if (is_array($result)) {
            foreach ($result as $item) {
                if (is_array($item)) {
                    $this->shifts[] = ShiftListItem::fromArray($item);
                }
            }
        }

        return $this->ok;
    }

    /**
     * @return Check[]
     */
    private function readCheckDocuments(): array
    {
        $result = $this->readResult();
        $list = [];
        if (is_array($result)) {
            foreach ($result as $item) {
                if (is_array($item)) {
                    $list[] = new Check(CheckDocument::fromArray($item));
                }
            }
        }

        return $list;
    }

    /**
     * @param PrintFormLine[] $lines
     * @return PrintLine[]
     */
    private function wrapPrintForm(array $lines): array
    {
        $out = [];
        foreach ($lines as $line) {
            $out[] = new PrintLine($line);
        }

        return $out;
    }

    /**
     * @param OperationHistoryItem[] $items
     * @return OperationHistoryEntry[]
     */
    private function wrapOperationHistory(array $items): array
    {
        $out = [];
        foreach ($items as $item) {
            $out[] = new OperationHistoryEntry($item);
        }

        return $out;
    }

    /**
     * @param DeviceTaskInfo[] $items
     * @return RelatedOperation[]
     */
    private function wrapRelatedOperations(array $items): array
    {
        $out = [];
        foreach ($items as $item) {
            $out[] = new RelatedOperation($item);
        }

        return $out;
    }

    /**
     * Переносит данные документа в плоские поля.
     */
    private function applyDocument(?CheckDocument $document): void
    {
        $this->check = $document;
        if ($document === null) {
            return;
        }

        $this->applyDeviceInfo($document->deviceInfo);
        if ($document->shiftTotal !== null) {
            $this->shiftTotals = $document->shiftTotal;
        }
        if ($document->overallTotals !== null) {
            $this->overallTotals = $document->overallTotals;
        }
        if ($document->lines !== []) {
            $this->printForm = $this->wrapPrintForm($document->lines);
        }

        if (($document->fiscalSign ?? '') !== '') {
            $this->fiscalSign = (string) $document->fiscalSign;
        }
        if ($document->docNumber > 0) {
            $this->checkNumber = $document->docNumber;
        }
        if ($document->shiftNumber > 0) {
            $this->shiftNumber = $document->shiftNumber;
        }
        if (($document->docId ?? '') !== '') {
            $this->documentId = (string) $document->docId;
        }
        if ($document->docNumberInShift > 0) {
            $this->checkNumberInShift = $document->docNumberInShift;
        }

        $header = $document->documentHeader;
        if ($header !== null) {
            if (($header->fn ?? '') !== '') {
                $this->fnNumber = (string) $header->fn;
                $this->isFnPresent = true;
            }
            if (($header->rnNumber ?? '') !== '') {
                $this->rnNumber = (string) $header->rnNumber;
                $this->isFiscal = true;
            }
            if (($header->fnsUrl ?? '') !== '') {
                $this->fnsUrl = (string) $header->fnsUrl;
            }
        }
    }

    /**
     * Шаблон печати из ответа: имя, тип и строки во вход (addText / addBarcode / …).
     */
    private function applyTemplate(?PrintTemplate $template): void
    {
        $this->printTemplate = $template;
        if ($template === null) {
            return;
        }
        if ($template->name !== '') {
            $this->templateName = $template->name;
        }
        $this->templateType = $template->type;
        $this->restorePositionsFromPrintLines($template);
    }

    /**
     * Шаблон чека из ответа: имя и документ во вход (оплаты, позиции, коррекция).
     */
    private function applyCheckTemplate(?CheckTemplate $template): void
    {
        $this->checkTemplate = $template;
        if ($template !== null && $template->name !== '') {
            $this->templateName = $template->name;
        }
        if ($template?->document !== null) {
            $this->restoreCheckFromTemplate($template->document);
        }
    }

    /**
     * Переносит данные операции в $operation и DocumentId.
     */
    private function applyOperation(?DeviceTaskInfo $operation): void
    {
        $this->operation = $operation;
        if ($operation !== null && $operation->docId !== '') {
            $this->documentId = $operation->docId;
        }
    }

    private function get(string $path): bool
    {
        $this->apply($this->transport()->get($path));

        return $this->ok;
    }

    private function post(string $path, mixed $body = null): bool
    {
        $this->apply($this->transport()->post($path, $body));

        return $this->ok;
    }

    private function put(string $path, mixed $body = null): bool
    {
        $this->apply($this->transport()->put($path, $body));

        return $this->ok;
    }

    private function delete(string $path): bool
    {
        $this->apply($this->transport()->delete($path));

        return $this->ok;
    }
}
