<?php
require 'config.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $group_id = $_POST['group_id'] ?? '';


    if (empty($name)) {
        die("Ошибка: Имя студента не может быть пустым");
    }

    if (empty($group_id)) {
        die("Ошибка: Выберите группу");
    }


    $stmt = $pdo->prepare("
        INSERT INTO students (name, group_id) 
        VALUES (:name, :group_id)
    ");


    $stmt->execute([
        'name' => $name,
        'group_id' => $group_id
    ]);


    header('Location: index.php');
    exit;
} else {

    header('Location: add_student_form.php');
    exit;
}
?>
