<?php

namespace Severyak\LearningGuestbook\Facades;

use Severyak\LearningGuestbook\Interfaces\MessageListViewModelFacadeInterface;
use Severyak\LearningGuestbook\Interfaces\PageViewModelFacadeInterface;
use Severyak\LearningGuestbook\ViewModels\PageViewModel;

class PageViewModelFacade implements PageViewModelFacadeInterface
{
    public function __construct(
        private MessageListViewModelFacadeInterface $messageListViewModelFacade,
    ) {
    }

    public function buildPage(): PageViewModel
    {
        return new PageViewModel(
            $this->messageListViewModelFacade->build(),
        );
    }
}
