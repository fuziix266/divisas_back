<?php

namespace Api\Controller\Factory;

use Api\Controller\HistorialController;
use Api\Model\ConversionTable;
use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class HistorialControllerFactory implements FactoryInterface
{
    public function __invoke(ContainerInterface $container, $requestedName, ?array $options = null): HistorialController
    {
        return new HistorialController(
            $container->get(ConversionTable::class)
        );
    }
}
