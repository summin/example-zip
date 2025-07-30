<?php

namespace ExampleCompany\Service\DataHub\App\Domain\File;

use SplFileObject;

interface IFileStorageClient
{
    public function upload(SplFileObject $resource): File;

    public function download(File $file): SplFileObject;
}
