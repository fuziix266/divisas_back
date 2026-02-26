<?php

namespace Api\Model;

class Conversion
{
    public ?int $id = null;
    public float $monto_soles;
    public float $monto_pesos;
    public float $tasa_usada;
    public ?string $nota;
    public string $fecha;
    public ?string $device_id;
    public ?string $created_at;

    public function exchangeArray(array $data): void
    {
        $this->id          = $data['id'] ?? null;
        $this->monto_soles = (float) ($data['monto_soles'] ?? 0);
        $this->monto_pesos = (float) ($data['monto_pesos'] ?? 0);
        $this->tasa_usada  = (float) ($data['tasa_usada'] ?? 0);
        $this->nota        = $data['nota'] ?? null;
        $this->fecha       = $data['fecha'] ?? date('Y-m-d H:i:s');
        $this->device_id   = $data['device_id'] ?? null;
        $this->created_at  = $data['created_at'] ?? null;
    }

    public function getArrayCopy(): array
    {
        return [
            'id'          => $this->id,
            'monto_soles' => $this->monto_soles,
            'monto_pesos' => $this->monto_pesos,
            'tasa_usada'  => $this->tasa_usada,
            'nota'        => $this->nota,
            'fecha'       => $this->fecha,
            'device_id'   => $this->device_id,
            'created_at'  => $this->created_at,
        ];
    }
}
