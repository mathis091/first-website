<?php
function get_user_skill($pdo, $user_id) {
    $stmt = $pdo->prepare("SELECT * FROM skills WHERE user_id = ?");
    $stmt->execute([$user_id]);
    return $stmt->fetchAll();
}

function add_skill($pdo, $user_id, $name, $level) {
    $stmt = $pdo->prepare("
        INSERT INTO skills (user_id, name, level) 
        VALUES (?, ?, ?)
    ");
    return $stmt->execute([$user_id, $name, $level]);
}

function update_skill($pdo, $skill_id, $name, $level) {
    $stmt = $pdo->prepare("
        UPDATE skills 
        SET name = ?, level = ? 
        WHERE id = ?
    ");
    return $stmt->execute([$name, $level, $skill_id]);
}

function delete_skill($pdo, $skill_id) {
    $stmt = $pdo->prepare("
        DELETE FROM skills
        WHERE id = ?
    ");
    return $stmt->execute([$skill_id]);
}

function get_skill_by_id($pdo, $skill_id) {
    $stmt = $pdo->prepare("SELECT * FROM skills WHERE id = ?");
    $stmt->execute([$skill_id]);
    return $stmt->fetch();
}