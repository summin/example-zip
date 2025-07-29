<?php

namespace ExampleCompany\Service\DataHub\App\Infrastructure\Repository;

use ExampleCompany\Service\DataHub\App\Domain\Task\ITaskRepository;
use ExampleCompany\Service\DataHub\App\Domain\Task\Task;

class TaskRepository extends BaseRepository implements ITaskRepository
{
    protected string $entityClassName = Task::class;
}
