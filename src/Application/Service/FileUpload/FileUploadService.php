<?php

namespace ExampleCompany\Service\DataHub\App\Application\Service;

use ExampleCompany\Service\DataHub\App\Domain\File\File;
use ExampleCompany\Service\DataHub\App\Domain\File\FileDataType;
use ExampleCompany\Service\DataHub\App\Domain\File\FileStorageType;
use ExampleCompany\Service\DataHub\App\Domain\File\IFileRepository;
use SplFileObject;

class FileUploadService
{
    public function __construct(
        private IFileRepository $fileRepository
    ) {
    }

    public function uploadFile(string $filePath, string $description): File
    {
        $fileInfo = new SplFileObject($filePath);
        $fileName = $fileInfo->getFilename();
        $localPath = $this->copyToLocalStorage($filePath, $fileName);

        $file = new File();
        $file->setName($fileName);
        $file->setPath($localPath);
        $file->setStorageType(FileStorageType::FILE_SYSTEM);
        $file->setDataType(FileDataType::CSV);

        $this->fileRepository->persist($file, true);

        return $file;
    }

    private function copyToLocalStorage(string $sourcePath, string $fileName): string
    {
        $uploadDir = dirname(__DIR__, 3) . '/var/uploads';
        
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $destinationPath = $uploadDir . '/' . uniqid() . '_' . $fileName;
        
        if (!copy($sourcePath, $destinationPath)) {
            throw new \RuntimeException("Failed to copy file to local storage");
        }

        return $destinationPath;
    }
} 