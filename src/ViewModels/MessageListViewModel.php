<?php

namespace Severyak\LearningGuestbook\ViewModels;

use Severyak\LearningGuestbook\Dtos\MessageDto;

class MessageListViewModel
{
    public function __construct(
        /** @var MessageDto[] */
        public array $messages,
        public int $currentPage,
        public int $totalPages,
    ) {
    }
}
