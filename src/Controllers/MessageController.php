<?php

namespace Severyak\LearningGuestbook\Controllers;

use Severyak\LearningGuestbook\Interfaces\MessageControllerInterface;
use Severyak\LearningGuestbook\Interfaces\MessageListViewModelFacadeInterface;

class MessageController implements MessageControllerInterface
{
    public function __construct(
        private MessageListViewModelFacadeInterface $messageListViewModelFacade,
    ) {
    }

    public function listAction(): void
    {
        $viewModel = $this->messageListViewModelFacade->build();
        // todo $this->aggregate->buildFor

        include __DIR__ . '/../Views/list.php';
    }

    public function saveAction(): void
    {
    }
}
