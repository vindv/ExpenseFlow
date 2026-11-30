<?php
declare(strict_types=1);

namespace ExpenseFlow\controllers;

use ExpenseFlow\exceptions\ValidationException;
use ExpenseFlow\http\JsonResponse;
use ExpenseFlow\http\Request;
use ExpenseFlow\http\Session;
use ExpenseFlow\services\ExpenseService;

class ExpenseController
{

    public function __construct(
        private ExpenseService $service
    ){}

    public function create(Request $request): void
    {
        $userId = Session::requireUserId();
        $body = $request->getBody();

        $categoryId = $body['categoryId'] ?? null;
        $amount = $body['amount'] ?? null;
        $expenseDate = $body['expenseDate'] ?? null;
        $description = $body['description'] ?? null;

        if(!is_int($categoryId)) {
            throw new ValidationException('categoryId must be an integer.');
        }
        if(!is_string($amount)) {
            throw new ValidationException('amount must be a decimal string.');
        }
        if(!is_string($expenseDate) || !is_string($description)) {
            throw new ValidationException('expenseDate and description must be strings.');
        }

        $expenseId = $this->service->register($userId, $categoryId, $amount, $expenseDate, $description);

        JsonResponse::send(201, ['data' => ['id' => $expenseId]]);
    }

    public function listExpenses(Request $request): void
    {
        $userId = Session::requireUserId();

        $expenses = $this->service->listByUser($userId);

        JsonResponse::send(200, ['data' => $expenses]);
    }
}