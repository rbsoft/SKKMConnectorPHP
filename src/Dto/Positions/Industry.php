<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Positions;

use Skkm\Connector\Dto\DtoInterface;
use Skkm\Connector\Support\Reader;

/**
 * Отраслевой реквизит предмета расчёта:
 *
 * - IdentifierFoiv — Идентификатор ФОИВ
 * - DocumentDate — Дата документа-основания
 * - DocumentNumber — Номер документа-основания
 * - AttributeValue — Значение отраслевого реквизита
 */
final class Industry implements DtoInterface
{
    public function __construct(
        /** Идентификатор ФОИВ. */
        public ?string $identifierFoiv = null,
        
        /** Дата документа основания. */
        public ?string $documentDate = null,
        
        /** Номер документа основания. */
        public ?string $documentNumber = null,
        
        /** Значение отраслевого реквизита. */
        public ?string $attributeValue = null,
    ) {
    }

    public function toArray(): array
    {
        return [
            'IdentifierFoiv' => $this->identifierFoiv,
            'DocumentDate' => $this->documentDate,
            'DocumentNumber' => $this->documentNumber,
            'AttributeValue' => $this->attributeValue,
        ];
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            identifierFoiv: $r->str('IdentifierFoiv'),
            documentDate: $r->str('DocumentDate'),
            documentNumber: $r->str('DocumentNumber'),
            attributeValue: $r->str('AttributeValue'),
        );
    }
}
