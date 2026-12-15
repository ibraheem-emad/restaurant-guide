<?php

function get_profile($pdo, $user_id)
{
    $stmt = $pdo->prepare("SELECT username, email, role, user_password FROM app_user WHERE user_id = ?");
    $stmt->execute([$user_id]);
    return $stmt->fetch();
}

function set_username($pdo, $user_id, $username)
{
    $stmt = $pdo->prepare("UPDATE app_user SET username = ? WHERE user_id = ?");
    $stmt->execute([$username, $user_id]);
}

function set_password($pdo, $user_id, $password)
{
    $stmt = $pdo->prepare("UPDATE app_user SET user_password = ? WHERE user_id = ?");
    $stmt->execute([password_hash($password, PASSWORD_DEFAULT), $user_id]);
}
