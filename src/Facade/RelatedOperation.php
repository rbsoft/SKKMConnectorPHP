<?php

declare(strict_types=1);

namespace Skkm\Connector\Facade;

use Skkm\Connector\Dto\Enums\CheckType;
use Skkm\Connector\Dto\Enums\DeviceClass;
use Skkm\Connector\Dto\Operations\DeviceTaskInfo;

/**
 * Плоское представление одной связанной операции.
 * Обёртка только для чтения поверх DeviceTaskInfo: разворачивает DeviceInfo/SenderInfo.
 */
final class RelatedOperation
{
    /** Идентификатор документа операции (docId). */
    public readonly string $docId;
    /** Тип операции/документа. */
    public readonly CheckType $taskType;
    /** Дата/время операции. */
    public readonly ?string $date;
    /** Базовый документ (для связанных операций). */
    public readonly string $baseDocId;
    /** Идентификатор запроса. */
    public readonly string $requestId;
    /** Имя кассы. */
    public readonly string $deviceName;
    /** Идентификатор терминала. */
    public readonly string $terminalId;
    /** Идентификатор пула. */
    public readonly string $poolId;
    /** Код результата. */
    public readonly int $resultCode;
    /** Описание результата. */
    public readonly string $resultDescription;
    /** Операция обработана. */
    public readonly bool $isProcessed;
    /** Версия клиента. */
    public readonly string $clientVersion;
    /** Версия сервера. */
    public readonly string $serverVersion;
    /** XML документа операции. */
    public readonly string $xml;

    // DeviceInfo
    /** Модель устройства. */
    public readonly ?string $deviceModel;
    /** Наименование модели устройства. */
    public readonly ?string $deviceModelName;
    /** Заводской номер устройства. */
    public readonly ?string $deviceSerialNumber;
    /** Версия прошивки устройства. */
    public readonly ?string $deviceFirmwareVersion;
    /** Версия конфигурации прошивки устройства. */
    public readonly ?string $deviceConfigurationVersion;
    /** Версия ФФД устройства. */
    public readonly ?string $deviceFfdVersion;
    /** Версия ФФД ФН. */
    public readonly ?string $deviceFnFfdVersion;
    /** Класс устройства. */
    public readonly ?DeviceClass $deviceClass;
    /** Часовая зона устройства. */
    public readonly int $deviceTimeZone;
    /** Фискальный режим устройства. */
    public readonly bool $deviceIsFiscal;

    // SenderInfo
    /** Приложение-отправитель. */
    public readonly ?string $senderAppName;
    /** Версия приложения-отправителя. */
    public readonly ?string $senderAppVersion;

    public function __construct(DeviceTaskInfo $source)
    {
        $this->docId = $source->docId;
        $this->taskType = $source->taskType;
        $this->date = $source->date;
        $this->baseDocId = $source->baseDocId;
        $this->requestId = $source->requestId;
        $this->deviceName = $source->deviceName;
        $this->terminalId = $source->terminalId;
        $this->poolId = $source->poolId;
        $this->resultCode = $source->resultCode;
        $this->resultDescription = $source->resultDescription;
        $this->isProcessed = $source->processed;
        $this->clientVersion = $source->clientVersion;
        $this->serverVersion = $source->serverVersion;
        $this->xml = $source->xml;

        $d = $source->deviceInfo;
        $this->deviceModel = $d?->model;
        $this->deviceModelName = $d?->modelName;
        $this->deviceSerialNumber = $d?->serialNumber;
        $this->deviceFirmwareVersion = $d?->firmwareVersion;
        $this->deviceConfigurationVersion = $d?->configurationVersion;
        $this->deviceFfdVersion = $d?->ffdVersion;
        $this->deviceFnFfdVersion = $d?->fnFfdVersion;
        $this->deviceClass = $d?->deviceClass;
        $this->deviceTimeZone = $d !== null ? $d->timeZone : 0;
        $this->deviceIsFiscal = $d !== null ? $d->isFiscal : false;

        $s = $source->senderInfo;
        $this->senderAppName = $s?->appName;
        $this->senderAppVersion = $s?->appVersion;
    }
}
