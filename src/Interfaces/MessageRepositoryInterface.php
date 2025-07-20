<?php

namespace Severyak\LearningGuestbook\Interfaces;

use Severyak\LearningGuestbook\Entities\Message;

interface MessageRepositoryInterface
{
    public function save(Message $message): void;

    /**
     * @return Message[]
     */
    public function findAll(): array;
}
