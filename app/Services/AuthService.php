<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\UserRepositoryInterface;

class AuthService
{
    public function __construct(private UserRepositoryInterface $userRepository)
    {
    }
    public function validateUser(string $username): ?User
    {
        return $this->userRepository->findByUsername($username);
    }
}
