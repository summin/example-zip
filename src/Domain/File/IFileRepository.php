<?php

namespace ExampleCompany\Service\DataHub\App\Domain\File;

use Doctrine\Common\Collections\Collection;
use ExampleCompany\Service\DataHub\App\Domain\IBaseRepository;

/**
 * @method void persist(File $entity)
 * @method void remove(File $entity)
 * @method File|null find(int $id)
 * @method Collection<File> findAll()
 */
interface IFileRepository extends IBaseRepository
{
}
