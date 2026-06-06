<?php

namespace App\Controllers;

use App\Repositories\UserRepositoryInterface;
use App\Services\CsrfService;
use Framework\ResponseFactory;
use Framework\Request;
use Framework\Response;
use App\Repositories\UserRepository;

class AuthController
{
    public function __construct(
        private ResponseFactory $responseFactory,
        private UserRepositoryInterface $userRepository,
        private CsrfService $csrfService
    ) {
    }

    public function registerForm(Request $request): Response
    {
        return $this->responseFactory->view('register.html.twig', ['csrftoken' => $this->csrfService->getToken()]);
    }
    public function register(Request $request): Response
    {
        $username = $request->get('username') ?? '';
        $password = $request->get('password') ?? '';
        if (empty($username) || empty($password)) {
            return $this->responseFactory->view(
                'register.html.twig',
                ['error' => 'Please fill in all fields','csrftoken' => $this->csrfService->getToken()]
            );
        }
        if ($this->userRepository->findByUsername($username)) {
            return $this->responseFactory->view('register.html.twig', ['error' => 'Username is already in use'
            ,'csrftoken' => $this->csrfService->getToken()]);
        }
        $this->userRepository->createUser($username, $password, 'visitor');
        return $this->responseFactory->redirect('/login');
    }
    public function loginForm(Request $request): Response
    {
        return $this->responseFactory->view(
            'login.html.twig',
            ['error' => 'Please fill in all fields', 'csrftoken' => $this->csrfService->getToken()]
        );
    }
    public function login(Request $request): Response
    {
        $username = $request->get('username') ?? '';
        $password = $request->get('password') ?? '';
        $user = $this->userRepository->findByUsername($username);
        if (!$user || !password_verify($password, $user->password)) {
            return $this->responseFactory->view('login.html.twig', ['error' => 'Username or password is wrong',
                'csrftoken' => $this->csrfService->getToken()]);
        }
        $_SESSION['username'] = $user->username;
        $_SESSION['user_id'] = $user->id;
        $_SESSION['role'] = $user->role;
        return $this->responseFactory->redirect('/');
    }
    public function logout(): Response
    {
        session_destroy();
        return $this->responseFactory->redirect('/login');
    }
}
