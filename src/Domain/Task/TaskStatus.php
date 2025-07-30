<?php

namespace ExampleCompany\Service\DataHub\App\Domain\Task;

enum TaskStatus: string
{
    case IN_PROGRESS = 'in_progress';
    case INCOMPLETE = 'incomplete';
    case COMPLETED = 'completed';
}
