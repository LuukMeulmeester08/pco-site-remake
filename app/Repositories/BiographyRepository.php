<?php

namespace App\Repositories;

use App\Models\Biography;
use Framework\Database;

class BiographyRepository implements BiographyRepositoryInterface
{
    public function __construct(private Database $database)
    {
    }

    public function findOne(int $id): ?Biography
    {
        return $this->database->run("SELECT * FROM bio WHERE id = ?", [$id])->fetchObject(Biography::class) ?: null;
    }

    public function update(int $id, string $bioinfo): void
    {
        $this->database->run("UPDATE bio SET bioinfo = ? WHERE id = ?", [$bioinfo, $id]);
    }
}
