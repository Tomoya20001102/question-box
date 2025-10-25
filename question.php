<?php
require 'db.php';

$id = (int)$_GET['id'];

// 質問取得
$stmt = $pdo->prepare("SELECT * FROM questions WHERE id = :id");
$stmt->execute([':id' => $id]);
$question = $stmt->fetch();

if (!$question) {
    exit("質問が見つかりません。");
}

// 回答取得
$stmt = $pdo->prepare("SELECT * FROM answers WHERE question_id = :id ORDER BY created_at ASC");
$stmt->execute([':id' => $id]);
$answers = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
  <title>質問詳細</title>
  <meta charset="UTF-8">
</head>
<body>
  <h1>質問詳細</h1>
  <p><?= nl2br(htmlspecialchars($question['content'])) ?></p>
  <hr>
  <h2>回答一覧</h2>
  <ul>
    <?php foreach ($answers as $a): ?>
      <li>
        <?= nl2br(htmlspecialchars($a['content'])) ?>（<?= $a['created_at'] ?>）
        <!-- 削除リンク追加 -->
        <a href="delete_answer.php?id=<?= $a['id'] ?>&question_id=<?= $id ?>" onclick="return confirm('本当に削除しますか？');">[削除]</a>
      </li>
    <?php endforeach; ?>
  </ul>

  <h3>回答を投稿</h3>
  <form action="answer.php" method="POST">
    <input type="hidden" name="question_id" value="<?= $id ?>">
    <textarea name="content" rows="3" cols="50" required></textarea><br>
    <button type="submit">送信</button>
  </form>
  <br>
  <a href="index.php">← 質問一覧へ戻る</a>
</body>
</html>
