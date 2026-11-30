<?php
declare(strict_types=1);

namespace ExpenseFlow\repositories;

use PDO;

class ExpenseRepository
{

    /**
     * @param PDO $connection
     */
    public function __construct(private PDO $connection){}

    /**
     * @param int $userId
     * @param int $categoryId
     * @param string $amount
     * @param string $expenseDate
     * @param string $description
     * @return int
     */
    public function create(int $userId, int $categoryId, string $amount, string $expenseDate, string $description): int
    {
        $sql = 'INSERT INTO expenses (user_id, category_id, amount, expense_date, description) VALUES (:user_id, :category_id, :amount, :expense_date, :description)';

        $stmt = $this->connection->prepare($sql);

        $stmt->execute([
            'user_id' => $userId,
            'category_id' => $categoryId,
            'amount' => $amount,
            'expense_date' => $expenseDate,
            'description' => $description
        ]);

        return (int) $this->connection->lastInsertId();
    }

    /**
     * @param int $userId
     * @return array
     */
    public function findByUserId(int $userId): array
    {
        $sql = 'SELECT id, category_id, amount, expense_date, description, status, created_at
                FROM expenses
                WHERE user_id = :user_id
                ORDER BY expense_date DESC, id DESC';

        $stmt = $this->connection->prepare($sql);

        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

}