<?php

namespace App\Repositories;

use Illuminate\Support\Collection;

abstract class JsonRepository
{
    protected string $file;

    protected function path(): string
    {
        return database_path("json/{$this->file}.json");
    }

    protected function read(): Collection
    {
        if (!file_exists($this->path())) {
            return collect();
        }

        return collect(json_decode(file_get_contents($this->path()), true) ?? []);
    }

    protected function write(Collection $data): void
    {
        file_put_contents(
            $this->path(),
            json_encode($data->values()->all(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }

    protected function nextId(): int
    {
        $records = $this->read();

        return $records->isEmpty() ? 1 : $records->max('id') + 1;
    }
}
