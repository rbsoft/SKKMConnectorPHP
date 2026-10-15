<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Marking;

use Skkm\Connector\Support\Reader;

/**
 * Результат проверки кодов локальным модулем «Честного знака».
 */
final class LocalTrueApiCheckResult
{
    /**
     * @param CodeMarkInfo[] $codes
     */
    public function __construct(
        /** Версия локального модуля. */
        public readonly ?string $version,
        /** Временная метка запроса. */
        public readonly int $reqTimestamp,
        /** Идентификатор запроса. */
        public readonly ?string $reqId,
        /** Экземпляр модуля. */
        public readonly ?string $inst,
        /** Описание результата. */
        public readonly ?string $description,
        /** Сведения по проверенным кодам. */
        public readonly array $codes,
        /** Код результата. */
        public readonly int $code,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            version: $r->str('Version'),
            reqTimestamp: $r->int('ReqTimestamp'),
            reqId: $r->str('ReqId'),
            inst: $r->str('Inst'),
            description: $r->str('Description'),
            codes: $r->listOf('Codes', CodeMarkInfo::fromArray(...)),
            code: $r->int('Code'),
        );
    }
}
