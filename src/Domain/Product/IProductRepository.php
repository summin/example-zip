<?php

namespace ExampleCompany\Service\DataHub\App\Domain\Product;

use Doctrine\Common\Collections\Collection;
use ExampleCompany\Service\DataHub\App\Domain\IBaseRepository;
use ExampleCompany\Service\DataHub\App\Domain\Product\ProductIdentifier\ProductIdentifier;

/**
 * @method void persist(Product $entity)
 * @method void remove(Product $entity)
 * @method Product|null find(int $id)
 * @method Collection<Product> findAll()
 */
interface IProductRepository extends IBaseRepository
{
    public function getProductByIdentifier(ProductIdentifier $identifier): ?Product;
}
