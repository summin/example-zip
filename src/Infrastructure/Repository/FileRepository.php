<?php

namespace ExampleCompany\Service\DataHub\App\Infrastructure\Repository;

use ExampleCompany\Service\DataHub\App\Domain\File\File;
use ExampleCompany\Service\DataHub\App\Domain\File\IFileRepository;

class FileRepository extends BaseRepository implements IFileRepository
{
    protected string $entityClassName = File::class;
}
