<?php

declare(strict_types=1);

namespace Skkm\Connector\Dto\Positions;

/**
 * Базовый тип позиции чека. Добавляйте строки через addPosition/addText/addBarcode/…:
 *
 * - FiscalLine — Фискальная (товар/услуга)
 * - TextLine — Текстовая
 * - BarcodeLine — Штрихкод
 * - PictureLine — Изображение
 * - SeparatorLine — Разделительная линия
 */
abstract class Position
{
    /** @return array<string,mixed> */
    abstract public function toApiPosition(): array;
}
