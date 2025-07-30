<?php

namespace ExampleCompany\Service\DataHub\App\Domain\ProductInventory;

use ExampleCompany\Service\DataHub\App\Domain\IAggregate;
use ExampleCompany\Service\DataHub\App\Domain\ICommand;
use ExampleCompany\Service\DataHub\App\Domain\AbstractEntityIdentity;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class ProductInventory extends AbstractEntityIdentity implements IAggregate
{
    #[ORM\Column]
    private int $productId;

    #[ORM\Column]
    private float $price;

    #[ORM\Column]
    private int $quantity;

    public function getProductId(): int
    {
        return $this->productId;
    }

    public function setProductId(int $productId): void
    {
        $this->productId = $productId;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function setPrice(float $price): void
    {
        $this->price = $price;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function setQuantity(int $quantity): void
    {
        $this->quantity = $quantity;
    }

    public function handle(
        ICommand $command
    ): void
    {
        switch ($command::class) {
            case ProductInventoryPriceUpdateCommand::class:
                $this->price = $command->price;
                break;
            case ProductInventoryQuantityUpdateCommand::class:
                $this->quantity = $command->quantity;
                break;
        }
    }
}
