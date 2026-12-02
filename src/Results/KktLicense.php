<?php

declare(strict_types=1);

namespace RBSoftSkkm\Results;

use DateTimeImmutable;

/**
 * Лицензия ККТ (SkkmConnector::$KktLicenses).
 */
final class KktLicense
{
    /** Номер лицензии. */
    public int $Number = 0;

    /** Наименование лицензии. */
    public ?string $Name = null;

    /** Действует с. */
    public DateTimeImmutable $ValidFrom;

    /** Действует до. */
    public DateTimeImmutable $ValidUntil;

    /** Версия узла. */
    public ?string $UnitVersion = null;

    /** Описание лицензии. */
    public ?string $Description = null;

    /** Признак активной лицензии. */
    public bool $IsActive = false;

    public function __construct()
    {
        $empty = new DateTimeImmutable('0001-01-01 00:00:00');
        $this->ValidFrom = $empty;
        $this->ValidUntil = $empty;
    }
}
