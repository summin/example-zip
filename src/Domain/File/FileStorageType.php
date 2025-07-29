<?php

namespace ExampleCompany\Service\DataHub\App\Domain\File;


enum FileStorageType: string
{
    case S3 = 's3';
    case FILE_SYSTEM = 'fs';
}
