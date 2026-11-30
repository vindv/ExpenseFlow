<?php
declare(strict_types=1);

namespace ExpenseFlow\repositories;

use PDO;

class CategoryRepository
{

    /**
     * @param PDO $connection
     */
    public function __construct(
        private PDO $connection
    ){}

    /**
     * @return array
     */
    public function findAll(): array
    {
        $sql = 'SELECT id, name FROM categories ORDER BY name';

        return $this->connection->query($sql)->fetchAll();
    }

}