<?php

namespace ExampleCompany\Service\DataHub\App\Application\Product\ProductDataImport\Parser;


use ExampleCompany\Service\DataHub\App\Domain\ProductDataImport\Generic\IProductBulkUpdateStream;
use ExampleCompany\Service\DataHub\App\Domain\ProductDataImport\Generic\ProductBulkUpdateCommand;
use ExampleCompany\Service\DataHub\App\Infrastructure\Parser\League\LeagueCsvDataProvider;

class CsvProductBulkUpdate implements IProductBulkUpdateStream
{
    public function __construct(
        LeagueCsvDataProvider $parser,

    ){}

    public function next(): ?ProductBulkUpdateCommand
    {
        // TODO: Implement getNextBatch() method.
    }

    public function setStream($stream)
    {
        // TODO: Implement setStream() method.
    }
}
