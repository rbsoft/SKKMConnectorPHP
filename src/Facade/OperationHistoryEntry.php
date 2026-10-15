<?php

declare(strict_types=1);

namespace Skkm\Connector\Facade;

use Skkm\Connector\Dto\Enums\DocumentPrintState;
use Skkm\Connector\Dto\Operations\OperationHistoryItem;

/**
 * Плоское представление одной записи истории операции/задания.
 * Вложенный документ разворачивается в плоскую обёртку Check.
 */
final class OperationHistoryEntry
{
    /** Время записи. */
    public readonly ?string $time;
    /** Состояние печати документа. */
    public readonly DocumentPrintState $state;
    /** Описание состояния. */
    public readonly string $description;
    /** Дополнительная информация. */
    public readonly string $info;
    /** Документ записи (плоский), если есть. */
    public readonly ?Check $document;

    public function __construct(OperationHistoryItem $source)
    {
        $this->time = $source->time;
        $this->state = $source->state;
        $this->description = $source->description;
        $this->info = $source->info;
        $this->document = $source->document === null ? null : new Check($source->document);
    }
}
