<?php

namespace Severyak\LearningGuestbook\Repositories;

use Severyak\LearningGuestbook\Database\ConnectionInterface;
use Severyak\LearningGuestbook\Entities\Message;
use Severyak\LearningGuestbook\Interfaces\MessageRepositoryInterface;

class PdoMessageRepository implements MessageRepositoryInterface
{
    private ConnectionInterface $connection;

    public function __construct(ConnectionInterface $connection)
    {
        $this->connection = $connection;
    }

    public function save(Message $message): void
    {
        // SQL insert
    }

    public function findAll(): array
    {
        return [];
    }
}
