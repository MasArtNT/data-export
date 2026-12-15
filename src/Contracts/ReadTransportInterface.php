<?php

namespace ExportEngine\Contracts;

use Iterator;

interface ReadTransportInterface
{
    public function read(): Iterator;

    public function rewind(): void;
}
