<?php

require_once __DIR__ . '/../bootstrap.php';

use Severyak\LearningGuestbook\Routing\Router;

// Routing
$router = new Router();

/** @var \Severyak\LearningGuestbook\Controllers\MessageController $messageController */
$router->get('/', [$messageController, 'listAction']);
$router->post('/', [$messageController, 'saveAction']);

// Los geht's!
$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
