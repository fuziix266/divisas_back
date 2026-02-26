<?php

namespace Api\Controller;

use Api\Model\ConversionTable;
use Laminas\Mvc\Controller\AbstractRestfulController;
use Laminas\View\Model\JsonModel;

class HistorialController extends AbstractRestfulController
{
    private ConversionTable $conversionTable;

    public function __construct(ConversionTable $conversionTable)
    {
        $this->conversionTable = $conversionTable;
    }

    public function getList(): JsonModel
    {
        $deviceId = $this->params()->fromRoute('device_id');
        $data = $this->conversionTable->fetchAll($deviceId);

        return new JsonModel([
            'success' => true,
            'data'    => $data,
            'count'   => count($data),
        ]);
    }
}
