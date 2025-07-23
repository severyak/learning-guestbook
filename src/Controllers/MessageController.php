<?php

namespace Severyak\LearningGuestbook\Controllers;

use Severyak\LearningGuestbook\Interfaces\MessageControllerInterface;
use Severyak\LearningGuestbook\Interfaces\MessageRepositoryInterface;

class MessageController implements MessageControllerInterface
{
    private MessageRepositoryInterface $messageRepository;

    public function __construct(MessageRepositoryInterface $messageRepository)
    {
        $this->messageRepository = $messageRepository;
    }

    public function listAction(): void
    {
        $messageEntities = $this->messageRepository->findAll();

        include __DIR__ . '/../Views/list.php';
    }

    public function saveAction(): void
    {
    }
}
