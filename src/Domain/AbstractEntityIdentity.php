<?php

namespace ExampleCompany\Service\DataHub\App\Domain;

use Doctrine\ORM\Mapping as ORM;

#[ORM\MappedSuperclass]
abstract class AbstractEntityIdentity
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    protected int | null $id = null;

    public function getId(): ?int
    {
        return $this->id;
    }
}
