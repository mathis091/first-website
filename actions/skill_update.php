<?php

require_once '../config/database.php';
require_once '../functions/skill.php';

// Vérifier que c'est une requête POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../src/edit.php?user_id=' . ($_GET['user_id']));
    exit;
}

$user_id = $_POST['user_id'] ?? null;
$skill_id = $_POST['skill_id'] ?? null;
$name = trim($_POST['name'] ?? '');
$level = trim($_POST['level'] ?? '');


// Modifier la compétence
if (update_skill($pdo, $skill_id, $name, $level)) {
    header('Location: ../src/edit.php?user_id=' . $user_id);
    exit;
}
?>