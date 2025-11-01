<?php
function get_user_skill($pdo, $user_id) {
    $stmt = $pdo->prepare("SELECT * FROM skills WHERE user_id = ?");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}