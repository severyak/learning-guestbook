<?php

require_once __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

$config = [
    'host' => $_ENV['DB_HOST'],
    'dbname' => $_ENV['DB_NAME'],
    'user' => $_ENV['DB_USER'],
    'password' => $_ENV['DB_PASS'],
    'options' => [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ],
];

$connectionFactory = new \Severyak\LearningGuestbook\Database\PdoConnectionFactory();
$connection = $connectionFactory->createConnection($config);

$messageMapper = new \Severyak\LearningGuestbook\Mappers\MessageMapper();
$messageRepository = new \Severyak\LearningGuestbook\Repositories\PdoMessageRepository($connection, $messageMapper);
$messageBuilder = new \Severyak\LearningGuestbook\Builders\MessageBuilder();

$messageListViewModelFactory = new \Severyak\LearningGuestbook\Factories\MessageListViewModelFactory();

$messageListViewModelFacade =
    new \Severyak\LearningGuestbook\Facades\MessageListViewModelFacade(
        $messageRepository,
        $messageBuilder,
        $messageListViewModelFactory,
    );

$pageViewModelFacade =
    new \Severyak\LearningGuestbook\Facades\PageViewModelFacade(
        $messageListViewModelFacade,
    );

$messageController = new \Severyak\LearningGuestbook\Controllers\MessageController($pageViewModelFacade);
