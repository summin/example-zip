<?php

namespace ExampleCompany\Service\DataHub\App\Application\Service\Product;

use ExampleCompany\Service\DataHub\App\Domain\AbstractEntityIdentity;
use ExampleCompany\Service\DataHub\App\Domain\Product\Product;
use ExampleCompany\Service\DataHub\App\Domain\Product\ProductIdentifier\ProductIdentifierType;
use ExampleCompany\Service\DataHub\App\Infrastructure\Repository\ProductRepository;

class ProductService
{
    public function __construct(private readonly ProductRepository $productRepository)
    {
    }

    /**
     * @param int $id
     * @return Product
     */
    public function get(int $id): AbstractEntityIdentity
    {
        return $this->productRepository->findById($id);
    }

    public function findByIdentifier(string $value, string $identifierType): Product
    {
        return $this->productRepository->findByIdentifierValue(
            $value,
            ProductIdentifierType::from($identifierType)
        );
    }

    public function findByAnyIdentifierValue(string $value): ?Product
    {
        return $this->productRepository->findByAnyIdentifierValue($value);
    }

    public function findAllWithIdentifiers(): array
    {
        return $this->productRepository->findAllWithIdentifiers();
    }
}
