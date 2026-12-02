<?php

declare(strict_types=1);

namespace RBSoftSkkm\Results;

/**
 * Результат проверки одного кода маркировки (CodeMarkInfo и элемент codes).
 */
final class CodeMarkInfo
{
    /** Полный КИ/КиЗ. */
    public string $Cis = '';
    /** PNG DataMatrix в Base64. */
    public string $DataMatrix = '';
    /** Структура КИ/КиЗ валидна. */
    public bool $Valid = false;
    /** КИ/КиЗ без криптоподписи. */
    public string $PrintView = '';
    /** @var list<int> Товарные группы. */
    public array $GroupIds = [];
    /** Криптопроверка пройдена. */
    public bool $Verified = false;
    /** Статус «В обороте». */
    public bool $Realizable = false;
    /** КМ нанесён на упаковку. */
    public bool $Utilised = false;
    /** КМ найден. */
    public bool $Found = false;
    /** Срок годности. */
    public string $ExpireDate = '';
    /** Вариативные сроки годности. */
    public string $VariableExpirations = '';
    /** Дата производства. */
    public string $ProductionDate = '';
    /** Вес, г. */
    public ?int $ProductWeight = null;
    /** Ветеринарный документ. */
    public string $PrVetDocument = '';
    /** КМ принадлежит ИНН из запроса. */
    public ?bool $IsOwner = null;
    /** Код ошибки проверки КМ. 0 — ошибки нет. */
    public ?int $ErrorCode = null;
    /** Сервисный код элемента. */
    public string $ServiceCode = '';
    /** Текст ошибки. */
    public string $Message = '';
    /** Прослеживаемость в товарной группе включена. */
    public bool $IsTracking = false;
    /** Товар продан. */
    public bool $Sold = false;
    /** GTIN. */
    public string $Gtin = '';
    /** Тип упаковки. */
    public string $PackageType = '';
    /** КИ агрегата. */
    public string $Parent = '';
    /** ИНН производителя. */
    public string $ProducerInn = '';
    /** Максимальная розничная цена, коп. */
    public ?int $Mrp = null;
    /** Серая зона. */
    public bool $GrayZone = false;
    /** Единая минимальная цена, коп. */
    public ?int $Smp = null;
    /** КМ заблокирован. */
    public bool $IsBlocked = false;
    /** Некорректный GTIN. */
    public bool $IsGreyGtin = false;
    /** @var list<string> Органы, установившие блокировку. */
    public array $Ogvs = [];
    /** Количество единиц, объём или вес во вложении. */
    public ?int $InnerUnitCount = null;
    /** Продано или возвращено. */
    public ?int $SoldUnitCount = null;
    /** Номер серии. */
    public string $ProductionSerialNumber = '';
    /** Номер партии. */
    public string $ProductionBatchNumber = '';
    /** Заводской номер. */
    public string $FactorySerialNumber = '';
    /** Ёмкость групповой упаковки. */
    public ?int $PackageQuantity = null;
    /** Выбытие, допускающее продажу. */
    public ?int $EliminationState = null;
}
