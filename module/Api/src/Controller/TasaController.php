<?php

namespace Api\Controller;

use Api\Model\TasaTable;
use Laminas\Mvc\Controller\AbstractRestfulController;
use Laminas\View\Model\JsonModel;

class TasaController extends AbstractRestfulController
{
    private TasaTable $tasaTable;

    public function __construct(TasaTable $tasaTable)
    {
        $this->tasaTable = $tasaTable;
    }

    public function getList(): JsonModel
    {
        $tasa = $this->tasaTable->getLatest();

        return new JsonModel([
            'success' => true,
            'data'    => $tasa,
        ]);
    }

    public function create($data): JsonModel
    {
        if (!isset($data['valor_sol'])) {
            return new JsonModel([
                'success' => false,
                'message' => 'valor_sol es requerido',
            ]);
        }

        $id = $this->tasaTable->saveTasa($data);

        return new JsonModel([
            'success' => true,
            'id'      => $id,
            'message' => 'Tasa registrada correctamente',
        ]);
    }
}
