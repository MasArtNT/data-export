<?php

namespace ExportEngine\Drivers;

use ExportEngine\Collections\ColumnCollection;
use ExportEngine\Contracts\ExportDriverInterface;
use ExportEngine\Drivers\ColumnsConfig\DromColumnsConfig;
use ExportEngine\DTO\DromCategory;
use ExportEngine\Exceptions\ExportException;
use ExportEngine\Factories\ColumnCollectionFactory;
use ExportEngine\Helpers\NormalizationHelper;

/**
 * @link https://www.farpost.ru/help/XmlPriceCreate1
 */
class Drom extends AbstractDriver implements ExportDriverInterface
{
    protected const MAX_LENGTH_ITEM_NAME = 255;

    protected const DEFAULT_CURRENCY_ISO = 'RUB';

    /**
     * @var string|null
     */
    protected $organizationName;
    /**
     * @var string|null
     */
    protected $organizationFullName;
    /**
     * @var string|null
     */
    protected $siteUrl;
    /**
     * @var array
     */
    protected $currencyList = [];
    /**
     * @var int|null
     */
    protected $deliveryCost;
    /**
     * @var int|string|null
     */
    protected $deliveryDays;
    /**
     * @var int|null
     */
    protected $deliveryOrderBefore;
    /**
     * @var array
     */
    protected $categoryList = [];
    /**
     * @var int
     */
    protected $lastCategoryId = 0;
    /**
     * @var int
     */
    protected $lastOfferId = 0;

    protected $requiredColumns = [
        'article',
        'brand',
        'name',
        'price'
    ];

    protected $propertiesConfig = [];

    public function __construct(ColumnCollection $columnCollection = null)
    {
        if ($columnCollection === null) {
            $columnCollection = ColumnCollectionFactory::buildByConfig(
                new DromColumnsConfig()
            );
        }

        $this->propertiesConfig = array_combine(
            array_column(DromColumnsConfig::getColumnList(), 'name'),
            DromColumnsConfig::getColumnList()
        );

        parent::__construct($columnCollection);
    }

    public function output(string $fileName): void
    {
        // TODO: Implement output() method.
    }

    public function exportToFile(string $path): void
    {
        parent::exportToFile($path);

        if (!$outputHandle = fopen($path, 'wb+')) {
            throw new ExportException('Unable to open file to write!');
        }

        $this->makeCategoryList();

        fwrite($outputHandle, $this->getHeaderBlock());

        $this->makeCategoryBlock($outputHandle);

        $this->readTransport->rewind();

        $this->makeOfferBlock($outputHandle);

        fwrite($outputHandle, PHP_EOL . $this->getFooterBlock());
        fflush($outputHandle);
        fclose($outputHandle);
    }

    public function setOrganizationName(string $organizationName): self
    {
        $this->organizationName = $organizationName;
        return $this;
    }

    public function setOrganizationFullName(string $organizationFullName): self
    {
        $this->organizationFullName = $organizationFullName;
        return $this;
    }

    public function setSiteUrl(string $siteUrl): self
    {
        $this->siteUrl = $siteUrl;
        return $this;
    }

    public function setCurrencyList(array $currencyList): self
    {
        $this->currencyList = $currencyList;
        return $this;
    }

    protected function getCategoryKey(string $categoryLine): string
    {
        return md5($categoryLine);
    }

    protected function getCategoryObject(string $categoryLine): DromCategory
    {
        $key = $this->getCategoryKey($categoryLine);

        if (isset($this->categoryList[$key])) {
            return $this->categoryList[$key];
        }

        $result = new DromCategory();

        if (empty($categoryLine)) {
            $result->id = 0;
            $result->title = '';
        } else {
            $list = explode("|", $categoryLine);
            $result->title = array_pop($list);
            $parentObject = $this->getCategoryObject(implode("|", $list));
            $result->parentId = $parentObject->id;
            $result->id = ++$this->lastCategoryId;
        }

        return $this->categoryList[$key] = $result;
    }

    protected function makeCategoryList(): void
    {
        foreach ($this->readTransport->read() as $row) {
            $this->getCategoryObject($row['categoryLine']);
        }
    }

    protected function makeCategoryBlock($outputHandle): void
    {
        fwrite($outputHandle, PHP_EOL . "<categories>");
        foreach ($this->categoryList as $categoryObject) {
            if ($str = $this->prepareCategoryXml($categoryObject)) {
                fwrite($outputHandle, PHP_EOL . $str);
            }
        }
        fwrite($outputHandle, PHP_EOL . "</categories>");
    }

    protected function prepareCategoryXml(DromCategory $categoryObject): string
    {
        if (empty($categoryObject->id)) {
            return '';
        }

        $attrList = [];
        $attrList['id'] = $categoryObject->id;
        if (!empty($categoryObject->parentId)) {
            $attrList['parentId'] = $categoryObject->parentId;
        }

        return $this->getElementXml('category', $categoryObject->title, $attrList, true);
    }

    protected function makeOfferBlock($outputHandle): void
    {
        fwrite($outputHandle, PHP_EOL . "<offers>");
        foreach ($this->readTransport->read() as $row) {
            $offerXml = $this->prepareOfferXml($row);
            if ($offerXml) {
                fwrite($outputHandle, PHP_EOL . $offerXml);
            }
        }
        fwrite($outputHandle, PHP_EOL . "</offers>");
    }

    protected function prepareOfferXml(array $data): string
    {
        if (!empty($data['name'])) {
            $data['name'] = mb_substr($data['name'], 0, self::MAX_LENGTH_ITEM_NAME);
        }

        if (!$this->getValidator()->validate($data)) {
            return '';
        }

        $currencyId = $data['currencyISO'] ?? self::DEFAULT_CURRENCY_ISO;

        $list = [];
        $list[] = '<offer id="' . ++$this->lastOfferId . '">';

        if ($this->isColumnActive(DromColumnsConfig::COLUMN_BRAND)) {
            $list[] = $this->getElementXml('vendor', $data[DromColumnsConfig::COLUMN_BRAND] ?? "", [], true);
        }

        if ($this->isColumnActive(DromColumnsConfig::COLUMN_ARTICLE)) {
            $list[] = $this->getElementXml('vendorCode', $data[DromColumnsConfig::COLUMN_ARTICLE] ?? "", [], true);
        }

        if ($this->isColumnActive(DromColumnsConfig::COLUMN_NAME)) {
            $list[] = $this->getElementXml('name', $data[DromColumnsConfig::COLUMN_NAME] ?? "", [], true);
        }

        if ($this->isColumnActive(DromColumnsConfig::COLUMN_PRICE)) {
            $list[] = $this->getElementXml('price', $data[DromColumnsConfig::COLUMN_PRICE] ?? "", [], true);
        }

        if ($this->isColumnActive(DromColumnsConfig::COLUMN_REMAINS)) {
            $list[] = $this->getElementXml('count', $data[DromColumnsConfig::COLUMN_REMAINS] ?? "", [], true);
        }

        if ($this->isColumnActive(DromColumnsConfig::COLUMN_DIMENSIONS)) {
            $list[] = $this->getElementXml('dimensions', $data[DromColumnsConfig::COLUMN_DIMENSIONS] ?? "", [], true);
        }

        if ($this->isColumnActive(DromColumnsConfig::COLUMN_WEIGHT)) {
            $list[] = $this->getElementXml('weight', $data[DromColumnsConfig::COLUMN_WEIGHT] ?? "", [], true);
        }

        if ($this->isColumnActive(DromColumnsConfig::COLUMN_BARCODES)) {
            $list[] = $this->getElementXml('barcode', $data[DromColumnsConfig::COLUMN_BARCODES] ?? "", [], true);
        }

        if ($this->isColumnActive(DromColumnsConfig::COLUMN_DELIVERY_TIME)) {
            $deliveryDays = 0;
            if (
                isset($data[DromColumnsConfig::COLUMN_DELIVERY_TIME])
                && $data[DromColumnsConfig::COLUMN_DELIVERY_TIME] !== 'availability'
            ) {
                $deliveryDays = (int)$data[DromColumnsConfig::COLUMN_DELIVERY_TIME];
            }

            $list[] = $this->getElementXml('availability', $deliveryDays ? "false" : "true");
            $list[] = $this->getElementXml('delivery_days', $deliveryDays);
        }

        if ($this->isColumnActive(DromColumnsConfig::COLUMN_CATEGORY_LINE)) {
            $categoryId = null;
            if (isset($data[DromColumnsConfig::COLUMN_CATEGORY_LINE])) {
                $categoryId = $this->getCategoryId((string)$data[DromColumnsConfig::COLUMN_CATEGORY_LINE]);
            }
            $list[] = $this->getElementXml('categoryId', $categoryId, [], true);
        }

        if ($this->isColumnActive(DromColumnsConfig::COLUMN_PROVIDER_NAME)) {
            $list[] = $this->getElementXml(
                'supplier',
                $data[DromColumnsConfig::COLUMN_PROVIDER_NAME] ?? "",
                [],
                true
            );
        }

        if (
            !empty($data[DromColumnsConfig::COLUMN_IMAGE_LIST])
            && $this->isColumnActive(DromColumnsConfig::COLUMN_IMAGE_LIST)
        ) {
            foreach (explode(',', $data[DromColumnsConfig::COLUMN_IMAGE_LIST]) as $image) {
                $list[] = $this->getElementXml('picture', $image, [], true);
            }
        }

        if ($this->isColumnActive(DromColumnsConfig::COLUMN_DESCRIPTION)) {
            $list[] = $this->getElementXml(
                'description',
                '<![CDATA[' . ($data[DromColumnsConfig::COLUMN_DESCRIPTION] ?? "") . ']]>',
                []
            );
        }

        if (
            isset($data['otherData']['propertyList'])
            && $propertyList = (array)$data['otherData']['propertyList']
        ) {
            $attrListProto = array_flip(['title', 'unit']);
            foreach ($propertyList as $paramName => $paramValue) {
                if (!is_scalar($paramValue) || !$this->isColumnActive($paramName)) {
                    continue;
                }

                $attrList = array_intersect_key(
                    $this->propertiesConfig[$paramName],
                    $attrListProto
                );

                $list[] = $this->getElementXml('param', $paramValue, $attrList, true);
            }
        }

        $list[] = "</offer>";

        return implode(PHP_EOL, $list);
    }

    protected function getCategoryId(string $categoryLine): int
    {
        return $this->getCategoryObject($categoryLine)->id;
    }

    protected function getHeaderBlock(): string
    {
        $res = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
        $res .= '<yml_catalog date="' . date(DATE_ATOM) . '"><shop>' . PHP_EOL;
        $res .= $this->getElementXml('name', $this->organizationName, [], true) . PHP_EOL;
        $res .= $this->getElementXml('company', $this->organizationFullName, [], true) . PHP_EOL;
        $res .= $this->getElementXml('url', $this->siteUrl, [], true) . PHP_EOL;

        $res .= $this->getCurrenciesXml();

        return $res;
    }

    protected function getCurrenciesXml(): string
    {
        $xml = "<currencies>" . PHP_EOL;
        foreach ($this->currencyList as $curCode => $rate) {
            $xml .= $this->getElementXml('currency', null, ['id' => $curCode, 'rate' => $rate]) . PHP_EOL;
        }
        $xml .= "</currencies>";

        return $xml;
    }

    protected function getFooterBlock(): string
    {
        return '</shop>' . PHP_EOL . '</yml_catalog>';
    }

    protected function getElementXml(
        string $name,
        ?string $content,
        array $attr = [],
        bool $replaceContentHtmlEntities = false
    ): string {
        $attrStrArr = [];
        foreach ($attr as $key => $value) {
            $attrStrArr[] = $key . '="' . $this->replaceHtmlEntities($value) . '"';
        }

        $str = '<' . $name . (empty($attrStrArr) ? '' : ' ' . implode(' ', $attrStrArr)) . '>';

        if (isset($content) && $replaceContentHtmlEntities) {
            $content = $this->replaceHtmlEntities($content);
        }

        $str .= $content ?? '';
        $str .= '</' . $name . '>';

        return $str;
    }

    protected function replaceHtmlEntities(?string $text): string
    {
        if (!$text) {
            return '';
        }

        return str_replace(array("&", "'", "\"", ">", "<"), array("&amp;", "&apos;", "&quot;", "&gt;", "&lt;"), $text);
    }
}
