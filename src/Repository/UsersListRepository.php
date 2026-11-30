<?php


declare(strict_types=1);

namespace App\Repository;

use PDO;

class UsersListRepository
{
    public function __construct(private PDO $pdo)
    {
    }

    public function fetchPage(): array
    {
        return $this
        ->pdo
        ->query("SELECT `id`, `email`, `username`, `created_at`, `role`, `is_blocked` FROM `users` ORDER BY `id` DESC")
        ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countNewUsersThisMonth(): int
    {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM `users` WHERE `created_at` >= :monthStart");
        $stmt->bindValue(':monthStart', date('Y-m-01 00:00:00'), PDO::PARAM_STR);
        $stmt->execute();

        return (int) ($stmt->fetchColumn());
    }
}
