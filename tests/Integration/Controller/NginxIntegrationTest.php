<?php

namespace ExampleCompany\Service\DataHub\App\Tests\Integration\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\HttpFoundation\Response;

class NginxIntegrationTest extends WebTestCase
{
    public function testNginxHealthEndpoint(): void
    {
        $client = static::createClient();
        
        $client->request('GET', '/health');
        
        $this->assertEquals(Response::HTTP_OK, $client->getResponse()->getStatusCode());
        $this->assertEquals('healthy', trim($client->getResponse()->getContent()));
    }

    public function testNginxServesApiEndpoints(): void
    {
        $client = static::createClient();
        
        // Test that nginx properly routes API requests to Symfony
        $client->request('GET', '/api/products/list');
        
        $this->assertEquals(Response::HTTP_OK, $client->getResponse()->getStatusCode());
        $this->assertJson($client->getResponse()->getContent());
        
        $responseData = json_decode($client->getResponse()->getContent(), true);
        $this->assertArrayHasKey('products', $responseData);
        $this->assertArrayHasKey('count', $responseData);
    }

    public function testNginxHandlesNotFoundGracefully(): void
    {
        $client = static::createClient();
        
        // Test that nginx properly handles 404s
        $client->request('GET', '/non-existent-endpoint');
        
        $this->assertEquals(Response::HTTP_NOT_FOUND, $client->getResponse()->getStatusCode());
    }
} 