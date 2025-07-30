<?php

namespace ExampleCompany\Service\DataHub\App\Domain\File;

use ExampleCompany\Service\DataHub\App\Domain\AbstractEntity;
use Doctrine\ORM\Mapping as ORM;
use ExampleCompany\Service\DataHub\App\Domain\IAggregate;
use ExampleCompany\Service\DataHub\App\Domain\ICommand;

#[ORM\Entity]
class File extends AbstractEntity implements IAggregate
{
    #[ORM\Column]
    private string $name;

    #[ORM\Column]
    private string $path;

    #[ORM\Column(type: "string", columnDefinition: "ENUM('fs', 's3')")]
    private string $storageType;

    #[ORM\Column(type: "string", columnDefinition: "ENUM('csv', 'json')")]
    private string $dataType;

    public function getName(): string
    {
        return $this->name;
    }

    public function getPath(): string
    {
        return $this->path;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function setPath(string $path): void
    {
        $this->path = $path;
    }

    public function getStorageType(): FileStorageType
    {
        return FileStorageType::from($this->storageType);
    }

    public function setStorageType(FileStorageType $storageType): void
    {
        $this->storageType = $storageType->value;
    }
    public function getDataType(): FileDataType
    {
        return FileDataType::from($this->dataType);
    }

    public function setDataType(FileDataType $dataType): void
    {
        $this->dataType = $dataType->value;
    }

    function handle(ICommand $command)
    {

    }
}
