<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto;

/**
 * Сведения о кассире.
 */
final class Cashier implements DtoInterface
{
    public function __construct(
        /** Имя кассира. */
        public ?string $name = null,
        
        /** ИНН кассира. */
        public ?string $vatin = null,
    ) {
    }

    public function toArray(): array
    {
        return [
            'Name' => $this->name,
            'Vatin' => $this->vatin,
        ];
    }
}
