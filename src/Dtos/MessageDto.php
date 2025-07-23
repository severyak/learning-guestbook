<?php

namespace Severyak\LearningGuestbook\Dtos;

class MessageDto
{
    public int $id_message;
    public string $name;
    public string $text;
    public string $created_at; // Lesbares Datum und Uhrzeit
}
