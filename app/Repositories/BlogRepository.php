<?php

namespace App\Repositories;

use App\Models\Blog;
use Framework\Database;

class BlogRepository implements BlogRepositoryInterface
{
    public function __construct(private Database $database)
    {
    }
    /** @return Blog[] */
    public function findAll(): array
    {
        return $this->database->run("SELECT * FROM blogposts")->fetchAll(\PDO::FETCH_CLASS, Blog::class);
    }
    /** @return Blog[] */

    public function findPublished(): array
    {
        return $this->database->run(
            "SELECT * FROM blogposts WHERE status = ? ORDER BY created_at DESC",
            ['published']
        )->fetchAll(\PDO::FETCH_CLASS, Blog::class);
    }

    public function findOne(int $id): ?Blog
    {
        return $this->database->run("SELECT * FROM blogposts WHERE id = ?", [$id])->fetchObject(Blog::class) ?: null;
    }
    public function create(string $title, string $blog, string $status): void
    {
        $this->database->run(
            "INSERT INTO blogposts (title, blog, status) VALUES (?, ?, ?)",
            [$title, $blog, 'published']
        );
    }
    public function update(int $id, string $title, string $blog): void
    {
        $this->database->run('UPDATE blogposts SET title = ?, blog = ? WHERE id = ?', [$title, $blog, $id]);
    }
    public function updateStatus(int $id, string $status): void
    {
        $this->database->run('UPDATE blogposts SET status = ? WHERE id = ?', [$status, $id]);
    }


    public function delete(int $id): void
    {
        $this->database->run('DELETE FROM blogposts WHERE id = ?', [$id]);
    }
}
