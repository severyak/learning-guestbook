<?php

namespace Severyak\LearningGuestbook\Interfaces;

use Severyak\LearningGuestbook\Dtos\MessageDto;
use Severyak\LearningGuestbook\Entities\Message;

interface MessageBuilderInterface
{
    public function build(Message $message): MessageDto;
}
