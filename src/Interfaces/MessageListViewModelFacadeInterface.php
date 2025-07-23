<?php

namespace Severyak\LearningGuestbook\Interfaces;

use Severyak\LearningGuestbook\ViewModels\MessageListViewModel;

interface MessageListViewModelFacadeInterface
{
    public function build(): MessageListViewModel;
}
