<?php
$pdo = new PDO('mysql:host=db;dbname=testdb;charset=utf8', 'root', 'root');

// id が無ければ一覧へ
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// 削除処理
$stmt = $pdo->prepare("DELETE FROM todos WHERE id = ?");
$stmt->execute([$id]);

header("Location: index.php");
exit;
