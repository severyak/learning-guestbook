<?php

namespace Severyak\LearningGuestbook\Interfaces;

interface RouterInterface
{
    public function get(string $path, callable|array $handler): void;

    public function post(string $path, callable|array $handler): void;

    public function dispatch(string $uri, string $method): void;
}
