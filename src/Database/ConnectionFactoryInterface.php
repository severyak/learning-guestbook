<?php

namespace Severyak\LearningGuestbook\Database;

interface ConnectionFactoryInterface
{
    public function createConnection(array $config): ConnectionInterface;
}
