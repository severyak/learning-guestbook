<?php

namespace Severyak\LearningGuestbook\Interfaces;

use Severyak\LearningGuestbook\Entities\Message;

interface MessageMapperInterface
{
    public function fromArray(array $row): Message;
}
