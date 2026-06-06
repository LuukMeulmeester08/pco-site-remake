<?php

namespace App\Repositories;

use App\Models\Blog;

interface BlogRepositoryInterface
{
    public function findOne(int $id): ?Blog;
    /** @return Blog[] */
    public function findAll(): array;
    /** @return Blog[] */
    public function findPublished(): array;
    public function create(string $title, string $blog, string $status): void;
    public function update(int $id, string $title, string $status): void;
    public function delete(int $id): void;
    public function updateStatus(int $id, string $status): void;
}
