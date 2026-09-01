<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Results;

use Skkm\Connector\Dto\CorrectionData;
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
        public readonly array $checkItems,
        public readonly bool $trustedInFn,
        public readonly bool $isFiscal,
        public readonly float $change,
        public readonly float $sum,
        public readonly bool $operationOnline,
        public readonly ?string $clientContact,
        public readonly ?CheckCustomer $customerDetail,
        public readonly ?QrCheckData $qrData,
        public readonly ?CheckPayments $payments,
        public readonly ?DocumentHeader $documentHeader,
        public readonly bool $electronically,
        public readonly int $taxType,
        public readonly int $timeZone,
        public readonly ?CorrectionData $correctionData,
        public readonly ?string $additionalAttribute,
        public readonly int $shiftNumber,
        public readonly int $docNumber,
        public readonly int $docNumberInShift,
        public readonly ?string $fiscalSign,
        public readonly ?string $fn,
        public readonly ?string $fiscalDate,
        public readonly ?string $cashierName,
        public readonly ?string $cashierVatin,
        public readonly ?string $saleAddress,
        public readonly ?string $saleLocation,
        public readonly ?string $ffdVersion,
        public readonly ?string $tlv,
        public readonly int $taskType,
        public readonly ?string $docId,
        public readonly ?string $date,
        public readonly ?string $terminalId,
        public readonly ?string $deviceName,
        public readonly ?string $poolId,
        public readonly int $resultCode,
        public readonly ?string $resultDescription,
        public readonly bool $processed,
        public readonly ?string $serverVersion,
        public readonly ?Device $deviceInfo,
        public readonly ?ResShiftTotal $shiftTotal,
        public readonly int $anullatesCount,
        public readonly float $taxSum0,
        public readonly float $taxSum5,
        public readonly float $taxSum7,
        public readonly float $taxSum10,
        public readonly float $taxSum18,
        public readonly float $taxSum20,
        public readonly float $taxSum22,
        public readonly float $taxSumNone,
        public readonly float $taxSum105,
        public readonly float $taxSum107,
        public readonly float $taxSum110,
        public readonly float $taxSum118,
        public readonly float $taxSum120,
        public readonly float $taxSum122,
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
            taskType: $r->int('TaskType'),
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
        );
    }
}
