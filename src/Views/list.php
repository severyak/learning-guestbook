<?php
/** @var \Severyak\LearningGuestbook\ViewModels\PageViewModel $pageViewModel */
foreach ($pageViewModel->messageList->messages as $message) {
    echo "<p>$message->name: $message->text ($message->created_at)</p>";
}
?>

<h1>Hallo!</h1>
