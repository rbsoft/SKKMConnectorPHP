<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto;

/**
 * Операционный реквизит чека:
 *
 * - DateTime — Дата и время операции
 * - OperationId — Идентификатор операции
 * - OperationData — Данные операции
 */
final class OperationalAttribute implements DtoInterface
{
    public function __construct(
        /** Дата, время операции. */
        public ?string $dateTime = null,
        
        /** Идентификатор операции. */
        public ?int $operationId = null,
        
        /** Данные операции. */
        public ?string $operationData = null,
    ) {
    }

    public function toArray(): array
    {
        return [
            'DateTime' => $this->dateTime,
            'OperationId' => $this->operationId,
            'OperationData' => $this->operationData,
        ];
    }
}
