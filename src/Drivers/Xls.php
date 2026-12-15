<?php

namespace ExportEngine\Drivers;

use ExportEngine\Contracts\ExportDriverInterface;
use Spreadsheet_Excel_Writer;

class Xls extends AbstractDriver implements ExportDriverInterface
{
    use FileNameTrait;

    protected static $isMBFunctions;
    protected static $oldInternalEncoding;

    protected $ext = 'xls';

    public function __construct()
    {
        if (static::$isMBFunctions === null) {
            static::$isMBFunctions = (bool)@ini_get('mbstring.func_overload');
            static::$oldInternalEncoding = mb_internal_encoding();
        }
    }

    public function output(string $fileName): void
    {
        if (static::$isMBFunctions) {
            mb_internal_encoding('8bit');
        }

        $writer = new Spreadsheet_Excel_Writer();
        $writer->setVersion(8);
        $fileName = $this->normalizeFilename($fileName);

        $writer->send($this->createScheetName($fileName));
        $sheet = $writer->addWorksheet($this->createScheetName($fileName));
        $sheet->setInputEncoding('UTF-8');

        $this->outputOnlyData($sheet);

        $writer->close();

        if (static::$isMBFunctions) {
            mb_internal_encoding(static::$oldInternalEncoding);
        }
    }

    public function exportToFile(string $path): void
    {
        parent::exportToFile($path);

        if (static::$isMBFunctions) {
            mb_internal_encoding('8bit');
        }

        $writer = new Spreadsheet_Excel_Writer($path);
        $writer->setVersion(8);

        $sheet = $writer->addWorksheet($this->createScheetName($path));
        $sheet->setInputEncoding('UTF-8');

        $this->outputOnlyData($sheet);

        $writer->close();

        if (static::$isMBFunctions) {
            mb_internal_encoding(static::$oldInternalEncoding);
        }
    }

    protected function outputOnlyData($sheet): void
    {
        $row = $col = 0;

        if (count($this->head)) {
            $sheet->writeRow($row, $col, $this->head);
        }

        $row = 1;
        foreach ($this->readTransport->read() as $data) {
            $col = 0;
            foreach ($data as $value) {
                $sheet->writeString($row, $col, $this->prepareValue((string)$value));
                $col++;
            }
            $row++;
        }
    }
}
