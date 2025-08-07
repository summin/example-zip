<?php

namespace ExampleCompany\Service\DataHub\App\Controller;

use ExampleCompany\Service\DataHub\App\Application\Product\ProductService;
use ExampleCompany\Service\DataHub\App\Domain\Product\Product;
use ExampleCompany\Service\DataHub\App\Domain\Product\ProductIdentifier\ProductIdentifierType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/api/products')]
class ProductController extends AbstractController
{
    public function __construct(
        private readonly ProductService $productService
    ) {
    }

    #[Route('/{id}', name: 'api_product_get_by_id', methods: ['GET'])]
    public function getById(int $id): JsonResponse
    {
        try {
            $product = $this->productService->get($id);
            
            if (!$product) {
                return $this->json(['error' => 'Product not found'], Response::HTTP_NOT_FOUND);
            }

            return $this->json($this->serializeProduct($product));
        } catch (\Exception $e) {
            return $this->json(['error' => 'Internal server error'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    #[Route('/identifier/{type}/{value}', name: 'api_product_get_by_identifier', methods: ['GET'])]
    public function getByIdentifier(string $type, string $value): JsonResponse
    {
        try {
            // Validate identifier type
            if (!in_array($type, array_column(ProductIdentifierType::cases(), 'value'))) {
                return $this->json(['error' => 'Invalid identifier type'], Response::HTTP_BAD_REQUEST);
            }

            $product = $this->productService->findByIdentifier($value, $type);
            
            if (!$product) {
                return $this->json(['error' => 'Product not found'], Response::HTTP_NOT_FOUND);
            }

            return $this->json($this->serializeProduct($product));
        } catch (\Exception $e) {
            return $this->json(['error' => 'Internal server error'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    #[Route('/search', name: 'api_product_search', methods: ['GET'])]
    public function search(Request $request): JsonResponse
    {
        try {
            $identifierValue = $request->query->get('identifier');
            $identifierType = $request->query->get('type');

            if (!$identifierValue) {
                return $this->json(['error' => 'Identifier value is required'], Response::HTTP_BAD_REQUEST);
            }

            if ($identifierType && !in_array($identifierType, array_column(ProductIdentifierType::cases(), 'value'))) {
                return $this->json(['error' => 'Invalid identifier type'], Response::HTTP_BAD_REQUEST);
            }

            if ($identifierType) {
                $product = $this->productService->findByIdentifier($identifierValue, $identifierType);
            } else {
                // Use repository method to find by any identifier value
                $product = $this->productService->findByAnyIdentifierValue($identifierValue);
            }

            if (!$product) {
                return $this->json(['error' => 'Product not found'], Response::HTTP_NOT_FOUND);
            }

            return $this->json($this->serializeProduct($product));
        } catch (\Exception $e) {
            return $this->json(['error' => 'Internal server error'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    #[Route('/list', name: 'api_product_list', methods: ['GET'])]
    public function list(): JsonResponse
    {
        try {
            $products = $this->productService->findAllWithIdentifiers();
            
            $serializedProducts = array_map(
                fn(Product $product) => $this->serializeProduct($product),
                $products
            );

            return $this->json([
                'products' => $serializedProducts,
                'count' => count($serializedProducts)
            ]);
        } catch (\Exception $e) {
            return $this->json(['error' => 'Internal server error'], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    private function serializeProduct(Product $product): array
    {
        $productData = [
            'id' => $product->getId(),
            'createdAt' => $product->getCreatedAt()?->format('Y-m-d H:i:s'),
            'updatedAt' => $product->getUpdatedAt()?->format('Y-m-d H:i:s'),
            'productInfos' => [],
            'productIdentifiers' => [],
            'productResources' => []
        ];

        // Serialize ProductInfo
        foreach ($product->getProductInfos() as $productInfo) {
            $productData['productInfos'][] = [
                'id' => $productInfo->getId(),
                'name' => $productInfo->getName(),
                'description' => $productInfo->getDescription(),
                'language' => $productInfo->getLanguage()->value,
                'createdAt' => $productInfo->getCreatedAt()?->format('Y-m-d H:i:s'),
                'updatedAt' => $productInfo->getUpdatedAt()?->format('Y-m-d H:i:s')
            ];
        }

        // Serialize ProductIdentifier
        foreach ($product->getProductIdentifiers() as $identifier) {
            $productData['productIdentifiers'][] = [
                'id' => $identifier->getId(),
                'value' => $identifier->getValue(),
                'type' => $identifier->getType()->value,
                'createdAt' => $identifier->getCreatedAt()?->format('Y-m-d H:i:s'),
                'updatedAt' => $identifier->getUpdatedAt()?->format('Y-m-d H:i:s')
            ];
        }

        // Serialize ProductResource
        foreach ($product->getProductResources() as $resource) {
            $productData['productResources'][] = [
                'id' => $resource->getId(),
                'url' => $resource->getUrl(),
                'type' => $resource->getType()->value,
                'locationType' => $resource->getLocationType()->value,
                'createdAt' => $resource->getCreatedAt()?->format('Y-m-d H:i:s'),
                'updatedAt' => $resource->getUpdatedAt()?->format('Y-m-d H:i:s')
            ];
        }

        return $productData;
    }
} 