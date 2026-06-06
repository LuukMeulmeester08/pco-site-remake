<?php

namespace App\Repositories;

use App\Models\Course;
use App\Repositories\CourseRepositoryInterface;
use Framework\Database;

class CourseRepository implements CourseRepositoryInterface
{
    public function __construct(private Database $database)
    {
    }

   /** @return array<int, Course> */
    public function findAll(): array
    {
        return $this->database->run("SELECT * FROM progress")->fetchAll(\PDO::FETCH_CLASS, Course::class);
    }

    public function findOne(int $id): ?Course
    {
        $result = $this->database->run(
            "SELECT * FROM progress WHERE id = :id",
            ['id' => $id]
        )->fetchObject(Course::class) ?: null;
        return $result;
    }


    public function update(
        int $id,
        string $name,
        string $grade,
        string $ec,
        string $quarter,
        string $test,
        int $passed
    ): void {
        $this->database->run(
            "UPDATE progress SET name = ?, grade = ?, ec = ?,
                    quarter = ?, test = ?, passed = ? WHERE id = ?",
            [$name, $grade, $ec, $quarter, $test, $passed, $id]
        );
    }
    public function delete(int $id): void
    {
        $this->database->run("DELETE FROM progress WHERE id = :id", ['id' => $id]);
    }
}
