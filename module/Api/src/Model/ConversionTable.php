<?php

namespace Api\Model;

use Laminas\Db\TableGateway\TableGatewayInterface;
use Laminas\Db\Sql\Select;

class ConversionTable
{
    private TableGatewayInterface $tableGateway;

    public function __construct(TableGatewayInterface $tableGateway)
    {
        $this->tableGateway = $tableGateway;
    }

    public function fetchAll(?string $deviceId = null): array
    {
        $resultSet = $this->tableGateway->select(function (Select $select) use ($deviceId) {
            if ($deviceId) {
                $select->where(['device_id' => $deviceId]);
            }
            $select->order('fecha DESC');
        });

        $data = [];
        foreach ($resultSet as $row) {
            $data[] = $row->getArrayCopy();
        }
        return $data;
    }

    public function saveConversion(array $data): int
    {
        $set = [
            'monto_soles' => $data['monto_soles'],
            'monto_pesos' => $data['monto_pesos'],
            'tasa_usada'  => $data['tasa_usada'],
            'nota'        => $data['nota'] ?? null,
            'fecha'       => $data['fecha'],
            'device_id'   => $data['device_id'] ?? null,
        ];

        $this->tableGateway->insert($set);
        return (int) $this->tableGateway->getLastInsertValue();
    }

    public function syncConversiones(array $conversiones, ?string $deviceId = null): int
    {
        $count = 0;
        foreach ($conversiones as $conv) {
            $conv['device_id'] = $deviceId;
            $this->saveConversion($conv);
            $count++;
        }
        return $count;
    }
}
