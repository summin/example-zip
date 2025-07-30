<?php

namespace ExampleCompany\Service\DataHub\App\Domain\ProductInventory;

use Doctrine\Common\Collections\Collection;
use ExampleCompany\Service\DataHub\App\Domain\IBaseRepository;

/**
 * @method void persist(ProductInventory $entity)
 * @method void remove(ProductInventory $entity)
 * @method ProductInventory|null find(int $id)
 * @method Collection<ProductInventory> findAll()
 */
interface IProductInventoryRepository extends IBaseRepository
{
    public function getInventoryByProductId(int $productId): ?ProductInventory;
}
