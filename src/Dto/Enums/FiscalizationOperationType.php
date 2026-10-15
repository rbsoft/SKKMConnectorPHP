<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Enums;

/**
 * Тип операции фискализации:
 *
 * - Registration — Регистрация
 * - ChangeParameters — Изменение параметров
 * - CloseFn — Закрытие ФН
 */
enum FiscalizationOperationType: int
{
    /** Регистрация. */
    case Registration = 1;
    /** Изменение параметров. */
    case ChangeParameters = 2;
    /** Закрытие ФН. */
    case CloseFn = 3;
}
