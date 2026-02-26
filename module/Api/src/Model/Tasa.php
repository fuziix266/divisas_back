<?php

namespace Api\Model;

class Tasa
{
    public ?int $id = null;
    public float $valor_sol;
    public string $fecha_registro;
    public ?string $device_id;

    public function exchangeArray(array $data): void
    {
        $this->id              = $data['id'] ?? null;
        $this->valor_sol       = (float) ($data['valor_sol'] ?? 0);
        $this->fecha_registro  = $data['fecha_registro'] ?? date('Y-m-d H:i:s');
        $this->device_id       = $data['device_id'] ?? null;
    }

    public function getArrayCopy(): array
    {
        return [
            'id'              => $this->id,
            'valor_sol'       => $this->valor_sol,
            'fecha_registro'  => $this->fecha_registro,
            'device_id'       => $this->device_id,
        ];
    }
}
