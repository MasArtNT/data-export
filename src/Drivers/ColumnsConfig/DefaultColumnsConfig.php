<?php

namespace ExportEngine\Drivers\ColumnsConfig;

use ExportEngine\Contracts\ColumnsConfigInterface;

class DefaultColumnsConfig implements ColumnsConfigInterface
{
    public const COLUMN_BRAND = 'brand';
    public const COLUMN_ARTICLE = 'article';
    public const COLUMN_COMMENT = 'comment';
    public const COLUMN_REMAINS = 'remains';
    public const COLUMN_PRICE = 'price';
    public const COLUMN_DELIVERY_TIME = 'deliveryTime';
    public const COLUMN_MINIMUM_QUANTITY = 'minimumQuantity';
    public const COLUMN_DESTINATION = 'destination';
    public const COLUMN_MANAGER_COMMENT = 'managerComment';
    public const COLUMN_IMAGE = 'image';
    public const COLUMN_TNVED = 'tnved';
    public const COLUMN_OKPD2 = 'okpd2';
    public const COLUMN_GTIN = 'gtin';

    public static function getColumnList(): array
    {
        return [
            [
                'name' => self::COLUMN_BRAND,
                'title' => 'Производитель',
                'active' => true,
                'required' => true,
            ],
            [
                'name' => self::COLUMN_ARTICLE,
                'title' => 'Код',
                'active' => true,
                'required' => true,
            ],
            [
                'name' => self::COLUMN_COMMENT,
                'title' => 'Наименование',
                'active' => true,
                'required' => true,
            ],
            [
                'name' => self::COLUMN_REMAINS,
                'title' => 'Наличие',
                'active' => true,
            ],
            [
                'name' => self::COLUMN_PRICE,
                'title' => 'Цена',
                'active' => true,
            ],
            [
                'name' => self::COLUMN_DELIVERY_TIME,
                'title' => 'Срок',
                'active' => true,
            ],
            [
                'name' => self::COLUMN_MINIMUM_QUANTITY,
                'title' => 'Партия',
                'active' => true,
            ],
            [
                'name' => self::COLUMN_DESTINATION,
                'title' => 'Направление',
                'active' => true,
            ],
            [
                'name' => self::COLUMN_MANAGER_COMMENT,
                'title' => 'Комментарий менеджера',
                'active' => false,
            ],
            [
                'name' => self::COLUMN_IMAGE,
                'title' => 'Изображение',
                'active' => false,
            ],
            [
                'name' => self::COLUMN_TNVED,
                'title' => 'ТН ВЭД',
                'active' => false,
            ],
            [
                'name' => self::COLUMN_OKPD2,
                'title' => 'ОКПД 2',
                'active' => false,
            ],
            [
                'name' => self::COLUMN_GTIN,
                'title' => 'GTIN',
                'active' => false,
            ],
        ];
    }
}