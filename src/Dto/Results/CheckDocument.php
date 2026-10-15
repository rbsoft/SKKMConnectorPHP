<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Dto\CorrectionData;
use Skkm\Connector\Dto\Enums\CheckType;
use Skkm\Connector\Support\Reader;

/**
 * Сохранённый документ с сервера (чек, отчёт, коррекция).
 */
final class CheckDocument
{
    /**
     * @param CheckItem[] $checkItems
     */
    public function __construct(
        /** Позиции чека. */
        public readonly array $checkItems,
        /** Подтверждён в ФН. */
        public readonly bool $trustedInFn,
        /** Фискальный документ. */
        public readonly bool $isFiscal,
        /** Сдача. */
        public readonly float $change,
        /** Сумма с учётом скидки. Для внесения и выемки — фактическая сумма операции. */
        public readonly float $sum,
        /** Признак применения ККТ при осуществлении расчёта в безналичном порядке в сети «Интернет». */
        public readonly bool $operationOnline,
        /** Номер телефона или электронная почта клиента. */
        public readonly ?string $clientContact,
        /** Сведения о покупателе (клиенте). */
        public readonly ?CheckCustomer $customerDetail,
        /** Данные для отображения QR-кода чека. */
        public readonly ?QrCheckData $qrData,
        /** Оплаты. */
        public readonly ?CheckPayments $payments,
        /** Заголовок документа. */
        public readonly ?DocumentHeader $documentHeader,
        /** Регистрация чека без печати на ленте. */
        public readonly bool $electronically,
        /** Код налогообложения (СНО): 0 — ОСН, 1 — УСН, 2 — УСНД_Р, 3 — ЕНВД, 4 — ЕСН, 5 — ПСН. */
        public readonly int $taxType,
        /** Часовая зона: 0 — авто; 1 — МСК-1 / UTC+2; … 11 — МСК+9 / UTC+12. */
        public readonly int $timeZone,
        /** Данные коррекции (чеки коррекции 1.2 и 1.05). */
        public readonly ?CorrectionData $correctionData,
        /** Дополнительный реквизит чека (тег 1192). */
        public readonly ?string $additionalAttribute,
        /** Номер сессии. Используется для GET check/list. */
        public readonly int $shiftNumber,
        /** Номер фискального документа. */
        public readonly int $docNumber,
        /** Номер фискального документа за смену. */
        public readonly int $docNumberInShift,
        /** Фискальный признак документа. */
        public readonly ?string $fiscalSign,
        /** Серийный номер фискального накопителя. */
        public readonly ?string $fn,
        /** Время регистрации операции по часам ККМ. */
        public readonly ?string $fiscalDate,
        /** Имя кассира. */
        public readonly ?string $cashierName,
        /** ИНН кассира. */
        public readonly ?string $cashierVatin,
        /** Адрес проведения расчётов. */
        public readonly ?string $saleAddress,
        /** Место проведения расчётов. */
        public readonly ?string $saleLocation,
        /** Версия ФФД. */
        public readonly ?string $ffdVersion,
        /** Структура значений тегов документа. */
        public readonly ?string $tlv,
        /** Тип чека (<see cref="CheckType"/>). */
        public readonly CheckType $taskType,
        /** Идентификатор документа. */
        public readonly ?string $docId,
        /** Дата создания документа (с сохранением часового пояса сервера). */
        public readonly ?string $date,
        /** Идентификатор терминала, с которого пришёл документ. */
        public readonly ?string $terminalId,
        /** Имя устройства. */
        public readonly ?string $deviceName,
        /** Пул, который назначен чеку. */
        public readonly ?string $poolId,
        /** Результат обработки. */
        public readonly int $resultCode,
        /** Описание результата. */
        public readonly ?string $resultDescription,
        /** Признак удачного завершения обработки. */
        public readonly bool $processed,
        /** Версия сервера ККМ. */
        public readonly ?string $serverVersion,
        /** Сведения о ККТ на момент документа. */
        public readonly ?Device $deviceInfo,
        /** Сменные итоги (X/Z-отчёт). */
        public readonly ?ResShiftTotal $shiftTotal,
        /** Количество аннулирований (X/Z-отчёт). */
        public readonly int $anullatesCount,
        /** Сумма НДС 0% (коррекция 1.05). */
        public readonly float $taxSum0,
        /** Сумма НДС 5% (коррекция 1.05). */
        public readonly float $taxSum5,
        /** Сумма НДС 7% (коррекция 1.05). */
        public readonly float $taxSum7,
        /** Сумма НДС 10% (коррекция 1.05). */
        public readonly float $taxSum10,
        /** Сумма НДС 18% (коррекция 1.05). */
        public readonly float $taxSum18,
        /** Сумма НДС 20% (коррекция 1.05). */
        public readonly float $taxSum20,
        /** Сумма НДС 22% (коррекция 1.05). */
        public readonly float $taxSum22,
        /** Сумма без НДС (коррекция 1.05). */
        public readonly float $taxSumNone,
        /** Сумма НДС 5/105 (коррекция 1.05). */
        public readonly float $taxSum105,
        /** Сумма НДС 7/107 (коррекция 1.05). */
        public readonly float $taxSum107,
        /** Сумма НДС 10/110 (коррекция 1.05). */
        public readonly float $taxSum110,
        /** Сумма НДС 18/118 (коррекция 1.05). */
        public readonly float $taxSum118,
        /** Сумма НДС 20/120 (коррекция 1.05). */
        public readonly float $taxSum120,
        /** Сумма НДС 22/122 (коррекция 1.05). */
        public readonly float $taxSum122,
        /** Замена ставки НДС. */
        public readonly bool $isReplaceTax = false,
        /** Номер денежного ящика. */
        public readonly int $drawerNumber = 0,
        /** Остаток наличных в ящике (если есть в документе). */
        public readonly ?float $cashSum = null,
        /** Email отправителя чека. */
        public readonly ?string $senderEmail = null,
        /**
         * Строки печатной формы документа.
         *
         * @var PrintFormLine[]
         */
        public readonly array $lines = [],
        /**
         * Печатная форма: шапка.
         *
         * @var PrintFormLine[]
         */
        public readonly array $before = [],
        /**
         * Печатная форма: подвал.
         *
         * @var PrintFormLine[]
         */
        public readonly array $after = [],
        /** Необнуляемые итоги ККТ. */
        public readonly ?OverallTotals $overallTotals = null,
        /** Состояние обмена с ОФД на момент документа. */
        public readonly ?OfdStatus $ofdStatus = null,
        /** Дополнительные параметры вывода. */
        public readonly ?FiscalOutputParameters $outputParameters = null,
    ) {
    }

    /** @param array<array-key,mixed> $data */
    public static function fromArray(array $data): self
    {
        $r = new Reader($data);

        return new self(
            checkItems: $r->listOf('CheckItems', CheckItem::fromArray(...)),
            trustedInFn: $r->bool('TrustedInFn'),
            isFiscal: $r->bool('IsFiscal'),
            change: $r->float('Change'),
            sum: $r->float('Sum'),
            operationOnline: $r->bool('OperationOnline'),
            clientContact: $r->str('ClientContact'),
            customerDetail: $r->obj('CustomerDetail', CheckCustomer::fromArray(...)),
            qrData: $r->obj('QrData', QrCheckData::fromArray(...)),
            payments: $r->obj('Payments', CheckPayments::fromArray(...)),
            documentHeader: $r->obj('DocumentHeader', DocumentHeader::fromArray(...)),
            electronically: $r->bool('Electronically'),
            taxType: $r->int('TaxType'),
            timeZone: $r->int('TimeZone'),
            correctionData: $r->obj('CorrectionData', CorrectionData::fromArray(...)),
            additionalAttribute: $r->str('AdditionalAttribute'),
            shiftNumber: $r->int('ShiftNumber'),
            docNumber: $r->int('DocNumber'),
            docNumberInShift: $r->int('DocNumberInShift'),
            fiscalSign: $r->str('FiscalSign'),
            fn: $r->str('Fn'),
            fiscalDate: $r->str('FiscalDate'),
            cashierName: $r->str('CashierName'),
            cashierVatin: $r->str('CashierVatin'),
            saleAddress: $r->str('SaleAddress'),
            saleLocation: $r->str('SaleLocation'),
            ffdVersion: $r->str('FfdVersion'),
            tlv: $r->str('Tlv'),
            taskType: CheckType::tryFrom($r->int('TaskType')) ?? CheckType::Text,
            docId: $r->str('DocId'),
            date: $r->str('Date'),
            terminalId: $r->str('TerminalId'),
            deviceName: $r->str('DeviceName'),
            poolId: $r->str('PoolId'),
            resultCode: $r->int('ResultCode'),
            resultDescription: $r->str('ResultDescription'),
            processed: $r->bool('Processed'),
            serverVersion: $r->str('ServerVersion'),
            deviceInfo: $r->obj('DeviceInfo', Device::fromArray(...)),
            shiftTotal: $r->obj('ShiftTotal', ResShiftTotal::fromArray(...)),
            anullatesCount: $r->int('AnullatesCount'),
            taxSum0: $r->float('TaxSum0'),
            taxSum5: $r->float('TaxSum5'),
            taxSum7: $r->float('TaxSum7'),
            taxSum10: $r->float('TaxSum10'),
            taxSum18: $r->float('TaxSum18'),
            taxSum20: $r->float('TaxSum20'),
            taxSum22: $r->float('TaxSum22'),
            taxSumNone: $r->float('TaxSumNone'),
            taxSum105: $r->float('TaxSum105'),
            taxSum107: $r->float('TaxSum107'),
            taxSum110: $r->float('TaxSum110'),
            taxSum118: $r->float('TaxSum118'),
            taxSum120: $r->float('TaxSum120'),
            taxSum122: $r->float('TaxSum122'),
            isReplaceTax: $r->bool('IsReplaceTax'),
            drawerNumber: $r->int('DrawerNumber'),
            cashSum: $r->raw('CashSum') === null ? null : $r->float('CashSum'),
            senderEmail: $r->str('SenderEmail'),
            lines: $r->listOf('Lines', PrintFormLine::fromArray(...)),
            before: $r->listOf('Before', PrintFormLine::fromArray(...)),
            after: $r->listOf('After', PrintFormLine::fromArray(...)),
            overallTotals: $r->obj('OverallTotals', OverallTotals::fromArray(...)),
            ofdStatus: $r->obj('OfdStatus', OfdStatus::fromArray(...)),
            outputParameters: $r->obj('OutputParameters', FiscalOutputParameters::fromArray(...)),
        );
    }
}
