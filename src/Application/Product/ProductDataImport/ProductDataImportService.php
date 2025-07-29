<?php

namespace ExampleCompany\Service\DataHub\App\Application\Product\ProductDataImport;

use ExampleCompany\Service\DataHub\App\Domain\File\IFileStorageClient;

class ProductDataImportService
{
    public function __construct(
        IFileStorageClient $fileStorageClient,
    ){}

    public function setStream($stream)
    {

    }
}
