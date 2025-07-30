<?php

namespace ExampleCompany\Service\DataHub\App\Infrastructure\Client\File;

use ExampleCompany\Service\DataHub\App\Domain\File\File;
use ExampleCompany\Service\DataHub\App\Domain\File\FileStorageType;
use ExampleCompany\Service\DataHub\App\Domain\File\IFileRepository;
use ExampleCompany\Service\DataHub\App\Domain\File\IFileStorageClient;
use SplFileObject;

class LocalFileStorageClient implements IFileStorageClient
{
    public function __construct(private readonly IFileRepository $repository){}

    public function upload(SplFileObject $resource): File
    {
        $file = new File();
        $file->setStorageType(FileStorageType::FILE_SYSTEM);
        $file->setName($resource->getFilename());
        $file->setPath($resource->getPath());
        $this->repository->persist($file);
    }

    public function download(File $file): SplFileObject
    {
        return new SplFileObject($file->getPath());
    }
}
