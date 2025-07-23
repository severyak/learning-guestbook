<?php

namespace Severyak\LearningGuestbook\Interfaces;

use Severyak\LearningGuestbook\Dtos\MessageDto;
use Severyak\LearningGuestbook\ViewModels\MessageListViewModel;

interface MessageListViewModelFactoryInterface
{
    /**
     * @param messageDto[] $messageDtos
     * @param int $currentPage
     * @param int $totalPages
     * @return MessageListViewModel
     */
    public function create(array $messageDtos, int $currentPage, int $totalPages): MessageListViewModel;
}
