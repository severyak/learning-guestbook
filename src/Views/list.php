<?php
/** @var \Severyak\LearningGuestbook\Entities\Message[] $messageEntities */
foreach ($messageEntities as $messageEntity) {
    $name = htmlspecialchars($messageEntity->name);
    $text = htmlspecialchars($messageEntity->text);
    $date = htmlspecialchars($messageEntity->created_at);

    echo "<p>$name: $text ($date)</p>";
}
?>

<h1>Hallo!</h1>
