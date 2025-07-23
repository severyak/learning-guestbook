<?php

namespace Severyak\LearningGuestbook\Interfaces;

use Severyak\LearningGuestbook\ViewModels\PageViewModel;

interface PageViewModelFacadeInterface
{
    public function buildPage(): PageViewModel;
}
