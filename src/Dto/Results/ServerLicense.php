<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Support\Reader;

/**
 * Лицензия сервера ККМ на устройство.
 */
final class ServerLicense
{
    public function __construct(
        /** Код ошибки. */
        public readonly int $code,
        /** Лицензия выдана конечному пользователю (false — партнёру для перепродажи). */
        public readonly bool $isEndUser,
        /** Признак активации. */
        public readonly bool $isActivated,
        /** Признак блокировки. */
        public readonly bool $isBlocked,
        /** Дата блокировки. */
        public readonly ?string $blockDate,
        /** Дата продажи. */
        public readonly ?string $date,
        /** Дата истечения срока действия. */
        public readonly ?string $expired,
        /** Дата истечения доступа к обновлениям. */
        public readonly ?string $updateExpired,
        /** Количество ККМ, которые можно привязать к одной лицензии. */
        public readonly int $limitInstalls,
        /** Требуется привязка объектов лицензирования после привязки. */
        public readonly bool $needObjectActivation,
        /** Количество объектов привязки на каждую установку. */
        public readonly int $limitObjects,
        /** Индекс установочного токена. */
        public readonly int $setupTokenIndex,
        /** Время последней проверки лицензии. */
        public readonly ?string $licenseUpdated,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            code: $r->int('code'),
            isEndUser: $r->bool('isEndUser'),
            isActivated: $r->bool('isActivated'),
            isBlocked: $r->bool('isBlocked'),
            blockDate: $r->str('blockDate'),
            date: $r->str('date'),
            expired: $r->str('expired'),
            updateExpired: $r->str('updateExpired'),
            limitInstalls: $r->int('limitInstalls'),
            needObjectActivation: $r->bool('needObjectActivation'),
            limitObjects: $r->int('limitObjects'),
            setupTokenIndex: $r->int('setupTokenIndex'),
            licenseUpdated: $r->str('licenseUpdated'),
        );
    }
}
