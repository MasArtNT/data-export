<?php

namespace ExportEngine\Drivers;

use ExportEngine\Contracts\ExportDriverInterface;
use ExportEngine\Exceptions\ExportException;

class Xml extends AbstractDriver implements ExportDriverInterface
{
    protected $ext = 'xml';

    public function output(string $fileName): void
    {
        $fileName = $this->normalizeFilename($fileName);

        if (PHP_SAPI !== 'cli' || !headers_sent()) {
            header('Content-type: application/xml');
            header('Content-Disposition: attachment; filename="' . $fileName . '"');
        }

        $this->outputOnlyData();
    }

    protected function outputOnlyData(): void
    {
        echo $this->getFirstLine();

        foreach ($this->readTransport->read() as $row) {
            echo $this->prepareRow($row);
        }

        echo $this->getLastLine();
    }

    /**
     * @param string $path
     * @throws ExportException
     */
    public function exportToFile(string $path): void
    {
        parent::exportToFile($path);

        if (!$outputHandle = fopen($path, 'wb+')) {
            throw new ExportException('Unable to open file to write!');
        }

        fwrite($outputHandle, $this->getFirstLine());

        foreach ($this->readTransport->read() as $row) {
            fwrite($outputHandle, $this->prepareRow($row));
        }

        fwrite($outputHandle, $this->getLastLine());

        fflush($outputHandle);

        fclose($outputHandle);
    }

    protected function prepareRow(array $row): string
    {
        $res = '<row>' . PHP_EOL;
        foreach ($row as $item) {
            $res .= '<cell>' . $this->prepareValue((string)$item) . '</cell>' . PHP_EOL;
        }
        return $res . '</row>' . PHP_EOL;
    }

    protected function getFirstLine(): string
    {
        $res = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
        $res .= '<rows>' . PHP_EOL;
        return $res;
    }

    protected function getLastLine(): string
    {
        return '</rows>';
    }

    public function prepareValue(string $value): string
    {
        return htmlspecialchars(parent::prepareValue($value), ENT_XML1, 'UTF-8');
    }
}
