<?php

namespace ExampleCompany\Service\DataHub\App\Tests\Integration\Infrastructure\Repository;

use ExampleCompany\Service\DataHub\App\Domain\Product\Product;
use ExampleCompany\Service\DataHub\App\Domain\Product\ProductInfo\ProductInfo;
use ExampleCompany\Service\DataHub\App\Domain\Product\ProductIdentifier\ProductIdentifier;
use ExampleCompany\Service\DataHub\App\Domain\Product\ProductIdentifier\ProductIdentifierType;
use ExampleCompany\Service\DataHub\App\Domain\Product\ProductResource\ProductResource;
use ExampleCompany\Service\DataHub\App\Domain\Product\ProductResource\ProductResourceType;
use ExampleCompany\Service\DataHub\App\Domain\Product\ProductResource\ProductResourceLocationType;
use ExampleCompany\Service\DataHub\App\Domain\Context\Language;
use ExampleCompany\Service\DataHub\App\Infrastructure\Repository\Exception\BaseRepositoryEntityClassNameMissingException;
use ExampleCompany\Service\DataHub\App\Infrastructure\Repository\ProductRepository;
use ExampleCompany\Service\DataHub\App\Tests\TestCase;

class TestProductRepository extends TestCase
{
    private ProductRepository $productRepository;

    /**
     * @throws BaseRepositoryEntityClassNameMissingException
     */
    protected function setUp(): void
    {
        parent::setUp();
        $this->productRepository = new ProductRepository($this->entityManager);
    }

    public function testFindProductByIdentifierValue(): void
    {
        // Create a product with identifiers
        $product = $this->createProductWithIdentifiers();

        // Find by EAN identifier
        $foundProduct = $this->productRepository->findByIdentifierValue('1234567890123', ProductIdentifierType::EAN);
        $this->assertNotNull($foundProduct);
        $this->assertEquals($product->getId(), $foundProduct->getId());

        // Find by GTIN identifier
        $foundProduct = $this->productRepository->findByIdentifierValue('9876543210987', ProductIdentifierType::GTIN);
        $this->assertNotNull($foundProduct);
        $this->assertEquals($product->getId(), $foundProduct->getId());

        // Try to find with non-existent identifier
        $foundProduct = $this->productRepository->findByIdentifierValue('9999999999999', ProductIdentifierType::EAN);
        $this->assertNull($foundProduct);
    }

    public function testFindProductByAnyIdentifierValue(): void
    {
        $product = $this->createProductWithIdentifiers();

        $foundProduct = $this->productRepository->findByAnyIdentifierValue('1234567890123');
        $this->assertNotNull($foundProduct);
        $this->assertEquals($product->getId(), $foundProduct->getId());

        $foundProduct = $this->productRepository->findByAnyIdentifierValue('9876543210987');
        $this->assertNotNull($foundProduct);
        $this->assertEquals($product->getId(), $foundProduct->getId());
    }

    public function testFindProductByProductIdentifierEntity(): void
    {
        $product = $this->createProductWithIdentifiers();

        $identifier = $product->getProductIdentifiers()->first();

        // Find by identifier entity
        $foundProduct = $this->productRepository->getProductByIdentifier($identifier);
        $this->assertNotNull($foundProduct);
        $this->assertEquals($product->getId(), $foundProduct->getId());
    }

    public function testFindAllWithIdentifiers(): void
    {
        $product1 = $this->createProductWithIdentifiers();
        $product2 = $this->createProductWithIdentifiers();

        $products = $this->productRepository->findAllWithIdentifiers();
        $this->assertCount(2, $products);

        foreach ($products as $product) {
            $this->assertGreaterThan(0, $product->getProductIdentifiers()->count());
        }
    }

    private function createProductWithIdentifiers(): Product
    {
        $product = new Product();

        $productInfo = new ProductInfo();
        $productInfo->setTitle('Test Product');
        $productInfo->setDescription('Test Description');
        $productInfo->setLanguage(Language::EN);
        $product->addProductInfo($productInfo);

        $identifier1 = new ProductIdentifier();
        $identifier1->setType(ProductIdentifierType::EAN);
        $identifier1->setValue('1234567890123');
        $product->addProductIdentifier($identifier1);

        $identifier2 = new ProductIdentifier();
        $identifier2->setType(ProductIdentifierType::GTIN);
        $identifier2->setValue('9876543210987');
        $product->addProductIdentifier($identifier2);

        $resource = new ProductResource();
        $resource->setType(ProductResourceType::IMAGE);
        $resource->setLocationType(ProductResourceLocationType::URL);
        $resource->setLocation('https://example.com/image.jpg');
        $product->addProductResource($resource);

        $this->productRepository->persist($product);
        $this->productRepository->flush();

        return $product;
    }
}
