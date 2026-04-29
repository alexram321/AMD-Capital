<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProspectoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->resource['id'],
            'folio'       => str_pad($this->resource['id'], 5, '0', STR_PAD_LEFT),
            'nombre'      => $this->resource['nombre'],
            'telefono'    => $this->resource['telefono'],
            'direccion'   => $this->resource['direccion'] ?? '',
            'ciudad_id'   => $this->resource['ciudad_id'],
            'estado_id'   => $this->resource['estado_id'],
            'referencia'  => $this->resource['referencia'] ?? '',
            'email'       => $this->resource['email'] ?? '',
            'equipo_id'   => $this->resource['equipo_id'] ?? null,
            'plazo_id'    => $this->resource['plazo_id'],
            'apertura'    => $this->resource['apertura'],
            'enganche'    => $this->resource['enganche'],
            'total_equipo'=> $this->resource['total_equipo'],
            'registro'    => $this->resource['registro'],
        ];
    }
}
