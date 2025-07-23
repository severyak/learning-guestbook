<?php

namespace Severyak\LearningGuestbook\Repositories;

use Severyak\LearningGuestbook\Interfaces\MessageMapperInterface;
use Severyak\LearningGuestbook\Database\ConnectionInterface;
use Severyak\LearningGuestbook\Entities\Message;
use Severyak\LearningGuestbook\Interfaces\MessageRepositoryInterface;

class PdoMessageRepository implements MessageRepositoryInterface
{
    private ConnectionInterface $connection;
    private MessageMapperInterface $mapper;

    public function __construct(ConnectionInterface $connection, MessageMapperInterface $mapper)
    {
        $this->connection = $connection;
        $this->mapper = $mapper;
    }

    public function save(Message $message): void
    {
        // SQL insert
    }

    public function findAll(): array
    {
        $rows = $this->connection->query(
        /** @lang MariaDB */
            'SELECT * FROM messages ORDER BY created_at DESC',
        );

        /** @var Message[] $entities */
        $entities = [];
        foreach ($rows as $row) {
            $entities[] = $this->mapper->fromArray($row);
        }

        return $entities;
    }
}
