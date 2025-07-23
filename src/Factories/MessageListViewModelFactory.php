<?php

namespace Severyak\LearningGuestbook\Factories;

use Severyak\LearningGuestbook\Interfaces\MessageListViewModelFactoryInterface;
use Severyak\LearningGuestbook\ViewModels\MessageListViewModel;

class MessageListViewModelFactory implements MessageListViewModelFactoryInterface
{
    /**
     * @inheritDoc
     */
    public function create(array $messageDtos, int $currentPage, int $totalPages): MessageListViewModel
    {
        return new MessageListViewModel($messageDtos, $currentPage, $totalPages);
    }
}
