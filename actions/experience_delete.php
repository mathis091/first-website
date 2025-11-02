<?php

require_once '../config/database.php';
require_once '../functions/experience.php';

$experience_id = $_GET['id'] ?? null;
$user_id = $_GET['user_id'] ?? null;

if ($experience_id && delete_experience($pdo, $experience_id)) {
    header('Location: ../src/edit.php?user_id=' . $user_id);
    exit;
}
?>
