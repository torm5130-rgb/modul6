<?php
require 'config.php';

$id = $_GET['id'] ?? 0;


$stmt = $pdo->prepare("SELECT * FROM students WHERE id = :id");
$stmt->execute(['id' => $id]);
$student = $stmt->fetch();

if (!$student) {
    die("Студент не найден");
}


$groups = $pdo->query("SELECT id, name FROM groups ORDER BY name")->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Редактирование студента</title>

</head>
<body>
<div class="form-container">
    <h2>Редактирование</h2>

    <form method="POST" action="update_student.php">
        <input type="hidden" name="id" value="<?= $student['id'] ?>">

        <label> Имя студента:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($student['name']) ?>" required>

        <label>Группа:</label>
        <select name="group_id" required>
            <option value="">-- Выберите группу --</option>
            <?php foreach ($groups as $group): ?>
                <option value="<?= $group['id'] ?>"
                    <?= $group['id'] == $student['group_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($group['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit"> Сохранить изменения</button>
    </form>

    <a href="index.php" class="back-link">← Отмена</a>
</div>
</body>
</html>
