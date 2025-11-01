<?php
function get_user_education($pdo, $user_id) {
    $stmt = $pdo->prepare("
        SELECT * 
        FROM educations 
        WHERE user_id = ?
        ORDER BY
            enddate IS NULL DESC,
            enddate DESC,
            startdate DESC
    ");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}