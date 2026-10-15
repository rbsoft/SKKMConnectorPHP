<?php

declare(strict_types=1);

namespace Skkm\Connector\Core;

use Brick\Math\BigDecimal;
use Skkm\Connector\Dto\Enums\AgentType;
use Skkm\Connector\Dto\Enums\CheckTimeZone;
use Skkm\Connector\Dto\Enums\CheckType;
use Skkm\Connector\Dto\Enums\CorrectionTypes;
use Skkm\Connector\Dto\Enums\ElectronicPaymentMethod;
use Skkm\Connector\Dto\Enums\KmConfirmationType;
use Skkm\Connector\Dto\Enums\MarkingPlannedStatus;
use Skkm\Connector\Dto\Enums\MeasureOfQuantity;
use Skkm\Connector\Dto\Enums\PictureAlignment;
use Skkm\Connector\Dto\Enums\PrintTemplateType;
use Skkm\Connector\Dto\Enums\TaxSystem;
use Skkm\Connector\Dto\Positions\Position;

/**
 * Входные данные запросов (плоский фасад — как в C#).
 * Атрибуты чека (покупатель, оплаты, агент, поставщик, отраслевой/операционный/
 * пользовательский реквизиты, коррекция) задаются плоскими полями.
 */
trait CheckInput
{
    // --- Чек ---

    /** Тип чека / задания (enum CheckType). */
    public CheckType $paymentType = CheckType::Sale;

    /** Система налогообложения (enum TaxSystem). Задавайте через setTaxType(). */
    public TaxSystem $taxVariant = TaxSystem::Osn;

    /** Задать систему налогообложения. */
    public function setTaxType(TaxSystem $taxVariant): void
    {
        $this->taxVariant = $taxVariant;
    }

    /**
     * Товары и строки печати (добавляйте через addPosition/addText/addBarcode/…).
     *
     * @var Position[]
     */
    private array $positions = [];

    /** Только обработанные операции. */
    public bool $isProcessed = false;

    /** Часовая зона места расчётов (enum CheckTimeZone). */
    public ?CheckTimeZone $timeZone = null;

    /** Чек только в электронном виде (без печати на бумаге). */
    public bool $isElectronically = false;

    /** Текст перед товарной частью. */
    public string $textBefore = '';

    /** Текст после товарной части. */
    public string $textAfter = '';

    /** Место проведения расчётов. */
    public string $saleLocation = '';

    /** Адрес проведения расчётов. */
    public string $saleAddress = '';

    /** Адрес электронной почты отправителя чека. */
    public string $senderEmail = '';

    /** Расчёт в безналичном порядке в сети «Интернет». */
    public bool $isOperationOnline = false;

    /** Дополнительный реквизит чека (БСО), тег 1192. */
    public string $additionalAttribute = '';

    // --- Отраслевой реквизит чека (плоский) ---

    /** Идентификатор ФОИВ отраслевого реквизита чека. */
    public string $industryIdentifierFoiv = '';
    /** Дата документа-основания отраслевого реквизита чека. */
    public string $industryAttributeDocumentDate = '';
    /** Номер документа-основания отраслевого реквизита чека. */
    public string $industryAttributeDocumentNumber = '';
    /** Значение отраслевого реквизита чека. */
    public string $industryAttributeValue = '';

    // --- Дополнительный реквизит пользователя (плоский) ---

    /** Наименование дополнительного реквизита пользователя. */
    public string $userAttributeName = '';
    /** Значение дополнительного реквизита пользователя. */
    public string $userAttributeValue = '';

    // --- Операционный реквизит чека (плоский) ---

    /** Дата и время операции операционного реквизита чека. */
    public string $operationalAttributeDateTime = '';
    /** Идентификатор операции операционного реквизита чека. */
    public ?int $operationalAttributeOperationId = null;
    /** Данные операции операционного реквизита чека. */
    public string $operationalAttributeData = '';

    // --- Безналичная оплата (плоская детализация) ---

    /** Сумма безналичной оплаты по транзакции. */
    public int|float|string|BigDecimal $electronicPaymentAmount = 0;
    /** Признак способа безналичной оплаты (enum ElectronicPaymentMethod). */
    public ElectronicPaymentMethod $electronicPaymentMethod = ElectronicPaymentMethod::FullPrepayment;
    /** Идентификаторы безналичной оплаты. */
    public string $electronicPaymentIdentifiers = '';
    /** Дополнительные сведения о безналичной оплате. */
    public string $electronicPaymentAdditionalInformation = '';

    /**
     * Детализация нескольких безналичных оплат. Если список не пуст, в чек уходит он.
     *
     * @var \Skkm\Connector\Dto\ElectronicPayment[]
     */
    public array $electronicPayments = [];

    // --- Агент (плоский) ---

    /** Признак агента (enum AgentType). */
    public ?AgentType $agentSign = null;
    /** Операция платёжного агента. */
    public string $payingAgentOperation = '';
    /** @var string[]|null Телефон(ы) платёжного агента. */
    public ?array $payingAgentPhone = null;
    /** @var string[]|null Телефон(ы) оператора по приёму платежей. */
    public ?array $receivePaymentsOperatorPhone = null;
    /** @var string[]|null Телефон(ы) оператора перевода. */
    public ?array $moneyTransferOperatorPhone = null;
    /** Наименование оператора перевода. */
    public string $moneyTransferOperatorName = '';
    /** Адрес оператора перевода. */
    public string $moneyTransferOperatorAddress = '';
    /** ИНН оператора перевода. */
    public string $moneyTransferOperatorVatin = '';

    // --- Поставщик (плоский) ---

    /** Наименование поставщика. */
    public string $vendorName = '';
    /** @var string[]|null Телефон(ы) поставщика. */
    public ?array $vendorPhones = null;
    /** ИНН поставщика. */
    public string $vendorVatin = '';

    // --- Покупатель (плоский) ---

    /** Наименование организации или ФИО. */
    public ?string $customerInfo = null;
    /** ИНН покупателя. */
    public ?string $customerVatin = null;
    /** Электронная почта покупателя. */
    public ?string $customerEmail = null;
    /** Телефон покупателя. */
    public ?string $customerPhone = null;
    /** Дата рождения покупателя (DD.MM.YYYY). */
    public ?string $customerDateOfBirth = null;
    /** Числовой код страны гражданства (ОКСМ). */
    public ?string $customerCitizenship = null;
    /** Числовой код вида документа (таблица 116 ФФД). */
    public ?string $customerDocumentTypeCode = null;
    /** Данные документа, удостоверяющего личность. */
    public ?string $customerDocumentData = null;
    /** Адрес покупателя. */
    public ?string $customerAddress = null;

    // --- Оплаты (плоские) ---

    /** Сумма наличной оплаты. */
    public int|float|string|BigDecimal $cash = 0;
    /** Сумма безналичными средствами. */
    public int|float|string|BigDecimal $electronicPayment = 0;
    /** Сумма предоплатой (зачётом аванса). */
    public int|float|string|BigDecimal $advancePayment = 0;
    /** Сумма постоплатой (в кредит). */
    public int|float|string|BigDecimal $credit = 0;
    /** Сумма встречным предоставлением. */
    public int|float|string|BigDecimal $cashProvision = 0;

    // --- Коррекция (плоская) ---

    /** Тип коррекции (enum CorrectionTypes). */
    public CorrectionTypes $correctionType = CorrectionTypes::Самостоятельно;
    /** Описание коррекции. */
    public string $correctionDescription = '';
    /** Дата совершения корректируемого расчёта (строка даты). */
    public string $correctionDate = '';
    /** Номер предписания налогового органа. */
    public string $correctionNumber = '';

    /** Сумма расчёта без НДС (коррекция 1.05). */
    public int|float|string|BigDecimal $correctionSumTaxNone = 0;
    /** Сумма по ставке 0% (коррекция 1.05). */
    public int|float|string|BigDecimal $correctionSumTax0 = 0;
    /** Сумма по ставке 5% (коррекция 1.05). */
    public int|float|string|BigDecimal $correctionSumTax5 = 0;
    /** Сумма по ставке 7% (коррекция 1.05). */
    public int|float|string|BigDecimal $correctionSumTax7 = 0;
    /** Сумма по ставке 10% (коррекция 1.05). */
    public int|float|string|BigDecimal $correctionSumTax10 = 0;
    /** Сумма по ставке 18% (коррекция 1.05). */
    public int|float|string|BigDecimal $correctionSumTax18 = 0;
    /** Сумма по ставке 20% (коррекция 1.05). */
    public int|float|string|BigDecimal $correctionSumTax20 = 0;
    /** Сумма по ставке 22% (коррекция 1.05). */
    public int|float|string|BigDecimal $correctionSumTax22 = 0;
    /** Сумма по расч. ставке 5/105 (коррекция 1.05). */
    public int|float|string|BigDecimal $correctionSumTax105 = 0;
    /** Сумма по расч. ставке 7/107 (коррекция 1.05). */
    public int|float|string|BigDecimal $correctionSumTax107 = 0;
    /** Сумма по расч. ставке 10/110 (коррекция 1.05). */
    public int|float|string|BigDecimal $correctionSumTax110 = 0;
    /** Сумма по расч. ставке 18/118 (коррекция 1.05). */
    public int|float|string|BigDecimal $correctionSumTax118 = 0;
    /** Сумма по расч. ставке 20/120 (коррекция 1.05). */
    public int|float|string|BigDecimal $correctionSumTax120 = 0;
    /** Сумма по расч. ставке 22/122 (коррекция 1.05). */
    public int|float|string|BigDecimal $correctionSumTax122 = 0;

    // --- Документы / смены / период ---

    /** Номер смены (вход для запросов; также заполняется как результат). */
    public int $shiftNumber = 0;

    /** Номер фискального документа (вход/выход). */
    public int $checkNumber = 0;

    /** Начало периода отбора (строка даты YYYY-MM-DD). По умолчанию — 7 дней назад. */
    public string $shiftsFrom = '';

    /** Конец периода отбора (строка даты YYYY-MM-DD). По умолчанию — сегодня. */
    public string $shiftsTo = '';

    /** Задать период отбора для списков отчётов/чеков/операций. */
    public function fromTo(string $from, string $to): void
    {
        $this->shiftsFrom = $from;
        $this->shiftsTo = $to;
    }

    /** Тип отчёта для списка Z-отчётов. */
    public int $reportType = 0;

    // --- Наличные ---

    /** Сумма внесения или выемки. */
    public int|float|string|BigDecimal $cashAmount = 0;

    // --- Слип ---

    /** Текст нефискального документа (с разметкой). */
    public string $textForPrint = '';

    // --- Картинки ---

    /** Выравнивание изображения при загрузке в ККТ (enum PictureAlignment). */
    public PictureAlignment $pictureAlignment = PictureAlignment::Center;

    // --- Маркировка (вход) ---

    /** Код маркировки в Base64. */
    public string $markingCode = '';

    /** Планируемый статус товара (enum MarkingPlannedStatus). */
    public MarkingPlannedStatus $plannedStatus = MarkingPlannedStatus::Sold;

    /** Количество товара. */
    public int|float|string|BigDecimal $markingQuantity = 1;

    /** Мера количества предмета расчёта (enum MeasureOfQuantity). */
    public MeasureOfQuantity $measureOfQuantity = MeasureOfQuantity::Piece;

    /** Числитель дробного количества товара. */
    public int $fractionalQuantityNumerator = 0;

    /** Знаменатель дробного количества товара. */
    public int $fractionalQuantityDenominator = 0;

    /** Не отправлять результат проверки на сервер ОИСМ. */
    public bool $notSendToServer = false;

    /** Ожидать ответ ОИСМ. */
    public bool $waitForResult = false;

    /** Уникальный код запроса КМ. */
    public string $requestKmGuid = '';

    /** Признак подтверждения кода маркировки (enum KmConfirmationType). */
    public KmConfirmationType $confirmationType = KmConfirmationType::Included;

    /**
     * Коды маркировки для проверки.
     *
     * @var string[]
     */
    public array $markingCodes = [];

    // --- Шаблоны ---

    /** Имя шаблона печати или чека. */
    public string $templateName = '';

    /** Тип печатного шаблона (enum PrintTemplateType). */
    public PrintTemplateType $templateType = PrintTemplateType::Advertisement;
}
