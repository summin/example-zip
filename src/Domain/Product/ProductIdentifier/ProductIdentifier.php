<?php

namespace ExampleCompany\Service\DataHub\App\Domain\Product\ProductIdentifier;

use Doctrine\ORM\Mapping as ORM;
use ExampleCompany\Service\DataHub\App\Domain\AbstractEntityIdentity;
use ExampleCompany\Service\DataHub\App\Domain\ICommand;
use ExampleCompany\Service\DataHub\App\Domain\Product\Product;

#[ORM\Entity]
class ProductIdentifier extends AbstractEntityIdentity
{
    #[ORM\ManyToOne(
        targetEntity: Product::class,
        inversedBy: 'productIdentifiers'
    )]
    #[ORM\JoinColumn(name: 'product_id', referencedColumnName: 'id')]
    private ?Product $product = null;

    #[ORM\Column(type: "string", columnDefinition: "ENUM('ean', 'gtin')")]
    private string $type;

    #[ORM\Column]
    private string $value;

    public function getType(): ProductIdentifierType
    {
        return ProductIdentifierType::from($this->type);
    }

    public function setType(ProductIdentifierType $type): void
    {
        $this->type = $type->value;
    }

    public function getValue(): string
    {
        return $this->value;
    }

    public function setValue(string $value): void
    {
        $this->value = $value;
    }

    public function getProduct(): ?Product
    {
        return $this->product;
    }

    public function setProduct(?Product $product): void
    {
        $this->product = $product;
    }
}
