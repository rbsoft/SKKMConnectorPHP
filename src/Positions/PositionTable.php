<?php

declare(strict_types=1);

namespace RBSoftSkkm\Positions;

use ArrayAccess;
use ArrayIterator;
use Countable;
use IteratorAggregate;
use OutOfRangeException;
use Traversable;

/**
 * Таблица строк документа (SkkmConnector::$Positions) — аналог PositionTable : List&lt;Position&gt;.
 *
 * Картинку, штрихкод и линию добавляют AddPicture, AddBarcode и AddSeparatorLine.
 *
 * @property-read int $Count Количество строк.
 * @implements ArrayAccess<int,Position>
 * @implements IteratorAggregate<int,Position>
 */
final class PositionTable implements ArrayAccess, Countable, IteratorAggregate
{
    /** @var list<Position> */
    private array $rows = [];

    /**
     * Добавляет пустую строку и возвращает её — так добавляются штрихкод, картинка и разделительная линия.
     * Можно передать готовую строку: <code>$kkm->Positions->Add(new Position(Text: "..."))</code>.
     */
    public function Add(?Position $row = null): Position
    {
        $row ??= new Position();
        $this->rows[] = $row;

        return $row;
    }

    public function Clear(): void
    {
        $this->rows = [];
    }

    public function Remove(Position $row): bool
    {
        $index = array_search($row, $this->rows, true);
        if ($index === false) {
            return false;
        }
        $this->RemoveAt($index);

        return true;
    }

    public function RemoveAt(int $index): void
    {
        if (!isset($this->rows[$index])) {
            throw new OutOfRangeException("Нет строки с индексом {$index}.");
        }
        array_splice($this->rows, $index, 1);
    }

    /** @return list<Position> */
    public function ToArray(): array
    {
        return $this->rows;
    }

    public function __get(string $name): int
    {
        if ($name === 'Count') {
            return count($this->rows);
        }
        throw new OutOfRangeException("Неизвестное свойство {$name}.");
    }

    public function count(): int
    {
        return count($this->rows);
    }

    public function getIterator(): Traversable
    {
        return new ArrayIterator($this->rows);
    }

    public function offsetExists(mixed $offset): bool
    {
        return isset($this->rows[$offset]);
    }

    public function offsetGet(mixed $offset): Position
    {
        return $this->rows[$offset] ?? throw new OutOfRangeException("Нет строки с индексом {$offset}.");
    }

    public function offsetSet(mixed $offset, mixed $value): void
    {
        if (!$value instanceof Position) {
            throw new \InvalidArgumentException('В таблицу строк можно добавить только Position.');
        }
        if ($offset === null) {
            $this->rows[] = $value;

            return;
        }
        if (!is_int($offset) || !isset($this->rows[$offset])) {
            throw new OutOfRangeException('Нет строки с таким индексом.');
        }
        $this->rows[$offset] = $value;
    }

    public function offsetUnset(mixed $offset): void
    {
        if (is_int($offset) && isset($this->rows[$offset])) {
            $this->RemoveAt($offset);
        }
    }
}
