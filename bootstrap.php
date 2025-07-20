<?php

require_once __DIR__ . '/vendor/autoload.php';

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

// Здесь можно сразу создать PDO и передать в DI или фабрики, например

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

$factory = new \Severyak\LearningGuestbook\Database\PdoConnectionFactory();
$connection = $factory->createConnection($config);

$messageRepository = new \Severyak\LearningGuestbook\Repositories\DtoMessageRepository($connection);
$messageController = new \Severyak\LearningGuestbook\Controllers\MessageController($messageRepository);
