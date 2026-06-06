<?php

namespace App\Repositories;

use App\Models\User;
use Framework\Database;

class UserRepository implements UserRepositoryInterface
{
    private Database $database;
    public function __construct(Database $database)
    {
        $this->database = $database;
    }
    public function findByUsername(string $username): ?User
    {
        $stmt = $this->database->run('SELECT * FROM users WHERE username = ?', [$username])->fetchObject(User::class);
        return $stmt ?: null;
    }
    public function createUser(string $username, string $password, string $role = 'visitor'): void
    {
        $this->database->run(
            'INSERT INTO users (username, password, role) VALUES (?, ?, ?)',
            [$username, password_hash($password, PASSWORD_BCRYPT), $role]
        );
    }
}
