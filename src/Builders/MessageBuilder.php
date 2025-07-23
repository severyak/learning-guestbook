<?php

namespace Severyak\LearningGuestbook\Builders;

use Severyak\LearningGuestbook\Dtos\MessageDto;
use Severyak\LearningGuestbook\Entities\Message;
use Severyak\LearningGuestbook\Interfaces\MessageBuilderInterface;

class MessageBuilder implements MessageBuilderInterface
{
    public function build(Message $message): MessageDto
    {
        $messageDto = new MessageDto();

        $messageDto->id_message = $message->id_message;
        $messageDto->name = htmlspecialchars($message->name);
        $messageDto->text = nl2br(htmlspecialchars($message->text));
        $messageDto->created_at = date('Y-m-d H:i:s', $message->created_at);

        return $messageDto;
    }
}
