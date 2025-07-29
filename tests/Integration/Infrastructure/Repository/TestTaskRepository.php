<?php

namespace ExampleCompany\Service\DataHub\App\Tests\Integration\Infrastructure\Repository;

use ExampleCompany\Service\DataHub\App\Domain\Task\Message\TaskMessage;
use ExampleCompany\Service\DataHub\App\Domain\Task\Message\TaskMessageType;
use ExampleCompany\Service\DataHub\App\Domain\Task\Task;
use ExampleCompany\Service\DataHub\App\Infrastructure\Repository\Exception\BaseRepositoryEntityClassNameMissingException;
use ExampleCompany\Service\DataHub\App\Infrastructure\Repository\TaskRepository;
use ExampleCompany\Service\DataHub\App\Tests\TestCase;

class TestTaskRepository extends TestCase
{
    private TaskRepository $repo;

    /**
     * @throws BaseRepositoryEntityClassNameMissingException
     */
    public function setUp(): void
    {
        parent::setUp();
        $this->repo = new TaskRepository($this->entityManager);
    }

    public function testTaskAndMessagesRelations(): void
    {
        $task = new Task();
        $taskMessage1 = new TaskMessage();
        $taskMessage1->setType(TaskMessageType::INFO);
        $taskMessage1->setMessage('Task message 1');

        $taskMessage2 = new TaskMessage();
        $taskMessage2->setType(TaskMessageType::ERROR);
        $taskMessage2->setMessage('Task message 2');


        $task->addTaskMessage($taskMessage1);
        $task->addTaskMessage($taskMessage2);

        $this->repo->persist($task, true);

        $taskRequeried = $this->repo->find($task->getId());

        $taskRequeried->getTaskMessages();

        $this->assertCount(2, $taskRequeried->getTaskMessages());
        $this->assertInstanceOf(TaskMessage::class, $taskRequeried->getTaskMessages()[0]);
        $this->assertEquals(
            TaskMessageType::INFO,
            $taskRequeried->getTaskMessages()[0]->getType()
        );
        $this->assertEquals(
            'Task message 1',
            $taskRequeried->getTaskMessages()[0]->getMessage()
        );

    }
}
