<?php

namespace ExampleCompany\Service\DataHub\App\Domain;

interface IDataStreamClient
{
    public function openStream(): void;
    public function getDataStream(): \Iterator;
    public function closeStream(): void;
}
