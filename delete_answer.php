<?php
require 'db.php';

if (!isset($_GET['id'])) {
    exit('削除する回答IDが指定されていません。');
}

$answer_id = (int)$_GET['id'];

// 削除する前に質問IDを取得（リダイレクト用）
$stmt = $pdo->prepare("SELECT question_id FROM answers WHERE id = :id");
$stmt->execute([':id' => $answer_id]);
$answer = $stmt->fetch();

if (!$answer) {
    exit('指定された回答は存在しません。');
}

$question_id = $answer['question_id'];

// 回答削除
$stmt = $pdo->prepare("DELETE FROM answers WHERE id = :id");
$stmt->execute([':id' => $answer_id]);

// 質問詳細ページに戻る
header("Location: question.php?id=$question_id");
exit;
