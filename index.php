<?php
require 'config.php';


$stmt = $pdo->query("
    SELECT students.id, students.name, groups.name AS group_name
    FROM students
    LEFT JOIN groups ON students.group_id = groups.id
    ORDER BY students.name
");
$students = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Список студентов</title>

</head>
<body>
<div class="container">
    <h1> Библиотека студентов</h1>

    <a href="add_student_form.php" class="btn-add"> Добавить студента</a>

    <table>
        <thead>
        <tr>
            <th>ID</th>
            <th>Имя студента</th>
            <th>Группа</th>
            <th>Действия</th>
        </tr>
        </thead>
        <tbody>
        <?php if (empty($students)): ?>
            <tr class="empty-row">
                <td colspan="4"> Нет студентов. Добавьте первого!</td>
            </tr>
        <?php else: ?>
            <?php foreach ($students as $student): ?>
                <tr>
                    <td><?= htmlspecialchars($student['id']) ?></td>
                    <td><?= htmlspecialchars($student['name']) ?></td>
                    <td><?= htmlspecialchars($student['group_name'] ?? '— без группы —') ?></td>
                    <td class="actions">
                        <a href="edit_student_form.php?id=<?= $student['id'] ?>" class="edit-btn">изменить</a>
                        <a href="delete_student.php?id=<?= $student['id'] ?>"
                           class="delete-btn"
                           onclick="return confirm(' Точно удалить студента «<?= htmlspecialchars($student['name']) ?>»?')">удалить️</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>
