<?php
try {
    $pdo = new PDO(
        'mysql:host=db;dbname=testdb;charset=utf8',
        'root',
        'root'
    );

    $stmt = $pdo->query("SELECT * FROM todos ORDER BY id DESC");
    $todos = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    echo "DB Error: " . $e->getMessage();
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>TODO一覧</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold">TODO一覧</h1>
        <a href="add.php" class="btn btn-primary">＋ 新規追加</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>タイトル</th>
                        <th style="width: 160px;">操作</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($todos as $todo): ?>
                    <tr class = "<?= $todo['is_done'] ? 'table-success' : '' ?>">
                        <td><?= htmlspecialchars($todo['title']) ?></td>
                        <td>
                            <a href="edit.php?id=<?= $todo['id'] ?>" class="btn btn-sm btn-outline-secondary">編集</a>
                            <a href="delete.php?id=<?= $todo['id'] ?>" 
                               class="btn btn-sm btn-outline-danger"
                               onclick="return confirm('本当に削除しますか？');">
                               削除
                            </a>
                            <form method="post" action="toggle_done.php" style="display:inline;">
                                <input type="hidden" name="id" value="<?= $todo['id'] ?>">
                                <input type="checkbox" name="is_done"
                                    onchange="this.form.submit()"
                                    <?= $todo['is_done'] ? 'checked' : '' ?>
                            >
        </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>

                    <?php if (empty($todos)): ?>
                    <tr><td colspan="2" class="text-center text-muted">データがありません</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
