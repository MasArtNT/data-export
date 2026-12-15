<?php

namespace ExportEngine\Exporters;

use ExportEngine\Contracts\ExportDriverInterface;
use ExportEngine\Contracts\ExporterInterface;
use ExportEngine\Contracts\ReadTransportInterface;
use Iterator;

class IteratorExporter implements ExporterInterface, ReadTransportInterface
{
    protected $driver;
    /**
     * @var Iterator
     */
    protected $iterator;
    /**
     * @var callable|null
     */
    protected $formatter;

    public function __construct(
        ExportDriverInterface $driver,
        Iterator $iterator,
        ?callable $formatter = null
    ) {
        $this->driver = $driver;
        $this->iterator = $iterator;
        $this->formatter = $formatter ?: static function ($item) {
            return (array)$item;
        };
    }

    public function setHeader(array $header): self
    {
        $this->driver->setHead($header);
        return $this;
    }

    public function output(string $fileName): void
    {
        $this
            ->prepareExport()
            ->output($fileName);
    }

    public function exportToFile(string $path): void
    {
        $this
            ->prepareExport()
            ->exportToFile($path);
    }

    protected function prepareExport()
    {
        return $this->driver->setSourceData($this);
    }

    public function read(): Iterator
    {
        $this->iterator->rewind();

        $formatter = $this->formatter;

        foreach ($this->iterator as $item) {
            yield $formatter($item);
        }
    }

    public function rewind(): void
    {
        $this->iterator->rewind();
    }
}
