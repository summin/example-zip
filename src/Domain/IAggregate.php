<?php

namespace ExampleCompany\Service\DataHub\App\Domain;

interface IAggregate
{
    public function handle(ICommand $command);
}
