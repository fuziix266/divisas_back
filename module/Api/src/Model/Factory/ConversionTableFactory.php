<?php

namespace Api\Model\Factory;

use Api\Model\ConversionTable;
use Api\Model\Conversion;
use Laminas\Db\Adapter\AdapterInterface;
use Laminas\Db\ResultSet\ResultSet;
use Laminas\Db\TableGateway\TableGateway;
use Laminas\ServiceManager\Factory\FactoryInterface;
use Psr\Container\ContainerInterface;

class ConversionTableFactory implements FactoryInterface
{
    public function __invoke(ContainerInterface $container, $requestedName, ?array $options = null): ConversionTable
    {
        $dbAdapter = $container->get(AdapterInterface::class);
        $resultSetPrototype = new ResultSet();
        $resultSetPrototype->setArrayObjectPrototype(new Conversion());
        $tableGateway = new TableGateway('conversiones', $dbAdapter, null, $resultSetPrototype);
        return new ConversionTable($tableGateway);
    }
}
