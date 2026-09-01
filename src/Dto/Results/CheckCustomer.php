<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Support\Reader;

/**
 * Сведения о покупателе из ответа.
 */
final class CheckCustomer
{
    public function __construct(
        public readonly ?string $info,
        public readonly ?string $inn,
        public readonly ?string $email,
        public readonly ?string $phone,
        public readonly ?string $dateOfBirth,
        public readonly ?string $citizenship,
        public readonly ?int $documentTypeCode,
        public readonly ?string $documentData,
        public readonly ?string $address,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            info: $r->str('Info'),
            inn: $r->str('Inn'),
            email: $r->str('Email'),
            phone: $r->str('Phone'),
            dateOfBirth: $r->str('DateOfBirth'),
            citizenship: $r->str('Citizenship'),
            documentTypeCode: $r->raw('DocumentTypeCode') === null ? null : $r->int('DocumentTypeCode'),
            documentData: $r->str('DocumentData'),
            address: $r->str('Address'),
        );
    }
}
