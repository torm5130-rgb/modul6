<?php
require 'config.php';


$groups = $pdo->query("SELECT id, name FROM groups ORDER BY name")->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Добавление студента</title>

</head>
<body>
<div class="form-container">
    <h2> Новый студент</h2>

    <form method="POST" action="add_student.php">
        <label> Имя студента:</label>
        <input type="text" name="name" required placeholder="Например: Иванов Иван">

        <label> Группа:</label>
        <select name="group_id" required>
            <option value="">-- Выберите группу --</option>
            <?php foreach ($groups as $group): ?>
                <option value="<?= $group['id'] ?>">
                    <?= htmlspecialchars($group['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit"> Сохранить</button>
    </form>

    <a href="index.php" class="back-link">← Назад к списку</a>
</div>
</body>
</html>
