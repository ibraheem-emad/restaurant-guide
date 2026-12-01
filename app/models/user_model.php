<?php

function find_user_by_email($pdo, $email)
{
    $stmt = $pdo->prepare("SELECT * FROM app_user WHERE email = ?");
    $stmt->execute([$email]);
    return $stmt->fetch();
}

function create_user($pdo, $username, $email, $password)
{
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO app_user (username, email, user_password) VALUES (?, ?, ?)");
    $stmt->execute([$username, $email, $hash]);
}

function is_locked($pdo, $user_id)
{
    $stmt = $pdo->prepare("SELECT user_id FROM app_user WHERE user_id = ? AND locked_until > NOW()");
    $stmt->execute([$user_id]);
    return $stmt->fetch();
}

function add_failed_login($pdo, $user_id)
{
    $stmt = $pdo->prepare("UPDATE app_user SET failed_logins = failed_logins + 1 WHERE user_id = ?");
    $stmt->execute([$user_id]);
}

function lock_user($pdo, $user_id)
{
    $stmt = $pdo->prepare("UPDATE app_user SET failed_logins = 0, locked_until = NOW() + INTERVAL 15 MINUTE WHERE user_id = ?");
    $stmt->execute([$user_id]);
}

function reset_failed_logins($pdo, $user_id)
{
    $stmt = $pdo->prepare("UPDATE app_user SET failed_logins = 0, locked_until = NULL WHERE user_id = ?");
    $stmt->execute([$user_id]);
}