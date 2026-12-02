<?php

declare(strict_types=1);

namespace RBSoftSkkm\Results;

/**
 * Строка таблицы SkkmConnector::$ReportValues — одно поле ответа сервера.
 */
final class ReportValue
{
    public function __construct(
        /**
         * Ключ поля в JSON ответа. Индекс массива в квадратных скобках, части через пробел:
         * DocId, Backlog DocumentsCounter, [0] ShiftNumber, [0] CheckItems [0] Name.
         */
        public readonly string $Key = '',
        /** Значение: True/False, число как в ответе, известное перечисление — именем элемента. */
        public readonly string $Value = '',
        /** Описание поля: у известных полей (DocId, ShiftNumber, Sum…), иначе пустое. */
        public readonly string $Description = '',
    ) {
    }
}
