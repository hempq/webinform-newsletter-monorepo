<?php

declare(strict_types=1);

namespace App\Repository;

use App\Database;
use PDO;

class SubscriberRepository
{
    private const SQL_INSERT = 'INSERT INTO subscribers (name, email) VALUES (:name, :email)';
    private const SQL_COUNT = 'SELECT COUNT(*) FROM subscribers';
    private const SQL_LAST = 'SELECT name, email, created_at FROM subscribers ORDER BY id DESC LIMIT 1';

    private function pdo(): PDO
    {
        return Database::pdo();
    }

    public function create(string $name, string $email): int
    {
        $stmt = $this->pdo()->prepare(self::SQL_INSERT);
        $stmt->execute([
            ':name' => $name,
            ':email' => $email,
        ]);
        return (int)$this->pdo()->lastInsertId();
    }

    public function stats(): array
    {
        $count = $this->fetchSubscriberCount();
        $last = $this->fetchLastSubscriber();
        return [
            'count' => $count,
            'last' => $last,
        ];
    }

    private function fetchSubscriberCount(): int
    {
        $count = $this->pdo()->query(self::SQL_COUNT)->fetchColumn();
        return (int)$count;
    }

    private function fetchLastSubscriber(): ?array
    {
        $row = $this->pdo()->query(self::SQL_LAST)->fetch();
        return $row ?: null;
    }
}
