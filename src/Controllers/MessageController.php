<?php

namespace Severyak\LearningGuestbook\Controllers;

use Severyak\LearningGuestbook\Dtos\MessageDto;
use Severyak\LearningGuestbook\Interfaces\MessageBuilderInterface;
use Severyak\LearningGuestbook\Interfaces\MessageControllerInterface;
use Severyak\LearningGuestbook\Interfaces\MessageRepositoryInterface;

class MessageController implements MessageControllerInterface
{
    private MessageRepositoryInterface $messageRepository;
    private MessageBuilderInterface $messageBuilder;

    public function __construct(
        MessageRepositoryInterface $messageRepository,
        MessageBuilderInterface $messageBuilder,
    ) {
        $this->messageRepository = $messageRepository;
        $this->messageBuilder = $messageBuilder;
    }

    public function listAction(): void
    {
        $messageEntities = $this->messageRepository->findAll();

        /** @var MessageDto[] $messageDtos */
        $messageDtos = [];
        foreach ($messageEntities as $messageEntity) {
            $messageDtos[] = $this->messageBuilder->build($messageEntity);
        }

        include __DIR__ . '/../Views/list.php';
    }

    public function saveAction(): void
    {
    }
}
