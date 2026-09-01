<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Admin;

use Skkm\Connector\Dto\DtoInterface;
use Skkm\Connector\Support\Reader;

/**
 * Настройки службы печати.
 */
final class ServiceSettings implements DtoInterface
{
    public function __construct(
        public int $wcfServicePort = 0,
        public int $webServicePort = 0,
        public string $serviceTimeOut = '',
        public ?ProxyConfig $proxyServerSettings = null,
        public int $maxQueueSize = 0,
        public bool $repeatPrintingOnError = false,
    ) {
    }

    public function toArray(): array
    {
        return [
            'WcfServicePort' => $this->wcfServicePort,
            'WebServicePort' => $this->webServicePort,
            'ServiceTimeOut' => $this->serviceTimeOut,
            'ProxyServerSettings' => $this->proxyServerSettings?->toArray(),
            'MaxQueueSize' => $this->maxQueueSize,
            'RepeatPrintingOnError' => $this->repeatPrintingOnError,
        ];
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            wcfServicePort: $r->int('WcfServicePort'),
            webServicePort: $r->int('WebServicePort'),
            serviceTimeOut: $r->string('ServiceTimeOut'),
            proxyServerSettings: $r->obj('ProxyServerSettings', ProxyConfig::fromArray(...)),
            maxQueueSize: $r->int('MaxQueueSize'),
            repeatPrintingOnError: $r->bool('RepeatPrintingOnError'),
        );
    }
}
