<?php

namespace App\Repositories;

use App\Models\Course;

interface CourseRepositoryInterface
{
    /** @return array <int, Course> */
    public function findAll(): array;
    public function findOne(int $id): ?Course;

    public function update(
        int $id,
        string $name,
        string $grade,
        string $ec,
        string $quarter,
        string $test,
        int $passed
    ): void;
}
