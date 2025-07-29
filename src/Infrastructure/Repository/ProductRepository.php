<?php

namespace ExampleCompany\Service\DataHub\App\Infrastructure\Repository;

use ExampleCompany\Service\DataHub\App\Domain\Product\IProductRepository;
use ExampleCompany\Service\DataHub\App\Domain\Product\Product;
use ExampleCompany\Service\DataHub\App\Domain\Product\ProductIdentifier\ProductIdentifier;
use ExampleCompany\Service\DataHub\App\Domain\Product\ProductIdentifier\ProductIdentifierType;
use Doctrine\ORM\QueryBuilder;

class ProductRepository extends BaseRepository implements IProductRepository
{
    protected string $entityClassName = Product::class;

    /**
     * Find product by identifier value and type
     */
    public function findByIdentifierValue(string $value, ProductIdentifierType $type): ?Product
    {
        $qb = $this->createQueryBuilder('p')
            ->join('p.productIdentifiers', 'pi')
            ->where('pi.value = :value')
            ->andWhere('pi.type = :type')
            ->setParameter('value', $value)
            ->setParameter('type', $type->value);

        return $qb->getQuery()->getOneOrNullResult();
    }

    public function findByProductIdentifier(ProductIdentifier $identifier): ?Product
    {
        return $this->findByProductIdentifierId($identifier->getId());
    }

    public function getProductByIdentifier(ProductIdentifier $identifier): ?Product
    {
        return $this->findByProductIdentifier($identifier);
    }

    public function findByProductIdentifierId(int $identifierId): ?Product
    {
        $qb = $this->createQueryBuilder('p')
            ->join('p.productIdentifiers', 'pi')
            ->where('pi.id = :identifierId')
            ->setParameter('identifierId', $identifierId);

        return $qb->getQuery()->getOneOrNullResult();
    }

    public function findByAnyIdentifierValue(string $value): ?Product
    {
        $qb = $this->createQueryBuilder('p')
            ->join('p.productIdentifiers', 'pi')
            ->where('pi.value = :value')
            ->setParameter('value', $value);

        return $qb->getQuery()->getOneOrNullResult();
    }

    public function findAllWithIdentifiers(): array
    {
        $qb = $this->createQueryBuilder('p')
            ->leftJoin('p.productIdentifiers', 'pi')
            ->addSelect('pi');

        return $qb->getQuery()->getResult();
    }
}
