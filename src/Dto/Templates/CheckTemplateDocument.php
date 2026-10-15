<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Templates;

use Skkm\Connector\Dto\CorrectionData;
use Skkm\Connector\Dto\Enums\CheckTimeZone;
use Skkm\Connector\Dto\Enums\CheckType;
use Skkm\Connector\Dto\Enums\TaxSystem;
use Skkm\Connector\Dto\Results\CheckCustomer;
use Skkm\Connector\Dto\Results\CheckItem;
use Skkm\Connector\Dto\Results\CheckPayments;
use Skkm\Connector\Support\Reader;

/**
 * Документ шаблона чека в том виде, в каком его отдаёт сервер.
 */
final class CheckTemplateDocument
{
    /**
     * @param CheckItem[] $checkItems
     */
    public function __construct(
        /** Тип чека */
        public CheckType $paymentType = CheckType::Text,
        /** Система налогообложения */
        public TaxSystem $taxVariant = TaxSystem::Osn,
        /** Часовая зона. */
        public ?CheckTimeZone $timeZone = null,
        /** Признак применения ККТ при расчёте в безналичном порядке в сети «Интернет». */
        public bool $operationOnline = false,
        /** Замена системы налогообложения настройками ККТ. */
        public bool $isReplaceTax = false,
        /** Формирование чека только в электронном виде (без печати на бумаге). */
        public bool $electronically = false,
        /** Фискальный документ. */
        public bool $isFiscal = false,
        /** Подтверждён в ФН. */
        public bool $trustedInFn = false,
        /** Сумма с учётом скидки. */
        public float $sum = 0,
        /** Сдача. */
        public float $change = 0,
        /** Номер документа «Уведомление о реализации МТ», в который включаются данные чека. */
        public int $mtNumber = 0,
        /** Ошибка при печати бумажной формы чека. */
        public bool $printError = false,
        /** Позиции шаблона. */
        public array $checkItems = [],
        /** Способы оплаты. */
        public ?CheckPayments $payments = null,
        /** Сведения о покупателе. */
        public ?CheckCustomer $customerDetail = null,
        /** Дополнительный реквизит чека (тег 1192). */
        public string $additionalAttribute = '',
        /** Данные коррекции, если шаблон — чек коррекции. */
        public ?CorrectionData $correctionData = null,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);
        $task = $r->raw('TaskType') ?? $r->raw('PaymentType');
        $tax = $r->raw('TaxType') ?? $r->raw('TaxVariant');
        $tz = $r->raw('TimeZone');

        return new self(
            paymentType: CheckType::tryFrom(is_numeric($task) ? (int) $task : 0) ?? CheckType::Text,
            taxVariant: TaxSystem::tryFrom(is_numeric($tax) ? (int) $tax : 0) ?? TaxSystem::Osn,
            timeZone: $tz === null ? null : (CheckTimeZone::tryFrom(is_numeric($tz) ? (int) $tz : 0) ?? CheckTimeZone::Auto),
            operationOnline: $r->bool('OperationOnline'),
            isReplaceTax: $r->bool('IsReplaceTax'),
            electronically: $r->bool('Electronically'),
            isFiscal: $r->bool('IsFiscal'),
            trustedInFn: $r->bool('TrustedInFn'),
            sum: $r->float('Sum'),
            change: $r->float('Change'),
            mtNumber: $r->int('MtNumber'),
            printError: $r->bool('PrintError'),
            checkItems: $r->listOf('CheckItems', CheckItem::fromArray(...)),
            payments: $r->obj('Payments', CheckPayments::fromArray(...)),
            customerDetail: $r->obj('CustomerDetail', CheckCustomer::fromArray(...)),
            additionalAttribute: $r->string('AdditionalAttribute'),
            correctionData: $r->obj('CorrectionData', CorrectionData::fromArray(...)),
        );
    }
}
