<?php

namespace Api\Controller\Factory;

use Api\Controller\SyncController;
use Api\Model\ConversionTable;
use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class SyncControllerFactory implements FactoryInterface
{
    public function __invoke(ContainerInterface $container, $requestedName, ?array $options = null): SyncController
    {
        return new SyncController(
            $container->get(ConversionTable::class)
        );
    }
}
