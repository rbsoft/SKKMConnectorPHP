<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto;

/**
 * Сведения о покупателе (клиенте):
 *
 * - Info — Наименование организации или ФИО
 * - Vatin — ИНН покупателя
 * - Email — Электронная почта
 * - Phone — Телефон
 * - DateOfBirth — Дата рождения
 * - Citizenship — Код страны гражданства
 * - DocumentTypeCode — Код вида документа (таблица 116 ФФД)
 * - DocumentData — Данные документа, удостоверяющего личность
 * - Address — Адрес покупателя
 *
 * Заполните только нужные поля.
 */
final class Customer implements DtoInterface
{
    public function __construct(
        /** Наименование организации или ФИО. */
        public ?string $info = null,

        /** ИНН покупателя. */
        public ?string $vatin = null,

        /** Электронная почта покупателя. */
        public ?string $email = null,

        /** Номер телефона. */
        public ?string $phone = null,

        /** Дата рождения покупателя. */
        public ?string $dateOfBirth = null,

        /** Числовой код страны. */
        public ?string $citizenship = null,

        /** Код вида документа, удостоверяющего личность (таблица 116). */
        public ?string $documentTypeCode = null,

        /** Данные документа, удостоверяющего личность. */
        public ?string $documentData = null,
        
        /** Адрес покупателя. */
        public ?string $address = null,
    ) {
    }

    public function toArray(): array
    {
        return [
            'Info' => $this->info,
            'Vatin' => $this->vatin,
            'Email' => $this->email,
            'Phone' => $this->phone,
            'DateOfBirth' => $this->dateOfBirth,
            'Citizenship' => $this->citizenship,
            'DocumentTypeCode' => $this->documentTypeCode,
            'DocumentData' => $this->documentData,
            'Address' => $this->address,
        ];
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new \Skkm\Connector\Support\Reader($data);

        return new self(
            info: $r->str('Info'),
            vatin: $r->str('Vatin'),
            email: $r->str('Email'),
            phone: $r->str('Phone'),
            dateOfBirth: $r->str('DateOfBirth'),
            citizenship: $r->str('Citizenship'),
            documentTypeCode: $r->str('DocumentTypeCode'),
            documentData: $r->str('DocumentData'),
            address: $r->str('Address'),
        );
    }
}
