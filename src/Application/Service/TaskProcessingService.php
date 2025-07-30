<?php

namespace ExampleCompany\Service\DataHub\App\Application\Service;

use ExampleCompany\Service\DataHub\App\Domain\File\File;
use ExampleCompany\Service\DataHub\App\Domain\Task\Task;
use ExampleCompany\Service\DataHub\App\Domain\Task\TaskStatus;
use ExampleCompany\Service\DataHub\App\Domain\Task\Message\TaskMessage;
use ExampleCompany\Service\DataHub\App\Domain\Task\Message\TaskMessageType;
use ExampleCompany\Service\DataHub\App\Infrastructure\Repository\TaskRepository;
use ExampleCompany\Service\DataHub\App\Infrastructure\Repository\ProductRepository;
use ExampleCompany\Service\DataHub\App\Application\Parser\CsvProductParser;
use League\Csv\Exception;
use League\Csv\SyntaxError;
use League\Csv\UnavailableStream;

class TaskProcessingService
{
    public function __construct(
        private TaskRepository $taskRepository,
        private ProductRepository $productRepository,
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

        $products = $this->csvProductParser->parseFile($file->getPath());

        $this->addTaskMessage(
            $task,
            "Parsed " . count($products) . " products from CSV",
            TaskMessageType::INFO
        );

        // Save products to the database
        foreach ($products as $product) {
            $this->productRepository->persist($product, false);
        }
        $this->productRepository->flush();

        $this->addTaskMessage($task, 'Products processed successfully', TaskMessageType::INFO);
    }

    private function addTaskMessage(Task $task, string $message, TaskMessageType $type): void
    {
        $taskMessage = new TaskMessage();
        $taskMessage->setMessage($message);
        $taskMessage->setType($type);
        $task->addTaskMessage($taskMessage);
    }
}
