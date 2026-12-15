<?php

namespace ExportEngine\Exceptions;

use Exception;

class FormatNotSupported extends Exception
{
    protected $format;

    public function __construct(string $format)
    {
        parent::__construct(sprintf("format %s not supported", $format));
        $this->format = $format;
    }

    public function getFormat(): string
    {
        return $this->format;
    }
}
