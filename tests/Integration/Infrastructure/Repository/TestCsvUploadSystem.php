<?php

namespace ExampleCompany\Service\DataHub\App\Tests\Integration\Infrastructure\Repository;

use ExampleCompany\Service\DataHub\App\Application\Command\UploadCsvFileCommand;

use ExampleCompany\Service\DataHub\App\Application\Service\FileUpload\FileUploadService;
use ExampleCompany\Service\DataHub\App\Application\Service\FileUpload\FileUploadTaskProcessingService;
use ExampleCompany\Service\DataHub\App\Domain\File\File;
use ExampleCompany\Service\DataHub\App\Domain\Task\Task;
use ExampleCompany\Service\DataHub\App\Tests\TestCase;
use Symfony\Component\Console\Application;
use Symfony\Component\Console\Tester\CommandTester;

class TestCsvUploadSystem extends TestCase
{
    private FileUploadService $fileUploadService;
    private FileUploadTaskProcessingService $taskProcessingService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->fileUploadService = new FileUploadService(new \ExampleCompany\Service\DataHub\App\Infrastructure\Repository\FileRepository($this->entityManager));
        $this->taskProcessingService = new FileUploadTaskProcessingService(
            new \ExampleCompany\Service\DataHub\App\Infrastructure\Repository\TaskRepository($this->entityManager),
            new \ExampleCompany\Service\DataHub\App\Infrastructure\Repository\ProductRepository($this->entityManager),
            new \ExampleCompany\Service\DataHub\App\Infrastructure\Repository\ProductInventoryRepository($this->entityManager),
            new \ExampleCompany\Service\DataHub\App\Application\Parser\CsvProductParser()
        );
    }

    public function testCompleteCsvUploadWorkflow(): void
    {
        // Create a test CSV file
        $csvContent = "title,description,language,ean,gtin,image_url\n";
        $csvContent .= "\"Test Product\",\"Test Description\",en,1234567890123,9876543210987,\"https://example.com/image.jpg\"";

        $tempFile = tempnam(sys_get_temp_dir(), 'test_csv_');
        file_put_contents($tempFile, $csvContent);

        try {
            // Step 1: Upload file
            $file = $this->fileUploadService->uploadFile($tempFile, 'Test CSV Upload');

            $this->assertNotNull($file->getId());
            $this->assertEquals('Test CSV Upload', $file->getName());
            $this->assertFileExists($file->getPath());

            // Step 2: Create and process task
            $task = $this->taskProcessingService->createAndProcessTask($file);

            $this->assertNotNull($task->getId());
            $this->assertEquals('completed', $task->getStatus()->value);
            $this->assertGreaterThan(0, $task->getTaskMessages()->count());

            // Verify task messages
            $messages = $task->getTaskMessages();
            $this->assertTrue($messages->exists(function($key, $message) {
                return str_contains($message->getMessage(), 'CSV processing completed successfully');
            }));

        } finally {
            // Cleanup
            if (file_exists($tempFile)) {
                unlink($tempFile);
            }
        }
    }

    public function testCommandLineInterface(): void
    {
        // Create a test CSV file
        $csvContent = "title,description,language,ean,gtin,image_url\n";
        $csvContent .= "\"Test Product\",\"Test Description\",en,1234567890123,9876543210987,\"https://example.com/image.jpg\"";

        $tempFile = tempnam(sys_get_temp_dir(), 'test_csv_');
        file_put_contents($tempFile, $csvContent);

        try {
            // Create application and command
            $application = new Application();
            $application->add(new UploadCsvFileCommand($this->fileUploadService, $this->taskProcessingService));

            $command = $application->find('app:upload-csv-file');
            $commandTester = new CommandTester($command);

            // Execute command
            $commandTester->execute([
                'file' => $tempFile,
                'description' => 'Test Command Upload'
            ]);

            // Verify output
            $this->assertEquals(0, $commandTester->getStatusCode());
            $this->assertStringContainsString('CSV file processing completed successfully', $commandTester->getDisplay());

        } finally {
            // Cleanup
            if (file_exists($tempFile)) {
                unlink($tempFile);
            }
        }
    }
}
