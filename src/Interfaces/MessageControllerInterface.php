<?php

namespace Severyak\LearningGuestbook\Interfaces;

interface MessageControllerInterface
{
    public function listAction(): void;

    public function saveAction(): void;
}
