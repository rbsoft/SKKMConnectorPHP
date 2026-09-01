<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Templates;

use Skkm\Connector\Dto\DtoInterface;

/**
 * Параметры создания/изменения шаблона печати (вход).
 */
final class TemplateParameters implements DtoInterface
{
    /**
     * @param TemplateItem[] $templateItems
     */
    public function __construct(
        /** Имя шаблона (a-z A-Z 0-9 _ - ( ), без пробелов). */
        public string $name = '',
        
        /** Тип: 0 реклама, 1 строки чека, 2 шапка/подвал. */
        public int $type = 0,
        public array $templateItems = [],
    ) {
    }

    public function toArray(): array
    {
        $items = [];
        foreach ($this->templateItems as $item) {
            $items[] = $item->toArray();
        }

        return [
            'Name' => $this->name,
            'Type' => $this->type,
            'TemplateItems' => $items,
        ];
    }
}
