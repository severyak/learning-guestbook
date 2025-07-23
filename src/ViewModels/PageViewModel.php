<?php

namespace Severyak\LearningGuestbook\ViewModels;

class PageViewModel
{
    public function __construct(
        public MessageListViewModel $messageList,
    ) {
    }
}
