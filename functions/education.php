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

function add_education($pdo, $user_id, $name, $description, $startdate, $enddate) {
    $stmt = $pdo->prepare("
        INSERT INTO educations (user_id, name, description, startdate, enddate) 
        VALUES (?, ?, ?, ?, ?)
    ");
    return $stmt->execute([$user_id, $name, $description, $startdate, $enddate]);
}

function update_education($pdo, $id, $name, $description, $startdate, $enddate) {
    $stmt = $pdo->prepare("
        UPDATE educations 
        SET name = ?, description = ?, startdate = ?, enddate = ?
        WHERE id = ?
    ");
    return $stmt->execute([$name, $description, $startdate, $enddate, $id]);
}

function delete_education($pdo, $education_id) {
    $stmt = $pdo->prepare("
        DELETE FROM educations
        WHERE id = ?
    ");
    return $stmt->execute([$education_id]);
}

function get_education_by_id($pdo, $education_id) {
    $stmt = $pdo->prepare("SELECT * FROM educations WHERE id = ?");
    $stmt->execute([$education_id]);
    return $stmt->fetch();
}