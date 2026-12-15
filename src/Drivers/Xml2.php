<?php

namespace ExportEngine\Drivers;

class Xml2 extends Xml
{
    protected static $mapData = [
        'prd_name' => 'manufacturer',
        'comment' => 'name',
        'code' => 'oem_number'
    ];

    protected static $mapCache = [];

    protected function getFirstLine(): string
    {
        $res = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
        $res .= '<offers>' . PHP_EOL;
        return $res;
    }

    protected function getLastLine(): string
    {
        return '</offers>';
    }

    protected function prepareRow(array $row): string
    {
        $head = $this->getStructureData($row);

        $res = '<offer>' . PHP_EOL;
        foreach ($row as $item) {
            $name = current($head);
            if (!$name) {
                continue;
            }
            $res .= '<' . $name . '>' . $this->prepareValue((string)$item) . '</' . $name . '>' . PHP_EOL;
            next($head);
        }

        return $res . '</offer>' . PHP_EOL;
    }

    protected function getStructureData(array $row): array
    {
        if (count(self::$mapCache)) {
            return self::$mapCache;
        }

        $map = array_keys($row);

        foreach (self::$mapData as $k => $v) {
            $key = array_search($k, $map);
            if ($key !== false) {
                $map[$key] = $v;
            }
        }

        self::$mapCache = $map;

        return self::$mapCache;
    }
}
