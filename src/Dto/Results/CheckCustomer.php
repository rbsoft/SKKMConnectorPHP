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
        /** Наименование организации или фамилия, имя, отчество (при наличии). */
        public readonly ?string $info,
        /** ИНН организации или покупателя (клиента). */
        public readonly ?string $inn,
        /** Электронная почта. */
        public readonly ?string $email,
        /** Номер телефона. */
        public readonly ?string $phone,
        /** Дата рождения покупателя */
        public readonly ?string $dateOfBirth,
        /** Код страны (ОКСМ). */
        public readonly ?string $citizenship,
        /** Числовой код вида документа, удостоверяющего личность. */
        public readonly ?int $documentTypeCode,
        /** Данные документа, удостоверяющего личность. */
        public readonly ?string $documentData,
        /** Адрес покупателя. */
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
