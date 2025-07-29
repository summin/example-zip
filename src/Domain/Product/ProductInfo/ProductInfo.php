<?php

namespace ExampleCompany\Service\DataHub\App\Domain\Product\ProductInfo;

use ExampleCompany\Service\DataHub\App\Domain\AbstractEntityIdentity;
use Doctrine\ORM\Mapping as ORM;
use ExampleCompany\Service\DataHub\App\Domain\Context\Language;
use ExampleCompany\Service\DataHub\App\Domain\Product\Product;

#[ORM\Entity]
class ProductInfo extends AbstractEntityIdentity
{
    #[ORM\ManyToOne(
        targetEntity: Product::class,
        inversedBy: 'product_info'
    )]
    #[ORM\JoinColumn(name: 'product_id', referencedColumnName: 'id')]
    private Product $product;

    #[ORM\Column]
    private string $title;

    #[ORM\Column]
    private string $description;

    #[ORM\Column(type: "string", columnDefinition: "ENUM('en', 'it', 'fr', 'de')")]
    private string $language;

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function getLanguage(): Language
    {
        return Language::from($this->language);
    }

    public function setLanguage(Language $language): void
    {
        $this->language = $language->value;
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
