<?php

namespace ExampleCompany\Service\DataHub\App\Domain\Product\ProductIdentifier;

enum ProductIdentifierType: string
{
    case EAN = 'ean';
    case GTIN = 'gtin';
}
