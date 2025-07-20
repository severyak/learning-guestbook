<?php

namespace Severyak\LearningGuestbook\Database;

interface ConnectionInterface
{
    public function query(string $query, array $params = []): array;  // для SELECT и подобных
    public function execute(string $query, array $params = []): bool; // для INSERT, UPDATE, DELETE и проч.
}
