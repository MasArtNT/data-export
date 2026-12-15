<?php

namespace ExportEngine\Drivers;

use ExportEngine\Collections\ColumnCollection;
use ExportEngine\Contracts\ExportDriverInterface;
use ExportEngine\Drivers\ColumnsConfig\YandexMarketColumnsConfig;
use ExportEngine\DTO\YandexMarketCategory;
use ExportEngine\Exceptions\ExportException;
use ExportEngine\Factories\ColumnCollectionFactory;
use ExportEngine\Helpers\NormalizationHelper;

/**
 * @link https://yandex.ru/support/partnermarket/export/yml.html
 * @link https://yandex.ru/support2/marketplace/ru/assortment/auto/yml
 * @link https://yandex.ru/support2/marketplace/ru/assortment/fields/
 */
class YandexMarket extends AbstractDriver implements ExportDriverInterface
{
    // https://b24.tradesoft.ru/company/personal/user/72/tasks/task/view/20517/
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
        'name'
    ];

    protected $propertiesConfig = [];

    public function __construct(ColumnCollection $columnCollection = null)
    {
        if ($columnCollection === null) {
            $columnCollection = ColumnCollectionFactory::buildByConfig(
                new YandexMarketColumnsConfig()
            );
        }

        $this->propertiesConfig = array_combine(
            array_column(YandexMarketColumnsConfig::getColumnList(), 'name'),
            YandexMarketColumnsConfig::getColumnList()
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

    public function setDeliveryCost(int $deliveryCost): self
    {
        $this->deliveryCost = $deliveryCost;
        return $this;
    }

    public function setDeliveryDays($deliveryDays): self
    {
        if (is_int($deliveryDays) || is_string($deliveryDays)) {
            $this->deliveryDays = $deliveryDays;
        }
        return $this;
    }

    public function setDeliveryOrderBefore(int $deliveryOrderBefore): self
    {
        $this->deliveryOrderBefore = $deliveryOrderBefore;
        return $this;
    }

    protected function getCategoryKey(string $categoryLine): string
    {
        return md5($categoryLine);
    }

    protected function getCategoryObject(string $categoryLine): YandexMarketCategory
    {
        $key = $this->getCategoryKey($categoryLine);

        if (isset($this->categoryList[$key])) {
            return $this->categoryList[$key];
        }

        $result = new YandexMarketCategory();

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

    protected function prepareCategoryXml(YandexMarketCategory $categoryObject): string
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
        if (!$this->getValidator()->validate($data)) {
            return '';
        }

        $currencyId = self::DEFAULT_CURRENCY_ISO;
        if (!empty($data['currencyISO'])) {
            $currencyId = $data['currencyISO'];
        }

        $list = [];

        $sku = ++$this->lastOfferId;
        if ($this->isColumnActive(YandexMarketColumnsConfig::COLUMN_SKU)) {
            $sku = $data[YandexMarketColumnsConfig::COLUMN_SKU] ?? "";
        }

        $list[] = '<offer id="' . $sku . '">';

        if ($this->isColumnActive(YandexMarketColumnsConfig::COLUMN_URL)) {
            $list[] = $this->getElementXml('url', $data[YandexMarketColumnsConfig::COLUMN_URL] ?? "", [], true);
        }

        $list[] = $this->getElementXml('currencyId', $currencyId, [], true);

        if ($this->isColumnActive(YandexMarketColumnsConfig::COLUMN_CATEGORY_LINE)) {
            $list[] = $this->getElementXml('categoryId', $this->getCategoryId($data[YandexMarketColumnsConfig::COLUMN_CATEGORY_LINE]) ?: "", [], true);
        }

        if ($this->isColumnActive(YandexMarketColumnsConfig::COLUMN_NAME)) {
            $list[] = $this->getElementXml('name', $data[YandexMarketColumnsConfig::COLUMN_NAME] ?? "", [], true);
        }

        if ($this->isColumnActive(YandexMarketColumnsConfig::COLUMN_PRICE)) {
            $list[] = $this->getElementXml('price', $data[YandexMarketColumnsConfig::COLUMN_PRICE] ?? "", [], true);
        }

        if (
            !empty($data[YandexMarketColumnsConfig::COLUMN_IMAGE_LIST])
            && $this->isColumnActive(YandexMarketColumnsConfig::COLUMN_IMAGE_LIST)
        ) {
            foreach (explode(',', $data[YandexMarketColumnsConfig::COLUMN_IMAGE_LIST]) as $image) {
                $list[] = $this->getElementXml('picture', $image, [], true);
            }
        }

        if ($this->isColumnActive(YandexMarketColumnsConfig::COLUMN_BRAND)) {
            $list[] = $this->getElementXml('vendor', $data[YandexMarketColumnsConfig::COLUMN_BRAND] ?? "", [], true);
        }

        if ($this->isColumnActive(YandexMarketColumnsConfig::COLUMN_BARCODES)) {
            $list[] = $this->getElementXml('barcode', $data[YandexMarketColumnsConfig::COLUMN_BARCODES] ?? "", [], true);
        }

        if ($this->isColumnActive(YandexMarketColumnsConfig::COLUMN_DESCRIPTION)) {
            $list[] = $this->getElementXml('description', '<![CDATA[' . ($data[YandexMarketColumnsConfig::COLUMN_DESCRIPTION] ?? "") . ']]>', []);
        }

        if ($this->isColumnActive(YandexMarketColumnsConfig::COLUMN_DIMENSIONS)) {
            $list[] = $this->getElementXml('dimensions', $data[YandexMarketColumnsConfig::COLUMN_DIMENSIONS] ?? "", [], true);
        }

        if ($this->isColumnActive(YandexMarketColumnsConfig::COLUMN_ARTICLE)) {
            $list[] = $this->getElementXml('vendorCode', $data[YandexMarketColumnsConfig::COLUMN_ARTICLE] ?? "", [], true);
        }

        if ($this->isColumnActive(YandexMarketColumnsConfig::COLUMN_WEIGHT)) {
            $list[] = $this->getElementXml('weight', $data[YandexMarketColumnsConfig::COLUMN_WEIGHT] ?? "", [], true);
        }

        if ($this->isColumnActive(YandexMarketColumnsConfig::COLUMN_REMAINS)) {
            $list[] = $this->getElementXml('count', $data[YandexMarketColumnsConfig::COLUMN_REMAINS] ?? "", [], true);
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
        $res = '<?xml version="1.0" encoding="UTF-8"?><!DOCTYPE yml_catalog SYSTEM "shops.dtd">' . PHP_EOL;
        $res .= '<yml_catalog date="' . date(DATE_RFC3339) . '"><shop>' . PHP_EOL;
        $res .= $this->getElementXml('name', $this->organizationName, [], true) . PHP_EOL;
        $res .= $this->getElementXml('company', $this->organizationFullName, [], true) . PHP_EOL;
        $res .= $this->getElementXml('url', $this->siteUrl, [], true) . PHP_EOL;

        $res .= $this->getCurrenciesXml() . PHP_EOL;

        $deliveryOptions = $this->getDeliveryOptions();
        if (!empty($deliveryOptions)) {
            $optionsXml = PHP_EOL . $this->getElementXml('option', null, $deliveryOptions) . PHP_EOL;
            $res .= $this->getElementXml('delivery-options', $optionsXml) . PHP_EOL;
        }

        return $res;
    }

    protected function getDeliveryOptions(): array
    {
        $deliveryOptions = [];

        if ($this->deliveryCost !== null) {
            $deliveryOptions['cost'] = $this->deliveryCost;
        }

        if ($this->deliveryDays !== null) {
            $deliveryOptions['days'] = $this->deliveryDays;
        }

        if (
            ($this->deliveryOrderBefore !== null) &&
            ($this->deliveryOrderBefore >= 0) &&
            ($this->deliveryOrderBefore <= 24)
        ) {
            $deliveryOptions['order-before'] = $this->deliveryOrderBefore;
        }

        return $deliveryOptions;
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
        return '</shop></yml_catalog>';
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
