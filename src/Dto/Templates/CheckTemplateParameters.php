<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Templates;

/**
 * Параметры создания/изменения шаблона чека
 */
final class CheckTemplateParameters
{
    public function __construct(
        /** Имя шаблона (a-z A-Z 0-9 _ - ( ), без пробелов). */
        
        public string $name = '',
        public ?CheckTemplateDocument $document = null,
    ) {
    }

    /** @return array<string,mixed> */
    public function toArray(): array
    {
        return [
            'Name' => $this->name,
            'Document' => $this->document?->toArray(),
        ];
    }
}
