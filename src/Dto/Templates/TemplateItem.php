<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Templates;

use Skkm\Connector\Dto\DtoInterface;
use Skkm\Connector\Support\Reader;

/**
 * Элемент шаблона печати (обёртка строки PrintLine).
 */
final class TemplateItem implements DtoInterface
{
    public function __construct(
        /** Строка печати шаблона. */
        public ?PrintLine $printLine = null,
    ) {
    }

    public function toArray(): array
    {
        return [
            'PrintLine' => $this->printLine?->toArray(),
        ];
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            printLine: $r->obj('PrintLine', PrintLine::fromArray(...)),
        );
    }
}
