<?php
require 'db.php';

if (!isset($_GET['id'])) {
    exit('削除対象の質問IDが指定されていません。');
}

$question_id = (int)$_GET['id'];

// 質問を削除（回答も一緒に削除される）
$stmt = $pdo->prepare("DELETE FROM questions WHERE id = :id");
$stmt->execute([':id' => $question_id]);

// 一覧ページへリダイレクト
header("Location: index.php");
exit;
