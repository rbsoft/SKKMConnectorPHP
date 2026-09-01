<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Admin;

use Skkm\Connector\Dto\DtoInterface;
use Skkm\Connector\Support\Reader;

/**
 * Пользователь сервера ККМ
 * Id/TokenId/Password уходят только если заданы.
 */
final class ServiceUser implements DtoInterface
{
    public function __construct(
        /** Логин. */
        public string $userName = '',
        
        /** Полное имя. */
        public string $fullName = '',
        
        /** ИНН. */
        public string $vatin = '',
        
        /** Роль: 0 — администратор, 1 — сотрудник. */
        public int $role = 0,
        
        /** Идентификатор пользователя. */
        public ?string $id = null,
        
        /** Токен пользователя. */
        public ?string $tokenId = null,
        
        /** Пароль (при создании и смене). */
        public ?string $password = null,
    ) {
    }

    public function toArray(): array
    {
        return [
            'Id' => $this->id,
            'UserName' => $this->userName,
            'FullName' => $this->fullName,
            'Vatin' => $this->vatin,
            'Role' => $this->role,
            'TokenId' => $this->tokenId,
            'Password' => $this->password,
        ];
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            userName: $r->string('UserName'),
            fullName: $r->string('FullName'),
            vatin: $r->string('Vatin'),
            role: $r->int('Role'),
            id: $r->str('Id'),
            tokenId: $r->str('TokenId'),
            password: $r->str('Password'),
        );
    }
}
