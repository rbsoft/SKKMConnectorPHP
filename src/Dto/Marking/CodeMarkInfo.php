<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Marking;

use Skkm\Connector\Support\Reader;

/**
 * Сведения о коде маркировки (результат проверки).
 */
final class CodeMarkInfo
{
    /**
     * @param int[] $groupIds
     * @param string[] $ogvs
     */
    public function __construct(
        public readonly string $cis,
        public readonly bool $valid,
        public readonly string $printView,
        public readonly array $groupIds,
        public readonly bool $verified,
        public readonly bool $realizable,
        public readonly bool $utilised,
        public readonly bool $found,
        public readonly int $errorCode,
        public readonly string $message,
        public readonly bool $isTracking,
        public readonly bool $sold,
        public readonly string $gtin,
        public readonly string $packageType,
        public readonly string $producerInn,
        public readonly bool $grayZone,
        public readonly bool $isBlocked,
        public readonly bool $isGreyGtin,
        public readonly array $ogvs,
        public readonly int $packageQuantity,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            cis: $r->string('Cis'),
            valid: $r->bool('Valid'),
            printView: $r->string('PrintView'),
            groupIds: $r->intList('GroupIds'),
            verified: $r->bool('Verified'),
            realizable: $r->bool('Realizable'),
            utilised: $r->bool('Utilised'),
            found: $r->bool('Found'),
            errorCode: $r->int('ErrorCode'),
            message: $r->string('Message'),
            isTracking: $r->bool('IsTracking'),
            sold: $r->bool('Sold'),
            gtin: $r->string('Gtin'),
            packageType: $r->string('PackageType'),
            producerInn: $r->string('ProducerInn'),
            grayZone: $r->bool('GrayZone'),
            isBlocked: $r->bool('IsBlocked'),
            isGreyGtin: $r->bool('IsGreyGtin'),
            ogvs: $r->stringList('Ogvs'),
            packageQuantity: $r->int('PackageQuantity'),
        );
    }
}
