<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Operations;

use Skkm\Connector\Dto\Enums\KmCheckInitiator;
use Skkm\Connector\Dto\Enums\KmResultCheckStatus;
use Skkm\Connector\Dto\Enums\KmVerificationMethod;
use Skkm\Connector\Support\Reader;

/**
 * Строка журнала кодов маркировки операции.
 */
final class OperationKmRow
{
    /**
     * @param string[] $docIds
     */
    public function __construct(
        /** Код маркировки (КиЗ). */
        public readonly string $cis,
        /** Время проверки кода. */
        public readonly ?string $checkedAt,
        /** Код маркировки без крипто-подписи. */
        public readonly string $printView,
        /** Сообщение о результате проверки. */
        public readonly string $message,
        /** Статус проверки КМ (enum KmResultCheckStatus). */
        public readonly KmResultCheckStatus $checkStatus,
        /** Наименование позиции чека. */
        public readonly string $positionName,
        /** Идентификаторы связанных документов. */
        public readonly array $docIds,
        /** Цена продажи (в копейках). */
        public readonly int $salePrice,
        /** Имя устройства. */
        public readonly string $deviceName,
        /** Идентификатор марки. */
        public readonly string $markId,
        /** Способ проверки КМ (enum KmVerificationMethod). */
        public readonly KmVerificationMethod $kmVerificationMethod,
        /** Инициатор проверки КМ (enum KmCheckInitiator). */
        public readonly KmCheckInitiator $kmCheckInitiator,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            cis: $r->string('Cis'),
            checkedAt: $r->str('CheckedAt'),
            printView: $r->string('PrintView'),
            message: $r->string('Message'),
            checkStatus: KmResultCheckStatus::tryFrom($r->int('CheckStatus')) ?? KmResultCheckStatus::Recoverable,
            positionName: $r->string('PositionName'),
            docIds: $r->stringList('DocIds'),
            salePrice: $r->int('SalePrice'),
            deviceName: $r->string('DeviceName'),
            markId: $r->string('MarkId'),
            kmVerificationMethod: KmVerificationMethod::tryFrom($r->int('KmVerificationMethod')) ?? KmVerificationMethod::None,
            kmCheckInitiator: KmCheckInitiator::tryFrom($r->int('KmCheckInitiator')) ?? KmCheckInitiator::Request,
        );
    }
}
