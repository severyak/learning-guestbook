<?php
/** @var \Severyak\LearningGuestbook\Dtos\MessageDto[] $messageDtos */
foreach ($messageDtos as $messageDto) {
    echo "<p>$messageDto->name: $messageDto->text ($messageDto->created_at)</p>";
}
?>

<h1>Hallo!</h1>
