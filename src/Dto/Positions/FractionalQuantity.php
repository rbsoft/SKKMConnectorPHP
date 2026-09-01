<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Positions;

use Skkm\Connector\Dto\DtoInterface;

/**
 * Дробное количество предмета расчёта.
 */
final class FractionalQuantity implements DtoInterface
{
    public function __construct(
        /** Числитель. */
        public int $numerator = 0,
        /** Знаменатель. */
        public int $denominator = 0,
    ) {
    }

    public function toArray(): array
    {
        return [
            'Numerator' => $this->numerator,
            'Denominator' => $this->denominator,
        ];
    }
}
