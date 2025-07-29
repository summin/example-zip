<?php

namespace ExampleCompany\Service\DataHub\App\Domain\Product;

use ExampleCompany\Service\DataHub\App\Domain\ICommand;
use ExampleCompany\Service\DataHub\App\Domain\Product\ProductIdentifier\ProductIdentifier;
use ExampleCompany\Service\DataHub\App\Domain\Product\ProductInfo\ProductInfo;
use ExampleCompany\Service\DataHub\App\Domain\Product\ProductResource\ProductResource;

readonly class ProductCreateCommand implements ICommand
{
    public function __construct(
        public ProductIdentifier $productIdentifier,
        public ProductInfo $productInfo,
        public ?ProductResource $productResource,
    ){}
}
