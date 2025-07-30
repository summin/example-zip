<?php

namespace ExampleCompany\Service\DataHub\App\Domain\Product;

use Doctrine\ORM\Mapping as ORM;
use ExampleCompany\Service\DataHub\App\Domain\AbstractEntity;
use ExampleCompany\Service\DataHub\App\Domain\IAggregate;
use ExampleCompany\Service\DataHub\App\Domain\ICommand;
use ExampleCompany\Service\DataHub\App\Domain\Product\ProductInfo\ProductInfo;
use ExampleCompany\Service\DataHub\App\Domain\Product\ProductIdentifier\ProductIdentifier;
use ExampleCompany\Service\DataHub\App\Domain\Product\ProductResource\ProductResource;
use ExampleCompany\Service\DataHub\App\Domain\Product\ProductCreateCommand;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

#[ORM\Entity]
class Product extends AbstractEntity implements IAggregate
{


    #[ORM\OneToMany(
        mappedBy: 'product',
        targetEntity: ProductInfo::class,
        cascade: ['persist', 'remove']
    )]
    private Collection $productInfos;

    #[ORM\OneToMany(
        mappedBy: 'product',
        targetEntity: ProductIdentifier::class,
        cascade: ['persist', 'remove']
    )]
    private Collection $productIdentifiers;

    #[ORM\OneToMany(
        mappedBy: 'product',
        targetEntity: ProductResource::class,
        cascade: ['persist', 'remove']
    )]
    private Collection $productResources;

    public function __construct()
    {
        $this->productIdentifiers = new ArrayCollection();
        $this->productResources = new ArrayCollection();
        $this->productInfos = new ArrayCollection();
    }

    public function getProductInfos(): Collection
    {
        return $this->productInfos;
    }

    public function addProductInfo(ProductInfo $productInfo): void
    {
        if (!$this->productInfos->contains($productInfo)) {
            $this->productInfos->add($productInfo);
            $productInfo->setProduct($this);
        }
    }

    /**
     * @return Collection<ProductIdentifier>
     */
    public function getProductIdentifiers(): Collection
    {
        return $this->productIdentifiers;
    }


    public function addProductIdentifier(ProductIdentifier $productIdentifier): void
    {
        if (!$this->productIdentifiers->contains($productIdentifier)) {
            $this->productIdentifiers->add($productIdentifier);
            $productIdentifier->setProduct($this);
        }
    }

    /**
     * @return Collection<ProductResource>
     */
    public function getProductResources(): Collection
    {
        return $this->productResources;
    }

    public function addProductResource(ProductResource $productResource): void
    {
        if (!$this->productResources->contains($productResource)) {
            $this->productResources->add($productResource);
            $productResource->setProduct($this);
        }
    }



    function handle(ICommand $command): void
    {
        if ($command::class === ProductCreateCommand::class) {
            $this->productInfos->add($command->productInfo);
            $this->productResources->add($command->productResource);
            $this->productIdentifiers->add($command->productIdentifier);
        }
    }
}
