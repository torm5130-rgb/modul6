<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? 0;
    $name = trim($_POST['name'] ?? '');
    $group_id = $_POST['group_id'] ?? '';

    if (empty($name)) {
        die("Ошибка: Имя не может быть пустым");
    }

    $stmt = $pdo->prepare("
        UPDATE students 
        SET name = :name, group_id = :group_id 
        WHERE id = :id
    ");

    $stmt->execute([
        'id' => $id,
        'name' => $name,
        'group_id' => $group_id
    ]);

    header('Location: index.php');
    exit;
} else {
    header('Location: index.php');
    exit;
}
?>
