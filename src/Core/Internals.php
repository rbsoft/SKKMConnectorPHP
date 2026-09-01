<?php

declare(strict_types=1);

namespace Skkm\Connector\Core;

use Skkm\Connector\Data\KkmTransport;
use Skkm\Connector\Data\ResponseResult;
use Skkm\Connector\Dto\Operations\DeviceTaskInfo;
use Skkm\Connector\Dto\Results\CheckDocument;
use Skkm\Connector\Dto\Results\FiscalResult;
use Skkm\Connector\Dto\Results\ShiftListItem;

/**
 * Транспортная инфраструктура: настройка соединения, вызов, разбор ответа
 */
trait Internals
{
    private KkmTransport $http;

    private function transport(): KkmTransport
    {
        $this->http->host = $this->host;
        $this->http->port = $this->port;
        $this->http->useHttps = $this->useHttps;
        $this->http->token = $this->token;
        $this->http->terminalId = $this->terminalId;
        $this->http->basicAuthUser = $this->authUserName;
        $this->http->basicAuthPassword = $this->authPassword;
        $this->http->timeout = $this->timeout;

        return $this->http;
    }

    private function apply(ResponseResult $result): void
    {
        $this->ok = $result->success;
        $this->errorCode = $result->code;
        $this->errorDescription = $result->description;
        $this->lastResult = $result->result;
        $this->fiscalResult = null;
        $this->extractFiscalResult($this->lastResult);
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
        if (($fiscal->fiscalSign ?? '') === ''
            && $fiscal->fiscalNumber === 0
            && $fiscal->shiftNumber === 0
            && ($fiscal->docId ?? '') === ''
        ) {
            return;
        }

        $this->fiscalResult = $fiscal;

        if (($fiscal->fiscalSign ?? '') !== '') {
            $this->fiscalSign = (string) $fiscal->fiscalSign;
        }
        if ($fiscal->fiscalNumber > 0) {
            $this->checkNumber = $fiscal->fiscalNumber;
        }
        if ($fiscal->shiftNumber > 0) {
            $this->shiftNumber = $fiscal->shiftNumber;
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

    private function dateQuery(string $from, string $to): string
    {
        return 'from=' . rawurlencode($from) . '&to=' . rawurlencode($to);
    }

    /**
     * GET документа по DocumentId
     */
    private function getDocumentById(string $path): void
    {
        $this->get($path . '?' . $this->idQuery());
        $result = $this->readResult();
        $this->applyDocument(is_array($result) ? CheckDocument::fromArray($result) : null);
    }

    /**
     * GET списка документов по кассе
     */
    private function getCheckDocumentList(string $path): void
    {
        $this->get($path . '?' . $this->deviceQuery());
        $this->checks = $this->readCheckDocuments();
    }

    /**
     * GET списка за период
     */
    private function getReportListForPeriod(string $path, ?string $extraQuery = null): void
    {
        $query = $this->deviceQuery() . '&' . $this->dateQuery($this->shiftsFrom, $this->shiftsTo);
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
    }

    /**
     * @return CheckDocument[]
     */
    private function readCheckDocuments(): array
    {
        $result = $this->readResult();
        $list = [];
        if (is_array($result)) {
            foreach ($result as $item) {
                if (is_array($item)) {
                    $list[] = CheckDocument::fromArray($item);
                }
            }
        }

        return $list;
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

    private function get(string $path, bool $useBasicAuth = false): void
    {
        $this->apply($this->transport()->get($path, $useBasicAuth));
    }

    private function post(string $path, mixed $body = null): void
    {
        $this->apply($this->transport()->post($path, $body));
    }

    private function put(string $path, mixed $body = null): void
    {
        $this->apply($this->transport()->put($path, $body));
    }

    private function delete(string $path): void
    {
        $this->apply($this->transport()->delete($path));
    }
}
