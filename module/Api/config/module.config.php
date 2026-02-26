<?php

namespace Api;

use Laminas\Router\Http\Segment;
use Laminas\ServiceManager\Factory\InvokableFactory;

return [
    'router' => [
        'routes' => [
            'api-sync' => [
                'type'    => Segment::class,
                'options' => [
                    'route'    => '/api/sync',
                    'defaults' => [
                        'controller' => Controller\SyncController::class,
                    ],
                ],
            ],
            'api-historial' => [
                'type'    => Segment::class,
                'options' => [
                    'route'    => '/api/historial[/:device_id]',
                    'defaults' => [
                        'controller' => Controller\HistorialController::class,
                    ],
                    'constraints' => [
                        'device_id' => '[a-zA-Z0-9_-]+',
                    ],
                ],
            ],
            'api-tasa' => [
                'type'    => Segment::class,
                'options' => [
                    'route'    => '/api/tasa[/:id]',
                    'defaults' => [
                        'controller' => Controller\TasaController::class,
                    ],
                    'constraints' => [
                        'id' => '[0-9]+',
                    ],
                ],
            ],
        ],
    ],
    'controllers' => [
        'factories' => [
            Controller\SyncController::class      => Controller\Factory\SyncControllerFactory::class,
            Controller\HistorialController::class  => Controller\Factory\HistorialControllerFactory::class,
            Controller\TasaController::class       => Controller\Factory\TasaControllerFactory::class,
        ],
    ],
    'service_manager' => [
        'factories' => [
            Model\ConversionTable::class => Model\Factory\ConversionTableFactory::class,
            Model\TasaTable::class       => Model\Factory\TasaTableFactory::class,
        ],
    ],
    'view_manager' => [
        'strategies' => [
            'ViewJsonStrategy',
        ],
    ],
];
