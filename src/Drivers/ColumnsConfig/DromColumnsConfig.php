<?php

namespace ExportEngine\Drivers\ColumnsConfig;

use ExportEngine\Contracts\ColumnsConfigInterface;

class DromColumnsConfig implements ColumnsConfigInterface
{
    public const COLUMN_BRAND = 'brand';
    public const COLUMN_ARTICLE = 'article';
    public const COLUMN_REMAINS = 'remains';
    public const COLUMN_PRICE = 'price';
    public const COLUMN_DELIVERY_TIME = 'deliveryTime';
    public const COLUMN_IMAGE_LIST = 'image';
    public const COLUMN_NAME = 'name';
    public const COLUMN_DESCRIPTION = 'description';
    public const COLUMN_CATEGORY_LINE = 'categoryLine';
    public const COLUMN_PROVIDER_NAME = 'providerName';
    public const COLUMN_DIMENSIONS = 'dimensions';
    public const COLUMN_WEIGHT = 'weight';
    public const COLUMN_BARCODES = 'barcodes';
    public const COLUMN_VOLUME = 'volume';
    public const COLUMN_VOLUME_LIQUID = 'volumeLiquid';

    public static function getColumnList(): array
    {
        return [
            [
                'name' => self::COLUMN_ARTICLE,
                'title' => 'Артикул',
                'active' => true,
                'required' => true,
            ],
            [
                'name' => self::COLUMN_BRAND,
                'title' => 'Производитель',
                'active' => true,
                'required' => true,
            ],
            [
                'name' => self::COLUMN_NAME,
                'title' => 'Наименование',
                'active' => true,
                'required' => true,
            ],
            [
                'name' => self::COLUMN_DESCRIPTION,
                'title' => 'Описание',
                'active' => true,
                'required' => true,
            ],
            [
                'name' => self::COLUMN_PRICE,
                'title' => 'Цена',
                'active' => true,
                'required' => true,
            ],
            [
                'name' => self::COLUMN_REMAINS,
                'title' => 'Наличие',
                'active' => true,
                'required' => true,
            ],
            [
                'name' => self::COLUMN_DELIVERY_TIME,
                'title' => 'Срок',
                'active' => true,
                'required' => true,
            ],
            [
                'name' => self::COLUMN_IMAGE_LIST,
                'title' => 'Изображение',
                'active' => false,
            ],
            [
                'name' => self::COLUMN_CATEGORY_LINE,
                'title' => 'Товарная категория',
                'active' => false,
            ],
            [
                'name' => self::COLUMN_PROVIDER_NAME,
                'title' => 'Поставщик',
                'active' => false,
            ],
            [
                'name' => self::COLUMN_DIMENSIONS,
                'title' => 'Габариты',
                'active' => false,
            ],
            [
                'name' => self::COLUMN_WEIGHT,
                'title' => 'Вес',
                'active' => false,
            ],
            [
                'name' => self::COLUMN_BARCODES,
                'title' => 'Штрихкоды',
                'active' => false,
            ],
            [
                'name' => self::COLUMN_VOLUME,
                'title' => 'Объем, м3',
                'unit' => 'м3',
                'active' => false,
            ],
            [
                'name' => self::COLUMN_VOLUME_LIQUID,
                'title' => 'Объем, л',
                'unit' => 'л',
                'active' => false,
            ],
        ];
    }
}
