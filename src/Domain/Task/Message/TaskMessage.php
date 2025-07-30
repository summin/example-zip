<?php

namespace ExampleCompany\Service\DataHub\App\Domain\Task\Message;

use Doctrine\ORM\Mapping as ORM;
use ExampleCompany\Service\DataHub\App\Domain\AbstractEntityIdentity;
use ExampleCompany\Service\DataHub\App\Domain\AbstractEntity;
use ExampleCompany\Service\DataHub\App\Domain\ICommand;
use ExampleCompany\Service\DataHub\App\Domain\Task\Task;

#[ORM\Entity]
class TaskMessage extends AbstractEntity
{
    #[ORM\Column]
    private string $message;

    #[ORM\Column(type: "string", columnDefinition: "ENUM('error', 'info', 'warning')")]
    private string $type;

    #[ORM\ManyToOne(targetEntity: Task::class, inversedBy: 'taskMessages')]
    #[ORM\JoinColumn(name: 'task_id', referencedColumnName: 'id')]
    private Task $task;

    public function getMessage(): string
    {
        return $this->message;
    }

    public function setMessage(string $message): void
    {
        $this->message = $message;
    }

    public function getType(): TaskMessageType
    {
        return TaskMessageType::from($this->type);
    }

    public function setType(TaskMessageType $type): void
    {
        $this->type = $type->value;
    }

    public function getTask(): Task
    {
        return $this->task;
    }

    public function setTask(Task $task): void
    {
        $this->task = $task;
    }
}
