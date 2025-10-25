<?php

    $dsn = 'mysql';
    $user = 'username';
    $password = 'password';

    try {
        $pdo = new PDO($dsn, $user, $password, array(PDO::ATTR_ERRMODE => PDO::ERRMODE_WARNING));
    } catch (PDOException $e) {
        exit('DB接続失敗: ' . $e->getMessage());
    }
?>