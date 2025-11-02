<?php

require_once '../config/database.php';
require_once '../functions/education.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../src/edit.php?user_id=' . ($_GET['user_id'] ?? 1));
    exit;
}

$user_id = $_POST['user_id'] ?? null;
$education_id = $_POST['education_id'] ?? null;
$name = trim($_POST['name'] ?? '');
$description = trim($_POST['description'] ?? '');
$startdate = $_POST['startdate'] ?? null;
$enddate = !empty($_POST['enddate']) ? $_POST['enddate'] : null;

if (update_education($pdo, $education_id, $name, $description, $startdate, $enddate)) {
    header('Location: ../src/edit.php?user_id=' . $user_id);
    exit;
}
?>
