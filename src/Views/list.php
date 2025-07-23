<?php
/** @var \Severyak\LearningGuestbook\ViewModels\MessageListViewModel $viewModel */
foreach ($viewModel->messages as $message) {
    echo "<p>$message->name: $message->text ($message->created_at)</p>";
}
?>

<h1>Hallo!</h1>
