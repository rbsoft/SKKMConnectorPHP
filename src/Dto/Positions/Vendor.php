<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Positions;

use Skkm\Connector\Dto\DtoInterface;

/**
 * Данные поставщика:
 *
 * - Name — Наименование поставщика
 * - Phones — Телефон(ы) поставщика
 * - Vatin — ИНН поставщика
 */
final class Vendor implements DtoInterface
{
    /**
     * @param string[]|null $phones Телефоны поставщика
     */
    public function __construct(
        /** Наименование поставщика. */
        public ?string $name = null,
        
        /** Телефоны поставщика. */
        public ?array $phones = null,
        
        /** ИНН поставщика. */
        public ?string $vatin = null,
    ) {
    }

    public function toArray(): array
    {
        return [
            'Name' => $this->name,
            'Phones' => $this->phones,
            'Vatin' => $this->vatin,
        ];
    }
}
