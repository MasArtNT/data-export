<?php

namespace ExportEngine\Factories;

use ExportEngine\Collections\ColumnCollection;
use ExportEngine\Contracts\ColumnsConfigInterface;
use ExportEngine\Drivers\ColumnsConfig\DromColumnsConfig;
use ExportEngine\Drivers\ColumnsConfig\DefaultColumnsConfig;
use ExportEngine\Drivers\ColumnsConfig\YandexMarketColumnsConfig;
use ExportEngine\Exceptions\FormatNotSupported;

class ColumnCollectionFactory
{
    protected static $columnsConfigMap = [
        'default' => DefaultColumnsConfig::class,
        'drom' => DromColumnsConfig::class,
        'yandexmarket' => YandexMarketColumnsConfig::class,
    ];

    public static function buildByConfig(ColumnsConfigInterface $config): ColumnCollection
    {
        $collection = new ColumnCollection();

        foreach ($config::getColumnList() as $columnData) {
            $column = ColumnFactory::createColumnByData($columnData);

            if (!$column) {
                continue;
            }

            $collection->add($column);
        }

        return $collection;
    }

    public static function buildByConfigName(string $name): ColumnCollection
    {
        $columnsConfig = self::getConfigByType($name);

        return self::buildByConfig($columnsConfig);
    }

    protected static function getConfigByType(string $type): ColumnsConfigInterface
    {
        $lowerType = strtolower($type);
        if (isset(self::$columnsConfigMap[$lowerType])) {
            return new self::$columnsConfigMap[$lowerType]();
        }

        throw new FormatNotSupported($type);
    }
}
