<?php

namespace Api\Controller;

use Api\Model\ConversionTable;
use Laminas\Mvc\Controller\AbstractRestfulController;
use Laminas\View\Model\JsonModel;

class SyncController extends AbstractRestfulController
{
    private ConversionTable $conversionTable;

    public function __construct(ConversionTable $conversionTable)
    {
        $this->conversionTable = $conversionTable;
    }

    public function create($data): JsonModel
    {
        $conversiones = $data['conversiones'] ?? [];
        $deviceId = $data['device_id'] ?? null;

        if (empty($conversiones)) {
            return new JsonModel([
                'success' => false,
                'message' => 'No hay conversiones para sincronizar',
            ]);
        }

        $count = $this->conversionTable->syncConversiones($conversiones, $deviceId);

        return new JsonModel([
            'success' => true,
            'message' => "$count conversiones sincronizadas",
            'count'   => $count,
        ]);
    }
}
