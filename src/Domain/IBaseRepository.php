<?php

namespace ExampleCompany\Service\DataHub\App\Domain;

use ExampleCompany\Service\DataHub\App\Domain\File\File;

interface IBaseRepository
{
    public function persist(AbstractEntityIdentity $entity);
    public function remove(AbstractEntityIdentity $entity);
    public function findById(int $id): ?AbstractEntityIdentity;
}
