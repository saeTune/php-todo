<?php
$pdo = new PDO('mysql:host=db;dbname=testdb;charset=utf8', 'root', 'root');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = $_POST["title"];
    $stmt = $pdo->prepare("INSERT INTO todos (title) VALUES (?)");
    $stmt->execute([$title]);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>TODO追加</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <h1 class="fw-bold mb-4">新規TODO追加</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">タイトル</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <button class="btn btn-primary">追加</button>
                <a href="index.php" class="btn btn-secondary">戻る</a>
            </form>
        </div>
    </div>
</div>

</body>
</html>
