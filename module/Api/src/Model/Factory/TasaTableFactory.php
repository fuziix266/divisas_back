<?php

namespace Api\Model\Factory;

use Api\Model\TasaTable;
use Api\Model\Tasa;
use Laminas\Db\Adapter\AdapterInterface;
use Laminas\Db\ResultSet\ResultSet;
use Laminas\Db\TableGateway\TableGateway;
use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class TasaTableFactory implements FactoryInterface
{
    public function __invoke(ContainerInterface $container, $requestedName, ?array $options = null): TasaTable
    {
        $dbAdapter = $container->get(AdapterInterface::class);
        $resultSetPrototype = new ResultSet();
        $resultSetPrototype->setArrayObjectPrototype(new Tasa());
        $tableGateway = new TableGateway('tasas_cambio', $dbAdapter, null, $resultSetPrototype);
        return new TasaTable($tableGateway);
    }
}
