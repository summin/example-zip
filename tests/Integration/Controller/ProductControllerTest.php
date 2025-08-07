<?php

namespace ExampleCompany\Service\DataHub\App\Tests\Integration\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

class ProductControllerTest extends WebTestCase
{
    public function testGetProductByIdEndpoint(): void
    {
        $client = static::createClient();
        
        // Test with non-existent ID
        $client->request('GET', '/api/products/999');
        
        $this->assertEquals(Response::HTTP_NOT_FOUND, $client->getResponse()->getStatusCode());
        $this->assertJson($client->getResponse()->getContent());
        
        $responseData = json_decode($client->getResponse()->getContent(), true);
        $this->assertArrayHasKey('error', $responseData);
        $this->assertEquals('Product not found', $responseData['error']);
    }

    public function testGetProductByIdentifierEndpoint(): void
    {
        $client = static::createClient();
        
        // Test with invalid identifier type
        $client->request('GET', '/api/products/identifier/invalid_type/test_value');
        
        $this->assertEquals(Response::HTTP_BAD_REQUEST, $client->getResponse()->getStatusCode());
        $this->assertJson($client->getResponse()->getContent());
        
        $responseData = json_decode($client->getResponse()->getContent(), true);
        $this->assertArrayHasKey('error', $responseData);
        $this->assertEquals('Invalid identifier type', $responseData['error']);
    }

    public function testSearchProductEndpoint(): void
    {
        $client = static::createClient();
        
        // Test without required identifier parameter
        $client->request('GET', '/api/products/search');
        
        $this->assertEquals(Response::HTTP_BAD_REQUEST, $client->getResponse()->getStatusCode());
        $this->assertJson($client->getResponse()->getContent());
        
        $responseData = json_decode($client->getResponse()->getContent(), true);
        $this->assertArrayHasKey('error', $responseData);
        $this->assertEquals('Identifier value is required', $responseData['error']);
    }

    public function testListProductsEndpoint(): void
    {
        $client = static::createClient();
        
        $client->request('GET', '/api/products/list');
        
        $this->assertEquals(Response::HTTP_OK, $client->getResponse()->getStatusCode());
        $this->assertJson($client->getResponse()->getContent());
        
        $responseData = json_decode($client->getResponse()->getContent(), true);
        $this->assertArrayHasKey('products', $responseData);
        $this->assertArrayHasKey('count', $responseData);
        $this->assertIsArray($responseData['products']);
        $this->assertIsInt($responseData['count']);
    }
} 