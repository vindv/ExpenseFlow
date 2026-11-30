<?php
declare(strict_types=1);

namespace ExpenseFlow\controllers;

use ExpenseFlow\http\JsonResponse;
use ExpenseFlow\http\Request;
use ExpenseFlow\http\Session;
use ExpenseFlow\services\CategoryService;

class CategoryController
{

    public function __construct(
        private CategoryService $service,
    ){}

    public function listCategory(Request $request): void
    {
        Session::requireUserId();

        $categories = $this->service->listAll();
        JsonResponse::send(200, ['data' => $categories]);
    }


}