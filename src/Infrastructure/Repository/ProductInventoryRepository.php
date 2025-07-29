<?php

namespace ExampleCompany\Service\DataHub\App\Infrastructure\Repository;

use ExampleCompany\Service\DataHub\App\Domain\ProductInventory\IProductInventoryRepository;
use ExampleCompany\Service\DataHub\App\Domain\ProductInventory\ProductInventory;

class ProductInventoryRepository extends BaseRepository implements IProductInventoryRepository
{
    protected string $entityClassName = ProductInventory::class;

    public function getInventoryByProductId(int $productId): ?ProductInventory
    {
        return $this->findOneBy(['productId' => $productId]);
    }
}
