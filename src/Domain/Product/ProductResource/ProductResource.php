<?php

namespace ExampleCompany\Service\DataHub\App\Domain\Product\ProductResource;

use Doctrine\ORM\Mapping as ORM;
use ExampleCompany\Service\DataHub\App\Domain\AbstractEntityIdentity;
use ExampleCompany\Service\DataHub\App\Domain\ICommand;
use ExampleCompany\Service\DataHub\App\Domain\Product\Product;
use ExampleCompany\Service\DataHub\App\Domain\Product\ProductResource\ProductResourceUpdateCommand;
use ExampleCompany\Service\DataHub\App\Domain\Product\ProductResource\ProductResourceType;
use ExampleCompany\Service\DataHub\App\Domain\Product\ProductResource\ProductResourceLocationType;

#[ORM\Entity]
class ProductResource extends AbstractEntityIdentity
{
    #[ORM\ManyToOne(
        targetEntity: Product::class,
        inversedBy: 'productResources'
    )]
    #[ORM\JoinColumn(name: 'product_id', referencedColumnName: 'id')]
    private Product $product;

    #[ORM\Column(type: "string", columnDefinition: "ENUM('image')")]
    private string $type;

    #[ORM\Column(type: "string", columnDefinition: "ENUM('url')")]
    private string $locationType;

    #[ORM\Column]
    private string $location;

    public function getType(): ProductResourceType
    {
        return ProductResourceType::from($this->type);
    }

    public function getLocationType(): ProductResourceLocationType
    {
        return ProductResourceLocationType::from($this->locationType);
    }

    public function getLocation(): string
    {
        return $this->location;
    }

    public function setType(ProductResourceType $type): void
    {
        $this->type = $type->value;
    }

    public function setLocationType(ProductResourceLocationType $locationType): void
    {
        $this->locationType = $locationType->value;
    }

    public function setLocation(string $location): void
    {
        $this->location = $location;
    }

    public function getProduct(): Product
    {
        return $this->product;
    }

    public function setProduct(Product $product): void
    {
        $this->product = $product;
    }
}
