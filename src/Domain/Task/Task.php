<?php

namespace ExampleCompany\Service\DataHub\App\Domain\Task;

use Doctrine\ORM\Mapping as ORM;
use ExampleCompany\Service\DataHub\App\Domain\AbstractEntity;
use ExampleCompany\Service\DataHub\App\Domain\IAggregate;
use ExampleCompany\Service\DataHub\App\Domain\ICommand;
use ExampleCompany\Service\DataHub\App\Domain\Task\Message\TaskMessage;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

#[ORM\Entity]
class Task extends AbstractEntity implements IAggregate
{
    public function __construct()
    {
        $this->taskMessages = new ArrayCollection();
    }

    #[ORM\Column(
        type: "string",
        columnDefinition: "ENUM('in_progress', 'incomplete', 'completed')"
    )]
    private string $status;

    #[ORM\OneToMany(
        mappedBy: 'task',
        targetEntity: TaskMessage::class,
        cascade: ['persist', 'remove']
    )]
    private Collection $taskMessages;

    public function getStatus(): TaskStatus
    {
        return TaskStatus::from($this->status);
    }

    public function setStatus(TaskStatus $status): void
    {
        $this->status = $status->value;
    }

    public function addTaskMessage(TaskMessage $taskMessage): void
    {
        if (!$this->taskMessages->contains($taskMessage)) {
            $this->taskMessages->add($taskMessage);
            $taskMessage->setTask($this);
        }
    }

    /**
     * @return Collection<TaskMessage>
     */
    public function getTaskMessages(): Collection
    {
        return $this->taskMessages;
    }

    function handle(ICommand $command)
    {
    }
}
