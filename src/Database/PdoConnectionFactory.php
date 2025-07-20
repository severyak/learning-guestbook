<?php

namespace Severyak\LearningGuestbook\Database;

use PDO;

class PdoConnectionFactory implements ConnectionFactoryInterface
{
    public function createConnection(array $config): ConnectionInterface
    {
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=utf8',
            $config['host'],
            $config['dbname'],
        );

        $pdo = new PDO(
            $dsn,
            $config['user'],
            $config['password'],
            $config['options'],
        );

        return new PdoConnection($pdo);
    }
}
