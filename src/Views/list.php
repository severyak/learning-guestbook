<?php
/** @var \Severyak\LearningGuestbook\Entities\Message[] $messages */
foreach ($messages as $message) {
    $name = htmlspecialchars($message->name);
    $text = htmlspecialchars($message->text);
    $date = htmlspecialchars($message->created_at);

    echo "<p>$name: $text ($date)</p>";
}
?>

<h1>Hallo!</h1>
