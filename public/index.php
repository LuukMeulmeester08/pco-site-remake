<?php

// Autoload dependencies and classes
require __DIR__ . '/../vendor/autoload.php';
session_start();

use App\RouteProvider;
use App\ServiceProvider;
use Framework\Kernel;
use Framework\Request;

    $config = [
        'APP_ENV'    => getenv('APP_ENV') ?: 'development',
        'VIEWS_PATH' => 'app/Views',
        'DB_DRIVER'  => getenv('DB_DRIVER') ?: 'sqlite',
        'DB_HOST'    => getenv('DB_HOST') ?: '',
        'DB_NAME'    => getenv('DB_NAME') ?: 'database/database.sqlite',
        'DB_USER'    => getenv('DB_USER') ?: '',
        'DB_PASS'    => getenv('DB_PASS') ?: '',
        'APP_DB'     => getenv('DB_NAME') ?: 'database/database.sqlite',
    ];

// Initialize the Kernel with configuration
    $kernel = new Kernel($config);

    $kernel->registerServices(new ServiceProvider());

// Define routes
    $kernel->registerRoutes(new RouteProvider());

// Get Request data from the global variables
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// Extract the path from the URL
    $urlPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (!is_string($urlPath)) {
        $urlPath = '/';
    }

// Get query (GET) parameters
    $queryParams = $_GET;

// Get POST data
    $postData = $_POST;

// Create the Request object
    $request = new Request($method, $urlPath, $queryParams, $postData);

// Handle the request and get the response
    $response = $kernel->handle($request);

// Send the response to the client
    $response->echo();
