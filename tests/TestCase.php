<?php

namespace ExampleCompany\Service\DataHub\App\Tests;

use Doctrine\Common\DataFixtures\Purger\ORMPurger;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class TestCase extends KernelTestCase
{
    protected ?EntityManagerInterface $entityManager = null;

    protected function setUp(): void
    {
        self::bootKernel();
        $this->entityManager = static::getContainer()->get('doctrine')->getManager();
    }

    protected function tearDown(): void
    {
        // Drop schema to clean up
        parent::tearDown();
        $this->truncateEntities();
        $this->entityManager->close();
        $this->entityManager = null;
    }

    private function truncateEntities(): void
    {
        $purger = new ORMPurger($this->entityManager);
        $purger->purge();
    }

}
