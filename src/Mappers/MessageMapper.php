<?php

namespace Severyak\LearningGuestbook\Mappers;

use Severyak\LearningGuestbook\Interfaces\MessageMapperInterface;
use Severyak\LearningGuestbook\Entities\Message;

class MessageMapper implements MessageMapperInterface
{
    public function fromArray(array $row): Message
    {
        $message = new Message();
        $message->id_message = $row['id_message'];
        $message->name = $row['name'];
        $message->text = $row['text'];
        $message->created_at = $row['created_at'];

        return $message;
    }
}
