<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Marking;

use Skkm\Connector\Dto\Enums\LocalModuleStatus;
use Skkm\Connector\Support\Reader;

/**
 * Результат проверки кодов маркировки через внешний сервис.
 */
final class MarkingVerifyResult
{
    /**
     * @param CodeMarkInfo[] $codes
     * @param array<string, ReplicationItem> $replicationStatus
     * @param LocalTrueApiCheckResult[] $localCheckResults
     */
    public function __construct(
        /** Код результата проверки. */
        public readonly int $code,
        /** Описание результата проверки. */
        public readonly string $description,
        /** Данные проверки кодов маркировки. */
        public readonly array $codes,
        /** Идентификатор операции проверки. */
        public readonly string $reqId,
        /** Временная метка операции проверки. */
        public readonly int $reqTimestamp,
        /** Признак офлайн-проверки. */
        public readonly bool $isCheckedOffline,
        /** Версия локального модуля проверки. */
        public readonly ?string $version = null,
        /** Статус локального модуля проверки. */
        public readonly LocalModuleStatus $status = LocalModuleStatus::Unknown,
        /** Адрес сервиса проверки. */
        public readonly ?string $serviceUrl = null,
        /** Требуется загрузка данных из ГИС МТ. */
        public readonly bool $requiresDownload = false,
        /** Статус репликации по товарным группам (ключ — товарная группа). */
        public readonly array $replicationStatus = [],
        /** Режим работы модуля. */
        public readonly ?string $operationMode = null,
        /** Имя модуля. */
        public readonly ?string $name = null,
        /** Метка времени последнего обновления данных. */
        public readonly int $lastUpdate = 0,
        /** Метка времени последней синхронизации с ГИС МТ. */
        public readonly int $lastSync = 0,
        /** Экземпляр модуля. */
        public readonly ?string $inst = null,
        /** ИНН. */
        public readonly ?string $inn = null,
        /** Версия базы данных модуля. */
        public readonly ?string $dbVersion = null,
        /** Дата последнего обновления (строкой). */
        public readonly ?string $lastUpdateDate = null,
        /** Дата последней синхронизации (строкой). */
        public readonly ?string $lastSyncDate = null,
        /** Результаты проверки локальным модулем «Честного знака». */
        public readonly array $localCheckResults = [],
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        $replication = [];
        $rawReplication = $r->raw('ReplicationStatus');
        if (is_array($rawReplication)) {
            foreach ($rawReplication as $key => $item) {
                if (is_array($item)) {
                    $replication[(string) $key] = ReplicationItem::fromArray($item);
                }
            }
        }

        return new self(
            code: $r->int('Code'),
            description: $r->string('Description'),
            codes: $r->listOf('Codes', CodeMarkInfo::fromArray(...)),
            reqId: $r->string('ReqId'),
            reqTimestamp: $r->int('ReqTimestamp'),
            isCheckedOffline: $r->bool('IsCheckedOffline'),
            version: $r->str('Version'),
            status: LocalModuleStatus::tryFrom($r->int('Status')) ?? LocalModuleStatus::Unknown,
            serviceUrl: $r->str('ServiceUrl'),
            requiresDownload: $r->bool('RequiresDownload'),
            replicationStatus: $replication,
            operationMode: $r->str('OperationMode'),
            name: $r->str('Name'),
            lastUpdate: $r->int('LastUpdate'),
            lastSync: $r->int('LastSync'),
            inst: $r->str('Inst'),
            inn: $r->str('Inn'),
            dbVersion: $r->str('DbVersion'),
            lastUpdateDate: $r->str('LastUpdateDate'),
            lastSyncDate: $r->str('LastSyncDate'),
            localCheckResults: $r->listOf('LocalCheckResults', LocalTrueApiCheckResult::fromArray(...)),
        );
    }
}
