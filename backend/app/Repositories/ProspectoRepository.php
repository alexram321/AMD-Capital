<?php

namespace App\Repositories;

use Illuminate\Support\Collection;

class ProspectoRepository extends JsonRepository
{
    protected string $file = 'prospectos';

    public function all(): Collection
    {
        return $this->read()->sortByDesc('id')->values();
    }

    public function find(int $id): ?array
    {
        return $this->read()->firstWhere('id', $id);
    }

    public function existsByNombre(string $nombre, ?int $excludeId = null): bool
    {
        return $this->read()
            ->when($excludeId !== null, fn($col) => $col->reject(fn($r) => $r['id'] === $excludeId))
            ->contains(fn($r) => mb_strtolower($r['nombre']) === mb_strtolower($nombre));
    }

    public function create(array $data): array
    {
        $records = $this->read();

        $prospecto = array_merge($data, [
            'id'       => $this->nextId(),
            'registro' => now()->format('Y-m-d H:i:s'),
        ]);

        $records->push($prospecto);
        $this->write($records);

        return $prospecto;
    }

    public function update(int $id, array $data): ?array
    {
        $records = $this->read();
        $index   = $records->search(fn($r) => $r['id'] === $id);

        if ($index === false) {
            return null;
        }

        $updated = array_merge($records[$index], $data);
        $records[$index] = $updated;

        $this->write($records);

        return $updated;
    }

    public function delete(int $id): bool
    {
        $records  = $this->read();
        $filtered = $records->reject(fn($r) => $r['id'] === $id);

        if ($filtered->count() === $records->count()) {
            return false;
        }

        $this->write($filtered);

        return true;
    }
}
