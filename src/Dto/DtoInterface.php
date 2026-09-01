<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto;

/** 
 * Контракт DTO для отправки на сервер.
 */
interface DtoInterface
{
    /** @return array<string,mixed> */
    public function toArray(): array;
}
