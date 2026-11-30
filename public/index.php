<?php
declare(strict_types=1);

use ExpenseFlow\controllers\CategoryController;
use ExpenseFlow\database\Connection;

use ExpenseFlow\repositories\CategoryRepository;
use ExpenseFlow\repositories\ExpenseRepository;
use ExpenseFlow\repositories\UserRepository;

use ExpenseFlow\services\AuthService;
use ExpenseFlow\services\CategoryService;
use ExpenseFlow\services\ExpenseService;

use ExpenseFlow\controllers\AuthController;
use ExpenseFlow\controllers\ExpenseController;

use ExpenseFlow\exceptions\{
    MethodNotAllowedException,
    ValidationException,
    NotFoundException,
    AuthenticationException
};

use ExpenseFlow\http\{
    JsonResponse,
    Request,
    Router
};

require __DIR__ . '/../vendor/autoload.php';

try {
    $database = require __DIR__ . '/../config/database.php';
    
    $connection = (new Connection($database))->getConnection();
    
    $userRepository = new UserRepository($connection);
    $expenseRepository = new ExpenseRepository($connection);
    $categoryRepository = new CategoryRepository($connection);

    $authService = new AuthService($userRepository);
    $expenseService = new ExpenseService($expenseRepository);
    $categoryService = new CategoryService($categoryRepository);

    $authController = new AuthController($authService);
    $expenseController = new ExpenseController($expenseService);
    $categoryController = new CategoryController($categoryService);

    $request = new Request();
    $router = new Router();

    $router->post('/register', [$authController, 'register']);
    $router->post('/login', [$authController, 'login']);

    $router->get('/expenses', [$expenseController, 'listExpenses']);
    $router->post('/expenses', [$expenseController, 'create']);

    $router->get('/categories', [$categoryController, 'listCategory']);


    $router->get('/me', [$authController, 'me']);
    $router->get('/health', function (Request $request) {
        JsonResponse::send(200, ['healthcheck' => true]);
    });

    $router->dispatch($request);

}catch(NotFoundException $e) {
    JsonResponse::send(404, [
        'error' => 'The requested resource was not found.'
    ]);
}catch(MethodNotAllowedException $e) {
    JsonResponse::send(405, [
        'error' => 'The requested HTTP method is not allowed for this resource.'
    ]);
}catch(ValidationException $e) {
    JsonResponse::send(422, [
        'error' => $e->getMessage()
    ]);
}catch(AuthenticationException $e) {
    JsonResponse::send(401, [
        'error' => $e->getMessage()
    ]);
}catch(Throwable $e) {
    error_log((string)$e);

    JsonResponse::send(500, [
        'error' => 'An unexpected server error occurred.'
    ]);
}

