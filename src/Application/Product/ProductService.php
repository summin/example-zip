<?php

namespace ExampleCompany\Service\DataHub\App\Application\Product;

use ExampleCompany\Service\DataHub\App\Domain\File\IFileStorageClient;

class ProductService
{
    public function __construct(
        IFileStorageClient $fileStorageClient,
    ){}
}
