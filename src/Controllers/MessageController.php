<?php

namespace Severyak\LearningGuestbook\Controllers;

use Severyak\LearningGuestbook\Interfaces\MessageControllerInterface;
use Severyak\LearningGuestbook\Interfaces\PageViewModelFacadeInterface;

class MessageController implements MessageControllerInterface
{
    public function __construct(
        private PageViewModelFacadeInterface $pageViewModelFacade,
    ) {
    }

    public function listAction(): void
    {
        $pageViewModel = $this->pageViewModelFacade->buildPage();
        // todo $this->aggregate->buildFor

        include __DIR__ . '/../Views/list.php';
    }

    public function saveAction(): void
    {
    }
}
