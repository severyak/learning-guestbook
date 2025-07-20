<?php

namespace Severyak\LearningGuestbook\Controllers;

use Severyak\LearningGuestbook\Interfaces\MessageControllerInterface;
use Severyak\LearningGuestbook\Interfaces\MessageRepositoryInterface;

class MessageController implements MessageControllerInterface
{
    private MessageRepositoryInterface $repository;

    public function __construct(MessageRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function listAction(): void
    {
        $messages = $this->repository->findAll();

        include __DIR__ . '/../Views/list.php';
    }

    public function saveAction(): void
    {
    }
}
