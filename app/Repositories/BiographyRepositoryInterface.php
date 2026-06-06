<?php

namespace App\Repositories;

use App\Models\Biography;

interface BiographyRepositoryInterface
{
    public function findOne(int $id): ?Biography;
    public function update(int $id, string $bioinfo): void;
}
