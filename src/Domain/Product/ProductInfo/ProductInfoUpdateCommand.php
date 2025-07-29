<?php

namespace ExampleCompany\Service\DataHub\App\Domain\Product\ProductInfo;

use ExampleCompany\Service\DataHub\App\Domain\Context\Language;
use ExampleCompany\Service\DataHub\App\Domain\ICommand;

readonly class ProductInfoUpdateCommand implements ICommand
{
    public function __construct(
        public int      $productId,
        public Language $language,
        public ?string  $productTitle,
        public ?string  $productDescription,
    ){}
}
