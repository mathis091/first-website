<?php

require_once '../config/database.php';
require_once '../functions/skill.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../src/edit.php?user_id=' . ($_GET['user_id']));
    exit;
}

$user_id = $_POST['user_id'] ?? null;
$name = trim($_POST['name'] ?? '');
$level = trim($_POST['level'] ?? '');


if (add_skill($pdo, $user_id, $name, $level)) {
    header('Location: ../src/edit.php?user_id=' . $user_id);
    exit;
}
?>