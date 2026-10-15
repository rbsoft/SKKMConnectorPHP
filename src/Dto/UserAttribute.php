<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto;

/**
 * Дополнительный реквизит пользователя чека:
 *
 * - Name — Имя реквизита
 * - Value — Значение реквизита
 */
final class UserAttribute implements DtoInterface
{
    public function __construct(
        /** Имя реквизита. */
        public ?string $name = null,
        
        /** Значение реквизита. */
        public ?string $value = null,
    ) {
    }

    public function toArray(): array
    {
        return [
            'Name' => $this->name,
            'Value' => $this->value,
        ];
    }
}
