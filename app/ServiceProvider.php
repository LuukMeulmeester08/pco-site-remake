<?php

namespace App;

use App\Controllers\ApiController;
use App\Controllers\AuthController;
use App\Controllers\BlogController;
use App\Controllers\HomeController;
use App\Controllers\ProgressController;
use App\Middleware\AuthMiddleware;
use App\Repositories\BiographyRepository;
use App\Repositories\BiographyRepositoryInterface;
use App\Repositories\CourseRepository;
use App\Repositories\CourseRepositoryInterface;
use App\Repositories\UserRepository;
use App\Repositories\UserRepositoryInterface;
use App\Services\AuthService;
use App\Services\CsrfService;
use Exception;
use Framework\Database;
use Framework\ResponseFactory;
use Framework\ServiceContainer;
use Framework\ServiceProviderInterface;
use App\Repositories\BlogRepositoryInterface;
use App\Repositories\BlogRepository;

class ServiceProvider implements ServiceProviderInterface
{
    /**
     * @throws Exception
     */
    public function register(ServiceContainer $container): void
    {
        $responseFactory = $container->get(ResponseFactory::class);

        $database = $container->get(Database::class);
        $csrfService = new CsrfService();
        $userRepository = new UserRepository($database);
        $blogRepository = new BlogRepository($database);
        $courseRepository = new CourseRepository($database);
        $biographyRepository = new BiographyRepository($database);
        $authService = new AuthService($userRepository);
        $authMiddleware = new AuthMiddleware($authService, $responseFactory);
        $container->set(AuthService::class, $authService);
        $container->set(AuthMiddleware::class, $authMiddleware);

        $container->set(CourseRepositoryInterface::class, $courseRepository);
        $container->set(BlogRepositoryInterface::class, $blogRepository);
        $container->set(UserRepositoryInterface::class, $userRepository);
        $container->set(BiographyRepositoryInterface::class, $biographyRepository);

        $homeController = new HomeController($responseFactory, $biographyRepository);
        $container->set(HomeController::class, $homeController);
        $blogController = new BlogController($responseFactory, $blogRepository, $csrfService);
        $container->set(BlogController::class, $blogController);
        $authController = new AuthController($responseFactory, $userRepository, $csrfService);
        $container->set(AuthController::class, $authController);
        $progressController = new ProgressController($responseFactory, $courseRepository, $csrfService);
        $container->set(ProgressController::class, $progressController);
        $apiController = new ApiController($responseFactory, $courseRepository);
        $container->set(ApiController::class, $apiController);
    }
}
