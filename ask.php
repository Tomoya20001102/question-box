<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $content = trim($_POST['content']);
    if (!empty($content)) {
        $stmt = $pdo->prepare("INSERT INTO questions (content) VALUES (:content)");
        $stmt->execute([':content' => $content]);
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>質問投稿</title>
</head>
<body>
  <h1>質問を投稿</h1>
  <form method="POST">
    <textarea name="content" rows="5" cols="50" required></textarea><br>
    <button type="submit">送信</button>
  </form>
  <a href="index.php">← 質問一覧へ戻る</a>
</body>
</html>