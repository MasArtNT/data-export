<?php

namespace ExportEngine\Drivers;

class Html extends Xml
{
    protected $ext = 'html';

    public function output(string $fileName): void
    {
        $fileName = $this->normalizeFilename($fileName);
        if (PHP_SAPI !== 'cli' || !headers_sent()) {
            header('Content-type: text/html');
            header('Content-Disposition: attachment; filename="' . $fileName . '"');
        }

        $this->outputOnlyData();
    }

    protected function getFirstLine(): string
    {
        $res = '<table class="table-csv-data">' . PHP_EOL;
        $res .= '<tbody>' . PHP_EOL;
        $res .= $this->prepareRow($this->head);
        return $res;
    }

    protected function getLastLine(): string
    {
        return '</tbody>' . PHP_EOL . '</table>';
    }

    protected function prepareRow(array $row): string
    {
        $res = '<tr>' . PHP_EOL;
        foreach ($row as $item) {
            $res .= '<td>' . $this->prepareValue((string)$item) . '</td>' . PHP_EOL;
        }
        return $res . '</tr>' . PHP_EOL;
    }
}
