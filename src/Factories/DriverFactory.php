<?php

namespace ExportEngine\Factories;

use ExportEngine\Collections\ColumnCollection;
use ExportEngine\Contracts\ExportDriverInterface;
use ExportEngine\Exceptions;
use ExportEngine\Exceptions\FormatNotSupported;

/**
 * @method static buildCsvLegacy()
 * @method static buildTxtLegacy()
 * @method static buildCsv()
 * @method static buildTxt()
 * @method static buildXml()
 * @method static buildXml2()
 * @method static buildXlsx()
 * @method static buildXls()
 * @method static buildHtml()
 * @method static buildYandexMarket()
 * @method static buildDrom()
 */
class DriverFactory
{
    /**
     * Создание объекта по типу
     * @param string $type
     * @param bool $csvLegacy
     * @return ExportDriverInterface
     * @throws Exceptions\FormatNotSupported
     */
    public static function buildByType(
        string $type,
        bool $csvLegacy = true,
        ?ColumnCollection $columnCollection = null
    ): ExportDriverInterface {
        $type = ucfirst($type);

        if ($csvLegacy && in_array($type, ['Csv', 'Txt'])) {
            $type .= 'Legacy';
        }

        $className = '\\ExportEngine\\Drivers\\' . $type;

        if (!class_exists($className)) {
            throw new FormatNotSupported($type);
        }

        return new $className($columnCollection);
    }

    /**
     * @throws FormatNotSupported
     */
    public static function __callStatic(string $name, array $arguments)
    {
        $name = str_replace('build', '', $name);
        $name = ucfirst($name);

        return self::buildByType($name, ...$arguments);
    }
}
