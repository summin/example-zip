<?php

namespace ExampleCompany\Service\DataHub\App\Domain\Task\Message;

enum TaskMessageType: string
{
    case INFO = 'info';
    case WARNING = 'warning';
    case ERROR = 'error';
}
