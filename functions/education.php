<?php
function get_user_education($pdo, $user_id) {
    $stmt = $pdo->prepare("
        SELECT * 
        FROM educations 
        WHERE user_id = ?
        ORDER BY
            end_date IS NULL DESC,
            end_date DESC,
            start_date DESC
    ");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}