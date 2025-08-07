<?php

namespace ExampleCompany\Service\DataHub\App\Application\Service\FileUpload;

use ExampleCompany\Service\DataHub\App\Domain\File\File;
use ExampleCompany\Service\DataHub\App\Domain\Task\Task;
use ExampleCompany\Service\DataHub\App\Domain\Task\TaskStatus;
use ExampleCompany\Service\DataHub\App\Domain\Task\Message\TaskMessage;
use ExampleCompany\Service\DataHub\App\Domain\Task\Message\TaskMessageType;
use ExampleCompany\Service\DataHub\App\Infrastructure\Repository\TaskRepository;
use ExampleCompany\Service\DataHub\App\Infrastructure\Repository\ProductRepository;
use ExampleCompany\Service\DataHub\App\Infrastructure\Repository\ProductInventoryRepository;
use ExampleCompany\Service\DataHub\App\Application\Parser\CsvProductParser;
use ExampleCompany\Service\DataHub\App\Domain\ProductInventory\ProductInventory;
use League\Csv\Exception;
use League\Csv\SyntaxError;
use League\Csv\UnavailableStream;

class FileUploadTaskProcessingService
{
    public function __construct(
        private TaskRepository $taskRepository,
        private ProductRepository $productRepository,
        private ProductInventoryRepository $productInventoryRepository,
        private CsvProductParser $csvProductParser
    ) {
    }

    public function createAndProcessTask(File $file): Task
    {
        // Create task
        $task = new Task();
        $task->setStatus(TaskStatus::IN_PROGRESS);

        $this->taskRepository->persist($task, true);

        try {
            // Process the CSV file
            $this->processCsvFile($file, $task);

            // Update task status to completed
            $task->setStatus(TaskStatus::COMPLETED);
            $this->addTaskMessage($task, 'CSV processing completed successfully', TaskMessageType::INFO);

        } catch (\Exception $e) {
            // Update task status to error
            $task->setStatus(TaskStatus::INCOMPLETE);
            $this->addTaskMessage($task, 'Error processing CSV: ' . $e->getMessage(), TaskMessageType::ERROR);
        }

        $this->taskRepository->persist($task, true);

        return $task;
    }

    /**
     * @throws UnavailableStream
     * @throws SyntaxError
     * @throws Exception
     */
    private function processCsvFile(File $file, Task $task): void
    {
        $this->addTaskMessage(
            $task,
            'Starting CSV file processing',
            TaskMessageType::INFO
        );

        $parsedData = $this->csvProductParser->parseFile($file->getPath());
        $products = $parsedData['products'];
        $inventories = $parsedData['inventories'];

        $this->addTaskMessage(
            $task,
            "Parsed " . count($products) . " products from CSV",
            TaskMessageType::INFO
        );

        // Save products to the database first
        foreach ($products as $product) {
            $this->productRepository->persist($product, false);
        }
        $this->productRepository->flush();

        // Then save inventories with product IDs
        foreach ($inventories as $inventoryData) {
            $inventory = new ProductInventory();
            $inventory->setProductId($inventoryData['product']->getId());
            $inventory->setPrice($inventoryData['price']);
            $inventory->setQuantity($inventoryData['quantity']);
            $this->productInventoryRepository->persist($inventory, false);
        }
        $this->productInventoryRepository->flush();

        $this->addTaskMessage($task, 'Products and inventories processed successfully', TaskMessageType::INFO);
    }

    private function addTaskMessage(Task $task, string $message, TaskMessageType $type): void
    {
        $taskMessage = new TaskMessage();
        $taskMessage->setMessage($message);
        $taskMessage->setType($type);
        $task->addTaskMessage($taskMessage);
    }
}
