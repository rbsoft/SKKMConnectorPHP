<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Admin;

use Skkm\Connector\Support\Reader;

/**
 * Токен авторизации пользователя (ответ user/token).
 */
final class UserToken
{
    public function __construct(
        public readonly string $tokenId,
        public readonly string $expire,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            tokenId: $r->string('tokenId'),
            expire: $r->string('expire'),
        );
    }
}
