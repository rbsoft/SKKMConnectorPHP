<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Admin;

use Skkm\Connector\Dto\DtoInterface;
use Skkm\Connector\Support\Reader;

/**
 * Настройки прокси-сервера.
 */
final class ProxyConfig implements DtoInterface
{
    public function __construct(
        public bool $isUseProxy = false,
        public bool $isUseProxyService = false,
        public bool $isUseProxyMarking = false,
        public string $ipAddress = '',
        public int $port = 0,
        public string $name = '',
        public string $password = '',
    ) {
    }

    public function toArray(): array
    {
        return [
            'IsUseProxy' => $this->isUseProxy,
            'IsUseProxyService' => $this->isUseProxyService,
            'IsUseProxyMarking' => $this->isUseProxyMarking,
            'IpAddress' => $this->ipAddress,
            'Port' => $this->port,
            'Name' => $this->name,
            'Password' => $this->password,
        ];
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            isUseProxy: $r->bool('IsUseProxy'),
            isUseProxyService: $r->bool('IsUseProxyService'),
            isUseProxyMarking: $r->bool('IsUseProxyMarking'),
            ipAddress: $r->string('IpAddress'),
            port: $r->int('Port'),
            name: $r->string('Name'),
            password: $r->string('Password'),
        );
    }
}
