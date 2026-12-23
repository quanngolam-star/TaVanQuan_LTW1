<?php
$database = __DIR__ . "/data/student_db.sqlite";

try {
    $conn = new PDO("sqlite:$database");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Kết nối SQLite thành công!<pre>";

    $stmt = $conn->query("SELECT * FROM students");
    print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
} catch (PDOException $e) {
    echo "Lỗi: " . $e->getMessage();
} finally {
    $stmt = null;
    $conn = null;
}