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
    }

    public function execute(string $query, array $params = []): bool
    {
    }
}
