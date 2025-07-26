<?php

namespace Severyak\LearningGuestbook\Entities;

class Message
{
    public int|null $id_message;
    public string $name;
    public string $text;
    public int $created_at;
}
