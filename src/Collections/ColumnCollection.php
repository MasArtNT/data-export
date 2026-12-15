<?php

namespace ExportEngine\Collections;

use ExportEngine\DTO\Column;
use ExportEngine\Exceptions\ExportException;
use Traversable;

class ColumnCollection implements \IteratorAggregate
{
    protected $entities = [];

    /**
     * @param iterable<Column> $entities
     */
    public function __construct(iterable $entities = [])
    {
        foreach ($entities as $value) {
            $this->add($value);
        }
    }

    public function has($id): bool
    {
        return isset($this->entities[$id]);
    }

    public function get($id): Column
    {
        if ($this->has($id)) {
            return $this->entities[$id];
        }

        throw new ExportException('Object not exist');
    }

    public function add(Column $column)
    {
        $this->entities[$column->getName()] = $column;
    }

    public function getRequiredColumnsName(): array
    {
        $requiredColumns = [];

        /** @var Column $column */
        foreach ($this as $column) {
            if ($column->isRequired()) {
                $requiredColumns[] = $column->getName();
            }
        }

        return $requiredColumns;
    }

    public function getActiveColumnsName(): array
    {
        $activeColumns = [];

        /** @var Column $column */
        foreach ($this as $column) {
            if ($column->isActive()) {
                $activeColumns[] = $column->getName();
            }
        }

        return $activeColumns;
    }

    public function getIterator(): Traversable
    {
        foreach ($this->entities as $k => $v) {
            yield $k => $v;
        }
    }
}
