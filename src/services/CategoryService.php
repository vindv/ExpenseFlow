<?php
declare(strict_types=1);

namespace ExpenseFlow\services;

use ExpenseFlow\repositories\CategoryRepository;

class CategoryService
{

    /**
     * @param CategoryRepository $categoryRepository
     */
    public function __construct(
        private CategoryRepository $categoryRepository
    ){}

    /**
     * @return array
     */
    public function listAll(): array
    {
        return $this->categoryRepository->findAll();
    }

}