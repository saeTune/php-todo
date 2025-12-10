<?php
try {
    $pdo = new PDO(
        'mysql:host=db;dbname=testdb;charset=utf8',
        'root',
        'root'
    );
    echo "DB connection OK!";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
