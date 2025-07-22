<?php

namespace Severyak\LearningGuestbook\Database;

use PDO;

class PdoConnection implements ConnectionInterface
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function query(string $query, array $params = []): array
    {
        $stmt = $this->pdo->prepare($query);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function execute(string $query, array $params = []): bool
    {
        $stmt = $this->pdo->prepare($query);

        return $stmt->execute($params);
    }
}
