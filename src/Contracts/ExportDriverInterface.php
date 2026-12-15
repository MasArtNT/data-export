<?php

namespace ExportEngine\Contracts;

interface ExportDriverInterface
{
    public function setHead(array $head);

    public function output(string $fileName): void;

    public function exportToFile(string $path): void;

    public function prepareValue(string $value): string;

    public function setSourceData(ReadTransportInterface $transport);

    public function getExtension(): string;
}
