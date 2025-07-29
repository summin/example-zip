<?php

namespace ExampleCompany\Service\DataHub\App\Domain\ProductInventory;

use ExampleCompany\Service\DataHub\App\Domain\ICommand;

readonly class ProductInventoryPriceUpdateCommand implements ICommand
{
    public function __construct(
        public int $productId,
        public float $price
    ){}
}
