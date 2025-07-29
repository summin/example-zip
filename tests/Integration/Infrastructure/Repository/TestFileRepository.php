<?php

namespace ExampleCompany\Service\DataHub\App\Tests\Integration\Infrastructure\Repository;


use ExampleCompany\Service\DataHub\App\Domain\File\File;
use ExampleCompany\Service\DataHub\App\Domain\File\FileDataType;
use ExampleCompany\Service\DataHub\App\Domain\File\FileStorageType;
use ExampleCompany\Service\DataHub\App\Infrastructure\Repository\Exception\BaseRepositoryEntityClassNameMissingException;
use ExampleCompany\Service\DataHub\App\Infrastructure\Repository\FileRepository;
use ExampleCompany\Service\DataHub\App\Tests\TestCase;

class TestFileRepository extends TestCase
{
    private FileRepository $repo;

    /**
     * @throws BaseRepositoryEntityClassNameMissingException
     */
    public function setUp(): void
    {
        parent::setUp();
        $this->repo = new FileRepository($this->entityManager);
    }

    public function testPersistFile(): void
    {
        $file = $this->createNewFile();

        $this->assertNotNull($file->getId());
        $this->assertNotNull($file->getCreatedAt());
        $this->assertNotNull($file->getUpdatedAt());
    }

    public function testFindById(): void
    {
        $file = $this->createNewFile();

        for ($i = 0; $i < 10; ++$i) {
            $file = $this->createNewFile();
        }

        $this->assertInstanceOf(File::class, $this->repo->findById($file->getId()));
        $this->assertCount(11, $this->repo->findAll());
    }

    /**
     * @return File
     */
    public function createNewFile(): File
    {
        $file = new File();
        $file->setName('Test File');
        $file->setPath('/test/path');
        $file->setStorageType(FileStorageType::FILE_SYSTEM);
        $file->setDataType(FileDataType::CSV);

        $this->repo->persist($file);
        $this->repo->flush();
        return $file;
    }
}
