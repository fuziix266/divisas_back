<?php

namespace Api\Model;

use Laminas\Db\TableGateway\TableGatewayInterface;
use Laminas\Db\Sql\Select;

class TasaTable
{
    private TableGatewayInterface $tableGateway;

    public function __construct(TableGatewayInterface $tableGateway)
    {
        $this->tableGateway = $tableGateway;
    }

    public function getLatest(): ?array
    {
        $resultSet = $this->tableGateway->select(function (Select $select) {
            $select->order('id DESC')->limit(1);
        });

        $row = $resultSet->current();
        return $row ? $row->getArrayCopy() : null;
    }

    public function saveTasa(array $data): int
    {
        $set = [
            'valor_sol'       => $data['valor_sol'],
            'fecha_registro'  => $data['fecha_registro'] ?? date('Y-m-d H:i:s'),
            'device_id'       => $data['device_id'] ?? null,
        ];

        $this->tableGateway->insert($set);
        return (int) $this->tableGateway->getLastInsertValue();
    }
}
