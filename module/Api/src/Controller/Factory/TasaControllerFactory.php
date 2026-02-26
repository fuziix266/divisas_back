<?php

namespace Api\Controller\Factory;

use Api\Controller\TasaController;
use Api\Model\TasaTable;
use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class TasaControllerFactory implements FactoryInterface
{
    public function __invoke(ContainerInterface $container, $requestedName, ?array $options = null): TasaController
    {
        return new TasaController(
            $container->get(TasaTable::class)
        );
    }
}
