<?php

namespace ExportEngine\Drivers\ColumnsConfig;

use ExportEngine\Contracts\ColumnsConfigInterface;

class YandexMarketColumnsConfig implements ColumnsConfigInterface
{
    public const COLUMN_NAME = 'name';
    public const COLUMN_CATEGORY_LINE = 'categoryLine';
    public const COLUMN_SKU = 'sku';
    public const COLUMN_BRAND = 'brand';
    public const COLUMN_BARCODES = 'barcodes';
    public const COLUMN_DESCRIPTION = 'description';
    public const COLUMN_DIMENSIONS = 'dimensions';
    public const COLUMN_WEIGHT = 'weight';
    public const COLUMN_PRICE = 'price';
    public const COLUMN_IMAGE_LIST = 'image';
    public const COLUMN_ARTICLE = 'article';
    public const COLUMN_REMAINS = 'remains';
    public const COLUMN_VOLUME = 'volume';
    public const COLUMN_VOLUME_LIQUID = 'volumeLiquid';
    public const COLUMN_URL = 'url';

    public static function getColumnList(): array
    {
        return [
            [
                'name' => self::COLUMN_SKU,
                'title' => 'SKU',
                'active' => true,
                'required' => true,
            ],
            [
                'name' => self::COLUMN_CATEGORY_LINE,
                'title' => 'Товарная категория',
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
                'name' => self::COLUMN_IMAGE_LIST,
                'title' => 'Изображение',
                'active' => true,
                'required' => true,
            ],
            [
                'name' => self::COLUMN_BARCODES,
                'title' => 'Штрихкод',
                'active' => true,
                'required' => true,
            ],
            [
                'name' => self::COLUMN_DIMENSIONS,
                'title' => 'Габариты',
                'active' => true,
                'required' => true,
            ],
            [
                'name' => self::COLUMN_WEIGHT,
                'title' => 'Вес',
                'active' => true,
                'required' => true,
            ],
            [
                'name' => self::COLUMN_REMAINS,
                'title' => 'Наличие',
                'active' => false,
            ],
            [
                'name' => self::COLUMN_VOLUME,
                'title' => 'Объем, м3',
                'active' => false,
                'unit' => 'м3'
            ],
            [
                'name' => self::COLUMN_VOLUME_LIQUID,
                'title' => 'Объем, л',
                'active' => false,
                'unit' => 'л'
            ],
            [
                'name' => self::COLUMN_URL,
                'title' => 'Ссылка на карточку товара',
                'active' => false,
            ],
        ];
    }
}
