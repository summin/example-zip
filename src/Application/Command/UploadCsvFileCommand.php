<?php

namespace ExampleCompany\Service\DataHub\App\Application\Command;

use ExampleCompany\Service\DataHub\App\Application\Service\FileUpload\FileUploadService;
use ExampleCompany\Service\DataHub\App\Application\Service\FileUpload\FileUploadTaskProcessingService;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

class UploadCsvFileCommand extends Command
{
    protected static $defaultName = 'app:upload-csv-file';
    protected static $defaultDescription = 'Upload and process a CSV file';

    public static function getDefaultName(): string
    {
        return 'app:upload-csv-file';
    }

    public static function getDefaultDescription(): string
    {
        return 'Upload and process a CSV file';
    }

    public function __construct(
        private FileUploadService $fileUploadService,
        private FileUploadTaskProcessingService $taskProcessingService
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->addArgument(
                'file',
                InputArgument::REQUIRED,
                'Path to the CSV file'
            )
            ->addArgument(
                'description',
                InputArgument::OPTIONAL,
                'Description of the upload',
                'CSV Import'
            )
            ->setHelp('This command uploads a CSV file and processes it');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);
        $filePath = $input->getArgument('file');
        $description = $input->getArgument('description');

        if (!file_exists($filePath)) {
            $io->error("File not found: $filePath");
            return Command::FAILURE;
        }

        try {
            $io->info("Starting CSV file upload and processing...");

            // Step 1: Upload and save file
            $file = $this->fileUploadService->uploadFile($filePath, $description);
            $io->info("File uploaded successfully: " . $file->getName());

            // Step 2: Create and process task
            $task = $this->taskProcessingService->createAndProcessTask($file);
            $io->info("Task created and processed: " . $task->getId());

            $io->success("CSV file processing completed successfully!");
            return Command::SUCCESS;

        } catch (\Exception $e) {
            $io->error("Error processing file: " . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
