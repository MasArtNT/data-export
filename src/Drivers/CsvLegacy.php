<?php

namespace ExportEngine\Drivers;

use ExportEngine\Contracts\ExportDriverInterface;
use ExportEngine\Exceptions\ExportException;

class CsvLegacy extends AbstractDriver implements ExportDriverInterface
{
    protected const CHARSET_WINDOWS_1251 = 'windows-1251';
    protected const CHARSET_UTF_8 = 'utf-8';
    protected const BOM_MARK = "\xEF\xBB\xBF";

    protected $data;
    protected $separator = ';';
    protected $enclosure = '"';
    protected $escape = '\\';
    protected $linebreak = PHP_EOL;
    protected $charSet = self::CHARSET_UTF_8;
    protected $useBOM = true;
    protected $head;
    protected $fp;
    protected $ext = 'csv';
    protected $asFormulas = false;
    protected $strongEnclosure = false;

    public function setStrongEnclosure(bool $strongEnclosure): self
    {
        $this->strongEnclosure = $strongEnclosure;
        return $this;
    }

    public function prepareValue(string $value): string
    {
        if ($this->charSet === self::CHARSET_WINDOWS_1251) {
            $value = iconv(self::CHARSET_UTF_8, $this->charSet . '//TRANSLIT//IGNORE', $value);
        }

        if ($this->asFormulas === true) {
            $value = str_replace($this->separator, '', $value);
        }

        if ($this->strongEnclosure === true) {
            $value = str_replace($this->enclosure, $this->enclosure . $this->enclosure, $value);
        }

        return trim($value);
    }

    public function setAsFormulas(bool $val): self
    {
        $this->asFormulas = $val;
        $this->strongEnclosure = true;
        return $this;
    }

    public function setHead(array $head)
    {
        $this->head = $head;
        return $this;
    }

    public function setCharSet(string $charSet): self
    {
        $this->charSet = $charSet;
        return $this;
    }

    public function setUseBOM(bool $useBOM): void
    {
        $this->useBOM = $useBOM;
    }

    public function getExtendsion(): string
    {
        return $this->ext;
    }

    public function setSeparator(string $separator): self
    {
        $this->separator = $separator;
        return $this;
    }

    public function setEnclosure(string $enclosure): self
    {
        $this->enclosure = $enclosure;
        return $this;
    }

    public function setEscape(string $escape): self
    {
        $this->escape = $escape;
        return $this;
    }

    public function setLinebreak(string $linebreak): self
    {
        $this->linebreak = $linebreak;
        return $this;
    }

    public function output(string $fileName): void
    {
        $filename = $this->normalizeFilename($fileName);

        if (PHP_SAPI !== 'cli' || !headers_sent()) {
            header('Content-Transfer-Encoding: binary');
            header("Content-Disposition: attachment; filename=\"$filename\"");
            header('Content-Type: text/csv; charset=' . $this->charSet);
        }

        $this->outputOnlyData();
    }

    protected function outputOnlyData(): void
    {
        echo $this->getFirstLine();

        foreach ($this->readTransport->read() as $row) {
            echo $this->pepareRow($row);
        }

        echo $this->getLastLine();
    }

    protected function getFirstLine(): string
    {
        if (count($this->head)) {
            return $this->makeCsv($this->head);
        }

        return '';
    }

    protected function pepareRow(array $row): string
    {
        return $this->makeCsv($row);
    }

    protected function makeCsv(array $rows): string
    {
        $csv = '';

        array_walk($rows, function (&$value) {
            $value = trim($value);
        });
        $form = $this->asFormulas === true ? '=' : '';

        foreach ($rows as $row) {
            $value = $this->prepareValue((string)$row);
            $enc = $this->enclosure;
            if (
                $this->strongEnclosure === false && strpos($value, ' ') === false &&
                strpos($value, $this->separator) === false
            ) {
                $enc = '';
            }
            $csv .= $form . $enc . $value . $enc . $this->separator;
        }

        return rtrim($csv, $this->separator) . $this->linebreak;
    }

    protected function getLastLine(): string
    {
        return '';
    }

    /**
     * @param string $path
     * @throws ExportException
     */
    public function exportToFile(string $path): void
    {
        parent::exportToFile($path);

        if (!$outputHandle = fopen($path, 'w+')) {
            throw new ExportException('Unable to open file to write!');
        }

        if ($this->isUseBOM()) {
            fwrite($outputHandle, self::BOM_MARK);
        }

        fwrite($outputHandle, $this->getFirstLine());

        //$this->readTransport->clearPointer();

        foreach ($this->readTransport->read() as $row) {
            fwrite($outputHandle, $this->pepareRow($row));
        }

        fwrite($outputHandle, $this->getLastLine());
        fflush($outputHandle);
        fclose($outputHandle);
    }

    public function setData(array $data): self
    {
        $this->data = $data;
        return $this;
    }

    protected function isUseBOM(): bool
    {
        return $this->charSet === self::CHARSET_UTF_8 && $this->useBOM;
    }
}
