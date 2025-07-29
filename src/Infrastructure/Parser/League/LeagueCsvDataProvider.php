<?php

namespace ExampleCompany\Service\DataHub\App\Infrastructure\Parser\League;

use ExampleCompany\Service\DataHub\App\Domain\IDataStreamClient;
use ExampleCompany\Service\DataHub\App\Domain\Product\Product;
use Generator;
use League\Csv\Exception;
use League\Csv\Reader;
use League\Csv\UnavailableStream;

class LeagueCsvDataProvider implements IDataStreamClient
{
    private Reader $csvReader;

    private string $path;

    private function __construct(){}

    /**
     * @throws UnavailableStream
     */
    public function openStream(): void
    {
        $this->csvReader = Reader::createFromPath($this->path, 'r');
    }

    /**
     * @throws Exception
     */
    public function getDataStream(): \Iterator
    {
        return $this->csvReader->getRecords();
    }

    public function closeStream(): void
    {
    }

    public static function createFromLocalPath(string $path): IDataStreamClient
    {
        $client = new self();
        $client->path = $path;
        return $client;
    }
}
