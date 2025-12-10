<?php
$pdo = new PDO('mysql:host=db;dbname=testdb;charset=utf8', 'root', 'root');

// id が無い場合は一覧へ
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// 既存データを取得
$stmt = $pdo->prepare("SELECT * FROM todos WHERE id = ?");
$stmt->execute([$id]);
$todo = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$todo) {
    echo "データが存在しません。";
    exit;
}

// 更新処理（POST時）
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = $_POST["title"];

    $stmt = $pdo->prepare("UPDATE todos SET title = ? WHERE id = ?");
    $stmt->execute([$title, $id]);

    header("Location: index.php");
    exit;
}
?>

<!-- <!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8"><title>編集</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<h1>TODOを編集</h1>

<form method="POST">
    <input type="text" name="title" value="<?= htmlspecialchars($todo['title']) ?>" required>
    <button type="submit">更新</button>
</form>

<a href="index.php">戻る</a>

</body>
</html> -->
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>TODO編集</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <h1 class="fw-bold mb-4">TODO編集</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">タイトル</label>
                    <input type="text" name="title" class="form-control"
                           value="<?= htmlspecialchars($todo['title']) ?>" required>
                </div>
                <button class="btn btn-success">更新</button>
                <a href="index.php" class="btn btn-secondary">戻る</a>
            </form>
        </div>
    </div>
</div>

</body>
</html>

