<?php

namespace ExampleCompany\Service\DataHub\App\Infrastructure\Repository;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use ExampleCompany\Service\DataHub\App\Domain\AbstractEntityIdentity;
use ExampleCompany\Service\DataHub\App\Domain\IBaseRepository;
use ExampleCompany\Service\DataHub\App\Infrastructure\Repository\Exception\BaseRepositoryEntityClassNameMissingException;

abstract class BaseRepository extends EntityRepository implements IBaseRepository
{
    protected EntityManagerInterface $em;

    protected string $entityClassName = '';

    /**
     * @throws BaseRepositoryEntityClassNameMissingException
     */
    public function __construct(
        EntityManagerInterface $em
    )
    {
        $this->em = $em;

        if ($this->entityClassName === '') {
            $staticClassName = static::class;
            throw new BaseRepositoryEntityClassNameMissingException(
                '$entityClassName property inherited from BaseRepository must not be null in '
                . $staticClassName
            );
        }

        $metadata = $em->getClassMetadata($this->entityClassName);
        parent::__construct($em, $metadata);
    }

    public function remove(
        AbstractEntityIdentity $entity,
        bool                   $flush = false
    ): void
    {
        $this->em->remove($entity);
        if ($flush) {
            $this->em->flush();
        }
    }

    public function persist(AbstractEntityIdentity $entity, bool $flush = false): void
    {
        $this->em->persist($entity);
        if ($flush) {
            $this->em->flush();
        }
    }

    public function findById(int $id): ?AbstractEntityIdentity
    {
        return $this->find($id);
    }

    public function flush(): void
    {
        $this->em->flush();
    }
}
