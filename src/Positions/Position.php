<?php

declare(strict_types=1);

namespace RBSoftSkkm\Positions;

use RBSoftSkkm\Enums\AgentType;
use RBSoftSkkm\Enums\BarcodeType;
use RBSoftSkkm\Enums\LineStyle;
use RBSoftSkkm\Enums\MeasureOfQuantity;
use RBSoftSkkm\Enums\PictureAlignment;
use RBSoftSkkm\Enums\PrintAlignment;
use RBSoftSkkm\Enums\PrintFont;
use RBSoftSkkm\Enums\SignCalculationObject;
use RBSoftSkkm\Enums\SignMethodCalculation;
use RBSoftSkkm\Enums\TaxRate;

/**
 * Строка документа — одна строка таблицы SkkmConnector::$Positions.
 * Вид строки определяется заполненными колонками: FiscalString — товар,
 * PictureValue — картинка, BarcodeValue — штрихкод, lineStyle — линия, иначе текст.
 */
final class Position
{
    /** Признак фискальной строки (товар, услуга). */
    public bool $FiscalString = false;

    /** Наименование товара или услуги. */
    public string $Name = '';

    /** Количество. */
    public float $Quantity = 1;

    /** Цена единицы с учётом скидок и наценок. */
    public float $PriceWithDiscount = 0;

    /** Сумма позиции с учётом скидок и наценок. */
    public float $SumWithDiscount = 0;

    /** Ставка НДС. */
    public TaxRate $Tax = TaxRate::None;

    /** Признак предмета расчёта. */
    public ?SignCalculationObject $SignCalculationObject = null;

    /** Признак способа расчёта. */
    public ?SignMethodCalculation $SignMethodCalculation = null;

    /** Мера количества предмета расчёта. Не задана — штука (0). */
    public ?MeasureOfQuantity $MeasureOfQuantity = null;

    /** Единица измерения. Не задана — «шт». */
    public ?string $MeasurementUnit = null;

    /** Дополнительный реквизит предмета расчёта. */
    public ?string $AdditionalAttribute = null;

    /** Код маркировки как есть: уходит в GoodCodeData.Barcode. */
    public ?string $Cis = null;

    /** Код маркировки в Base64: уходит в GoodCodeData.MarkingCode. */
    public ?string $Cis_Base64 = null;

    /** Товарная группа. */
    public ?string $CommodityGroup = null;

    /** Код страны происхождения. */
    public ?string $CountryOfOrigin = null;

    /** Номер таможенной декларации. */
    public ?string $CustomsDeclaration = null;

    /** Отдел. */
    public int $Department = 0;

    /** Сумма скидки. */
    public float $DiscountSum = 0;

    /** Сумма акциза. */
    public ?float $ExciseAmount = null;

    /** Знаменатель дробного количества. */
    public int $FractionalQuantityDenominator = 0;

    /** Числитель дробного количества. */
    public int $FractionalQuantityNumerator = 0;

    /** GTIN. */
    public ?string $GTIN = null;

    /** Серийный номер. */
    public ?string $SerialNumber = null;

    /** Тип марки. */
    public ?string $StampType = null;

    /** Значение отраслевого реквизита позиции. */
    public ?string $IndustryAttributeAttributeValue = null;

    /** Дата документа отраслевого реквизита позиции. */
    public ?string $IndustryAttributeDocumentDate = null;

    /** Номер документа отраслевого реквизита позиции. */
    public ?string $IndustryAttributeDocumentNumber = null;

    /** Идентификатор ФОИВ отраслевого реквизита позиции. */
    public ?string $IndustryAttributeIdentifierFoiv = null;

    /** Признак агента по предмету расчёта. */
    public ?AgentType $SignSubjectCalculationAgent = null;

    /** Операция платёжного агента в позиции. */
    public ?string $PayingAgentOperation = null;

    /** @var list<string>|null Телефоны платёжного агента. */
    public ?array $PayingAgentPhone = null;

    /** @var list<string>|null Телефоны оператора по приёму платежей. */
    public ?array $ReceivePaymentsOperatorPhone = null;

    /** Адрес оператора перевода. */
    public ?string $MoneyTransferOperatorAddress = null;

    /** Наименование оператора перевода. */
    public ?string $MoneyTransferOperatorName = null;

    /** @var list<string>|null Телефоны оператора перевода. */
    public ?array $MoneyTransferOperatorPhone = null;

    /** ИНН оператора перевода. */
    public ?string $MoneyTransferOperatorVATIN = null;

    /** Наименование поставщика. */
    public ?string $VendorDataName = null;

    /** @var list<string>|null Телефоны поставщика. */
    public ?array $VendorDataPhones = null;

    /** ИНН поставщика. */
    public ?string $VendorDataVatin = null;

    /** Сумма НДС позиции. */
    public float $TaxSum = 0;

    /** Текст, который печатается отдельной строкой после фискальной. */
    public ?string $Text = null;

    /** Шрифт текстовой строки. */
    public ?PrintFont $Font = null;

    /** Выравнивание текстовой строки. */
    public ?PrintAlignment $Alignment = null;

    /** Шрифт текста после фискальной строки. */
    public ?PrintFont $TextFont = null;

    /** Выравнивание текста после фискальной строки. */
    public ?PrintAlignment $TextAlignment = null;

    /** Стиль разделительной линии. */
    public ?LineStyle $lineStyle = null;

    /** Тип штрихкода. */
    public BarcodeType $BarcodeType = BarcodeType::QR;

    /**
     * Значение штрихкода текстом или в Base64.
     * Base64 коннектор определяет сам и отправляет в ValueBase64.
     */
    public ?string $BarcodeValue = null;

    /** Выравнивание штрихкода. */
    public PrintAlignment $BarcodeAlignment = PrintAlignment::Center;

    /** Картинка в Base64 (BMP или PNG). */
    public ?string $PictureValue = null;

    /** Выравнивание картинки. */
    public PictureAlignment $PictureAlignment = PictureAlignment::Center;

    /**
     * Замена инициализатора C# <code>new Position { Name = "Кофе" }</code>:
     * <code>new Position(Name: "Кофе")</code>.
     */
    public function __construct(mixed ...$properties)
    {
        foreach ($properties as $name => $value) {
            if (!is_string($name) || !property_exists($this, $name)) {
                throw new \InvalidArgumentException(sprintf('У Position нет свойства %s.', (string) $name));
            }
            $this->{$name} = $value;
        }
    }
}
