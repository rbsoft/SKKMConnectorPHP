<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto;

use Skkm\Connector\Dto\Enums\CorrectionTypes;
use Skkm\Connector\Support\Reader;

/**
 * Данные коррекции:
 *
 * - Type — Тип коррекции (enum CorrectionTypes)
 * - Description — Описание коррекции
 * - Date — Дата совершения корректируемого расчёта
 * - Number — Номер предписания налогового органа (для Type = ПоПредписанию)
 */
final class CorrectionData implements DtoInterface
{
    public function __construct(
        /** Тип коррекции. */
        public CorrectionTypes $type = CorrectionTypes::Самостоятельно,
        
        /** Описание коррекции. */
        public string $description = '',
        
        /** Дата корректируемого расчёта (строка даты). */
        public string $date = '',
        
        /** Номер предписания налогового органа. */
        public string $number = '',
    ) {
    }

    public function toArray(): array
    {
        return [
            'Type' => $this->type->value,
            'Description' => $this->description,
            'Date' => $this->date,
            'Number' => $this->number,
        ];
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            type: CorrectionTypes::tryFrom($r->int('Type')) ?? CorrectionTypes::Самостоятельно,
            description: $r->string('Description'),
            date: $r->string('Date'),
            number: $r->string('Number'),
        );
    }
}
