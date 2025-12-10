<?php
// DB接続
$pdo = new PDO('mysql:host=db;dbname=testdb;charset=utf8', 'root', 'root');

// POSTデータ取得
$id = (int)$_POST['id'];
$is_done = isset($_POST['is_done']) ? 1 : 0;

// 更新SQL
$sql = "UPDATE todos SET is_done = :is_done WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->bindValue(':is_done', $is_done, PDO::PARAM_INT);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();

// 元の画面に戻る
header('Location: index.php');
exit();
