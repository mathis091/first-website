<?php
require_once '../config/database.php';
require_once '../functions/education.php';

$education_id = $_GET['id'] ?? null;
$user_id = $_GET['user_id'] ?? null;

if (delete_education($pdo, $education_id)) {
    header('Location: ../src/edit.php?user_id=' . $user_id);
    exit;
}
?>