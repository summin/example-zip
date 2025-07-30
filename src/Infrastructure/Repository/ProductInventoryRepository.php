<?php

namespace ExampleCompany\Service\DataHub\App\Infrastructure\Repository;

use ExampleCompany\Service\DataHub\App\Domain\ProductInventory\ProductInventory;

class ProductInventoryRepository extends BaseRepository
{
    protected string $entityClassName = ProductInventory::class;
}
