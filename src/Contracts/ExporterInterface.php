<?php

namespace ExportEngine\Contracts;

interface ExporterInterface
{
    public function setHeader(array $header);

    public function output(string $fileName): void;

    public function exportToFile(string $path): void;
}
