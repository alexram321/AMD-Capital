<?php

namespace App\Repositories;

use Illuminate\Support\Collection;

class CatalogRepository extends JsonRepository
{
    public function forFile(string $file): Collection
    {
        $this->file = $file;

        return $this->read()->sortBy('descripcion')->values();
    }

    public function ciudadesByEstado(string $cEstado): Collection
    {
        $this->file = 'ciudades';

        return $this->read()
            ->filter(fn($c) => $c['c_estado'] === $cEstado)
            ->sortBy('descripcion')
            ->values();
    }
}
