<?php

namespace ExportEngine\Drivers;

final class SourceData
{
    protected $source;

    public function __construct($source)
    {
        $this->source = $source;
    }

    public function __destruct()
    {
        fclose($this->source);
    }

    public function clearPointer(): void
    {
        rewind($this->source);
    }

    public function walk(): ?array
    {
        $line = fgets($this->source, 5000);
        return !$line ? null : unserialize(base64_decode($line));
    }

    public function addData(array $rows): void
    {
        foreach ($rows as $row) {
            fwrite($this->source, base64_encode(serialize($row)) . PHP_EOL);
        }
        fflush($this->source);
    }

    public function getSourcePath(): string
    {
        return stream_get_meta_data($this->source)['uri'];
    }
}
