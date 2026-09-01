<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Positions;

use Skkm\Connector\Dto\DtoInterface;

/**
 * Отраслевой реквизит предмета расчёта.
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
}
