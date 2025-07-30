<?php

namespace ExampleCompany\Service\DataHub\App\Application\Parser;

use ExampleCompany\Service\DataHub\App\Domain\Product\Product;
use ExampleCompany\Service\DataHub\App\Domain\Product\ProductInfo\ProductInfo;
use ExampleCompany\Service\DataHub\App\Domain\Product\ProductIdentifier\ProductIdentifier;
use ExampleCompany\Service\DataHub\App\Domain\Product\ProductIdentifier\ProductIdentifierType;
use ExampleCompany\Service\DataHub\App\Domain\Product\ProductResource\ProductResource;
use ExampleCompany\Service\DataHub\App\Domain\Product\ProductResource\ProductResourceType;
use ExampleCompany\Service\DataHub\App\Domain\Product\ProductResource\ProductResourceLocationType;
use ExampleCompany\Service\DataHub\App\Domain\Context\Language;
use League\Csv\Exception;
use League\Csv\Reader;
use League\Csv\Statement;
use League\Csv\SyntaxError;
use League\Csv\UnavailableStream;

class CsvProductParser
{
    /**
     * @throws UnavailableStream
     * @throws SyntaxError
     * @throws Exception
     */
    public function parseFile(string $filePath): array
    {
        $csv = Reader::createFromPath($filePath, 'r');
        $csv->setHeaderOffset(0);

        $products = [];
        $inventories = [];
        $records = Statement::create()->process($csv);

        foreach ($records as $record) {
            $product = $this->createProductFromRecord($record);
            $products[] = $product;
            
            // Create inventory data separately
            if (!empty($record['price'] ?? '') || !empty($record['stock'] ?? '')) {
                $inventories[] = [
                    'product' => $product,
                    'price' => (float)($record['price'] ?? 0),
                    'quantity' => (int)($record['stock'] ?? 0)
                ];
            }
        }

        return [
            'products' => $products,
            'inventories' => $inventories
        ];
    }

    private function createProductFromRecord(array $record): Product
    {
        $product = new Product();

        // Create product info
        if (!empty($record['title'] ?? '')) {
            $productInfo = new ProductInfo();
            $productInfo->setTitle($record['title']);
            $productInfo->setDescription($record['description'] ?? '');
            $productInfo->setLanguage(
                $this->parseLanguage($record['language'] ?? 'en')
            );
            $product->addProductInfo($productInfo);
        }

        // Create product identifiers
        if (!empty($record['ean'] ?? '')) {
            $identifier = new ProductIdentifier();
            $identifier->setType(ProductIdentifierType::EAN);
            $identifier->setValue($record['ean']);
            $product->addProductIdentifier($identifier);
        }

        if (!empty($record['gtin'] ?? '')) {
            $identifier = new ProductIdentifier();
            $identifier->setType(ProductIdentifierType::GTIN);
            $identifier->setValue($record['gtin']);
            $product->addProductIdentifier($identifier);
        }

        // Create product resources
        if (!empty($record['picture'] ?? '')) {
            $resource = new ProductResource();
            $resource->setType(ProductResourceType::IMAGE);
            $resource->setLocationType(ProductResourceLocationType::URL);
            $resource->setLocation($record['picture']);
            $product->addProductResource($resource);
        }

        return $product;
    }

    private function parseLanguage(string $languageCode): Language
    {
        return match (strtolower($languageCode)) {
            'it' => Language::IT,
            'fr' => Language::FR,
            'de' => Language::DE,
            default => Language::EN,
        };
    }
}
