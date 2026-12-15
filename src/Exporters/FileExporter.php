<?php

namespace ExportEngine\Exporters;

use ExportEngine\Contracts\ExportDriverInterface;
use ExportEngine\Contracts\ExporterInterface;
use ExportEngine\Contracts\ReadTransportInterface;
use ExportEngine\Service\Serialize\DataTransformer;
use Iterator;

class FileExporter implements ExporterInterface, ReadTransportInterface
{
    protected $driver;
    protected $tmpFile;
    /** @var resource  */
    protected $handler;

    public function __construct(ExportDriverInterface $driver)
    {
        $this->driver = $driver;
        $this->tmpFile = tempnam(sys_get_temp_dir(), 'data-export-');
        $this->handler = fopen($this->tmpFile, 'wb+');
    }

    public function __destruct()
    {
        $this->close();
        @unlink($this->tmpFile);
    }

    public function setHeader(array $header): self
    {
        $this->driver->setHead($header);
        return $this;
    }

    public function addRow(array $row): self
    {
        fwrite($this->handler, DataTransformer::pack($row) . PHP_EOL);
        return $this;
    }

    public function setData(array $data): self
    {
        foreach ($data as $row) {
            $this->addRow($row);
        }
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
        $this->rewind();

        while (false !== ($buffer = fgets($this->handler))) {
            yield DataTransformer::unpack($buffer);
        }
    }

    public function rewind(): void
    {
        fseek($this->handler, 0);
    }

    protected function close(): void
    {
        if (is_resource($this->handler)) {
            fclose($this->handler);
        }
    }
}
