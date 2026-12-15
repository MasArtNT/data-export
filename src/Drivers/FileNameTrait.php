<?php

namespace ExportEngine\Drivers;

trait FileNameTrait
{
    /**
     * it should not exceed 31 characters
     *
     * @param string $path
     * @return string
     */
    protected function createScheetName(string $path): string
    {
        return substr(
            preg_replace('~.*\/(.*?)\..*$~', '$1', $path),
            0,
            30
        );
    }
}
