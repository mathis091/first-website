<?php
function get_user_experience($pdo, $user_id) {
    $stmt = $pdo->prepare("
        SELECT * 
        FROM experiences 
        WHERE user_id = ?
        ORDER BY
            enddate IS NULL DESC,
            enddate DESC,
            startdate DESC
    ");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

function add_experience($pdo, $user_id, $name, $description, $startdate, $enddate) {
    $stmt = $pdo->prepare("
        INSERT INTO experiences (user_id, name, description, startdate, enddate) 
        VALUES (?, ?, ?, ?, ?)
    ");
    return $stmt->execute([$user_id, $name, $description, $startdate, $enddate]);
}

function update_experience($pdo, $id, $name, $description, $startdate, $enddate) {
    $stmt = $pdo->prepare("
        UPDATE experiences 
        SET name = ?, description = ?, startdate = ?, enddate = ?
        WHERE id = ?
    ");
    return $stmt->execute([$name, $description, $startdate, $enddate, $id]);
}

function delete_experience($pdo, $experience_id) {
    $stmt = $pdo->prepare("
        DELETE FROM experiences
        WHERE id = ?
    ");
    return $stmt->execute([$experience_id]);
}

function get_experience_by_id($pdo, $experience_id) {
    $stmt = $pdo->prepare("SELECT * FROM experiences WHERE id = ?");
    $stmt->execute([$experience_id]);
    return $stmt->fetch();
}
