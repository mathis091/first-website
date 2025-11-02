<?php
require_once '../config/database.php';
require_once '../functions/skill.php';

$skill_id = $_GET['id'] ?? null;
$user_id = $_GET['user_id'] ?? null;

// Supprimer la compétence
if (delete_skill($pdo, $skill_id)) {
    header('Location: ../src/edit.php?user_id=' . $user_id);
    exit;
}
?>