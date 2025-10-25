<?php
require 'db.php';

$question_id = (int)$_POST['question_id'];
$content = trim($_POST['content']);

if (!empty($content)) {
    $stmt = $pdo->prepare("INSERT INTO answers (question_id, content) VALUES (:question_id, :content)");
    $stmt->execute([
        ':question_id' => $question_id,
        ':content' => $content
    ]);
}

header("Location: question.php?id=$question_id");
exit;
