<?php

declare(strict_types=1);

namespace Skkm\Connector\Facade;

use Skkm\Connector\Dto\Marking\CodeMarkInfo;
use Skkm\Connector\Dto\Marking\LocalTrueApiCheckResult;

/**
 * Плоское представление одного результата локальной проверки маркировки.
 * Обёртка только для чтения поверх LocalTrueApiCheckResult.
 */
final class LocalCheckResult
{
    /** Версия ответа. */
    public readonly ?string $version;
    /** Метка времени запроса. */
    public readonly int $reqTimestamp;
    /** Идентификатор запроса. */
    public readonly ?string $reqId;
    /** Идентификатор инсталляции. */
    public readonly ?string $inst;
    /** Описание результата. */
    public readonly ?string $description;
    /** Код результата. */
    public readonly int $code;
    /** Количество проверенных кодов. */
    public readonly int $codesCount;
    /**
     * Проверенные коды маркировки.
     *
     * @var CodeMarkInfo[]
     */
    public readonly array $codes;

    public function __construct(LocalTrueApiCheckResult $source)
    {
        $this->version = $source->version;
        $this->reqTimestamp = $source->reqTimestamp;
        $this->reqId = $source->reqId;
        $this->inst = $source->inst;
        $this->description = $source->description;
        $this->code = $source->code;
        $this->codes = $source->codes;
        $this->codesCount = count($source->codes);
    }
}
