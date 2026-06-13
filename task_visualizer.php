<?php
session_start();

if ($_SESSION['acess_nivel'] != 'admin') {
    header('Location: index.php');
    exit;
}

$tasks = $_SESSION['tasks'] ?? [];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Task Visualizer</title>
</head>
<body>
    <h1>Task Visualizer</h1>
    <table>
        <tr>
            <th>Title</th>
            <th>Description</th>
            <th>Priority</th>
            <th>Type</th>
            <th>Status</th>
            <th>Data</th>
        </tr>
        <?php if (empty($tasks)): ?>
        <tr>
            <td colspan="5">No tasks available.</td>
        </tr>
        <?php else: ?>
        <?php foreach ($tasks as $task): ?>
        <tr>
            <td><?= $task['title']; ?></td>
            <td><?= $task['description']; ?></td>
            <td><?= $task['priority']; ?></td>
            <td><?= $task['problem_type']; ?></td>
            <td><?= $task['status']; ?></td>
            <td><?= $task['data']; ?></td>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>
    </table>
    <a href='index.php'>Voltar</a>
</body>
</html>
