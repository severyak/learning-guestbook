<?php

namespace Severyak\LearningGuestbook\Repositories;

use Severyak\LearningGuestbook\Interfaces\MessageMapperInterface;
use Severyak\LearningGuestbook\Database\ConnectionInterface;
use Severyak\LearningGuestbook\Entities\Message;
use Severyak\LearningGuestbook\Interfaces\MessageRepositoryInterface;

class PdoMessageRepository implements MessageRepositoryInterface
{
    private ConnectionInterface $connection;
    private MessageMapperInterface $messageMapper;

    public function __construct(
        ConnectionInterface $connection,
        MessageMapperInterface $messageMapper,
    ) {
        $this->connection = $connection;
        $this->messageMapper = $messageMapper;
    }

    public function save(Message $message): void
    {
        // SQL insert
    }

    public function findAll(): array
    {
        $rawRows = $this->connection->query(
        /** @lang MariaDB */
            'SELECT * FROM messages ORDER BY created_at DESC',
        );

        /** @var Message[] $entities */
        $entities = [];
        foreach ($rawRows as $row) {
            $entities[] = $this->messageMapper->fromArray($row);
        }

        return $entities;
    }
}
