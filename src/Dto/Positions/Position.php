<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Positions;

/**
 * Позиция чека (абстрактная)
 */
abstract class Position
{
    /** @return array<string,mixed> */
    abstract public function toApiPosition(): array;
}
