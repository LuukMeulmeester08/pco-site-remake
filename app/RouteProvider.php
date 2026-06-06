<?php

namespace App;

use App\Controllers\ApiController;
use App\Controllers\AuthController;
use App\Controllers\BlogController;
use App\Controllers\HomeController;
use App\Controllers\ProgressController;
use App\Middleware\AuthMiddleware;
use App\Services\AuthService;
use Framework\Router;
use Framework\RouteProviderInterface;
use Framework\ServiceContainer;

class RouteProvider implements RouteProviderInterface
{
    /**
     * @throws \Exception
     */
    public function register(Router $router, ServiceContainer $container): void
    {
        $auth = $container->get(AuthMiddleware::class);
        $withOwner = fn($handler) => function ($request) use ($auth, $handler) {
            return $auth->handle($request, fn($req) =>
            $auth->requireOwner($req, fn($req2) => $handler($req2)));
        };
        $homeController = $container->get(HomeController::class);
        $authController = $container->get(AuthController::class);
        $blogController = $container->get(BlogController::class);
        $progressController = $container->get(ProgressController::class);
        $apiController = $container->get(ApiController::class);

        $router->addRoute('GET', '/', [$homeController, 'index']);
        $router->addRoute('GET', '/about', [$homeController, 'about']);
        $router->addRoute('POST', '/index/edit', $withOwner([$homeController, 'edit']));
        $router->addRoute('GET', '/index/edit', $withOwner([$homeController, 'editForm']));

        $router->addRoute('GET', '/register', [$authController, 'registerForm']);
        $router->addRoute('POST', '/register', [$authController, 'register']);
        $router->addRoute('GET', '/login', [$authController, 'loginForm']);
        $router->addRoute('POST', '/login', [$authController, 'login']);
        $router->addRoute('GET', '/logout', [$authController, 'logout']);

        $router->addRoute('GET', '/faq', [$blogController, 'faq']);
        $router->addRoute('GET', '/blog', [$blogController, 'index']);
        $router->addRoute('GET', '/blog/create', $withOwner([$blogController, 'createForm']));
        $router->addRoute('POST', '/blog/create', $withOwner([$blogController, 'create']));
        $router->addRoute('GET', '/blog/(?<id>\d+)', [$blogController, 'show']);
        $router->addRoute('GET', '/blog/(?<id>\d+)/edit', $withOwner([$blogController, 'editForm']));
        $router->addRoute('POST', '/blog/(?<id>\d+)/edit', $withOwner([$blogController, 'edit']));
        $router->addRoute('GET', '/blog/(?<id>\d+)/publish', $withOwner([$blogController, 'publish']));
        $router->addRoute('GET', '/blog/(?<id>\d+)/unpublish', $withOwner([$blogController, 'unpublish']));
        $router->addRoute('GET', '/blog/(?<id>\d+)/delete', $withOwner([$blogController, 'delete']));

        $router->addRoute('GET', '/progress', [$progressController, 'index']);
        $router->addRoute('GET', '/progress/(?<id>\d+)/edit', $withOwner([$progressController, 'editForm']));
        $router->addRoute('POST', '/progress/(?<id>\d+)/edit', $withOwner([$progressController, 'edit']));
        $router->addRoute('GET', '/progress-api', [$progressController, 'apiPage']);

        $router->addRoute('GET', '/api/progress', [$apiController, 'courses']);
        $router->addRoute(
            'GET',
            '/api/progress/(\d+)',
            [$apiController, 'courseItem']
        );
    }
}
