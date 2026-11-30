<?php
declare(strict_types=1);

use ExpenseFlow\database\Connection;

use ExpenseFlow\repositories\ExpenseRepository;
use ExpenseFlow\repositories\UserRepository;

use ExpenseFlow\services\AuthService;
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

    $authService = new AuthService($userRepository);
    $expenseService = new ExpenseService($expenseRepository);

    $authController = new AuthController($authService);
    $expenseController = new ExpenseController($expenseService);

    $request = new Request();
    $router = new Router();

    $router->post('/register', [$authController, 'register']);
    $router->post('/login', [$authController, 'login']);

    $router->get('/me', [$authController, 'me']);

    $router->get('/health', function (Request $request) {
        JsonResponse::send(200, ['healthcheck' => true]);
    });

    $router->get('/expenses', [$expenseController, 'listExpenses']);
    $router->post('/expenses', [$expenseController, 'create']);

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

